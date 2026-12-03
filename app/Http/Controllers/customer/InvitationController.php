<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\InvitationGallery;
use App\Models\Setting;
use App\Models\Template;
use App\Services\PackageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    /**
     * Tampilkan Dashboard Customer (Undangan Saya)
     */
    public function dashboard()
    {
        $user = auth()->user();

        $invitations = $user->invitations()
            ->with('template')
            ->withCount(['guests', 'rsvps', 'wishes'])
            ->latest()
            ->get();

        $transactions = $user->transactions()->latest()->limit(5)->get();

        $summary = [
            'invitations' => $invitations->count(),
            'kuota' => (int) $user->kuota,
            'guests' => $invitations->sum('guests_count'),
            'rsvps' => $invitations->sum('rsvps_count'),
        ];

        return view('customer.dashboard', compact('user', 'invitations', 'transactions', 'summary'));
    }

    /**
     * Katalog Template Undangan (khusus area customer)
     */
    public function templatesCatalog()
    {
        $user = auth()->user();

        $templates = Template::where('is_active', true)
            ->withCount('invitations')
            ->orderBy('nama_template')
            ->get();

        // Kategori tampilan diturunkan dari slug agar katalog tetap rapi
        // meski tabel templates belum punya kolom kategori.
        $categoryMap = [
            'elegant-gold' => 'Klasik',
            'minimalist-sage' => 'Minimalis',
            'merak' => 'Etnik',
        ];

        $templates->each(function (Template $template) use ($categoryMap) {
            $template->kategori = collect($categoryMap)
                ->first(fn ($label, $needle) => str_contains($template->slug, $needle)) ?? 'Signature';
        });

        $categories = $templates->pluck('kategori')->unique()->values();
        $totalUndangan = $templates->sum('invitations_count');

        return view('customer.templates', compact('user', 'templates', 'categories', 'totalUndangan'));
    }

    /**
     * Halaman Buat Undangan Baru
     */
    public function create()
    {
        $templates = Template::where('is_active', true)->orderBy('nama_template')->get();
        $packages = app(PackageService::class);
        $packageOptions = $packages->options();
        $defaultPackage = $packages->default();

        return view('customer.invitation-create', compact('templates', 'packageOptions', 'defaultPackage'));
    }

    /**
     * Halaman Top-Up Kuota
     */
    public function topup()
    {
        $user = auth()->user();
        $transactions = $user->transactions()->latest()->limit(10)->get();

        // Transaksi yang baru dibuat (flash session) atau transaksi pending terakhir.
        $activeTransaction = session('active_transaction');
        if (is_array($activeTransaction)) {
            $activeTransaction = (object) $activeTransaction;
        }
        if (! $activeTransaction) {
            $activeTransaction = $user->transactions()->where('status', 'pending')->latest()->first();
        }

        $whatsappAdmin = Setting::where('key', 'whatsapp_admin')->value('value') ?? '6281234567890';

        $summary = [
            'kuota' => (int) $user->kuota,
            'pending' => $user->transactions()->where('status', 'pending')->count(),
            'success' => $user->transactions()->where('status', 'success')->count(),
        ];

        return view('customer.topup', compact('user', 'transactions', 'activeTransaction', 'whatsappAdmin', 'summary'));
    }

    /**
     * Halaman Manajemen Tamu
     */
    public function guestsIndex()
    {
        $user = auth()->user();

        $invitations = $user->invitations()
            ->with(['template', 'guests' => fn ($query) => $query->latest()])
            ->withCount(['guests', 'rsvps', 'wishes'])
            ->latest()
            ->get();

        return view('customer.guests', compact('invitations'));
    }

    /**
     * Halaman Bantuan & Kuota Manual
     */
    public function help()
    {
        $user = auth()->user();
        $whatsappAdmin = Setting::where('key', 'whatsapp_admin')->value('value') ?? '6281234567890';

        return view('customer.help', compact('user', 'whatsappAdmin'));
    }

    /**
     * Logika Pembuatan Undangan Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'template_id' => ['required', 'exists:templates,id'],
            'paket' => ['required', Rule::in(app(PackageService::class)->keys())],
            'slug' => ['required', 'string', 'alpha_dash', 'unique:invitations,slug'],
            'nama_panggilan_pria' => ['required', 'string', 'max:100'],
            'nama_lengkap_pria' => ['required', 'string', 'max:255'],
            'nama_panggilan_wanita' => ['required', 'string', 'max:100'],
            'nama_lengkap_wanita' => ['required', 'string', 'max:255'],
        ]);

        $user = auth()->user();

        if ($user->kuota <= 0 && $user->role !== 'admin') {
            return back()->withErrors(['kuota' => 'Kuota Anda tidak mencukupi. Silakan lakukan request top-up kuota ke Admin.']);
        }

        try {
            DB::transaction(function () use ($request, $user) {
                if ($user->role !== 'admin') {
                    $user->decrement('kuota', 1);
                }

                $tayangMulai = now();
                $tayangBerakhir = now()->addMonths(4);

                $invitation = Invitation::create([
                    'user_id' => $user->id,
                    'template_id' => $request->template_id,
                    'paket' => $request->paket,
                    'slug' => $request->slug,
                    'nama_panggilan_pria' => $request->nama_panggilan_pria,
                    'nama_lengkap_pria' => $request->nama_lengkap_pria,
                    'nama_panggilan_wanita' => $request->nama_panggilan_wanita,
                    'nama_lengkap_wanita' => $request->nama_lengkap_wanita,
                    'tayang_mulai' => $tayangMulai,
                    'tayang_berakhir' => $tayangBerakhir,
                    'guest_token' => Str::random(32),
                    'status' => 'active',
                ]);

                // Buat default event hanya jika paket mendukung jadwal acara.
                if ($invitation->hasPackageFeature('events')) {
                    $invitation->events()->create([
                        'nama_acara' => 'Akad Nikah',
                        'tanggal_waktu' => now()->addDays(30),
                        'lokasi_nama' => 'Gedung / Tempat Acara',
                        'lokasi_alamat' => 'Alamat lengkap lokasi acara',
                    ]);
                }

                ActivityLog::create([
                    'user_id' => $user->id,
                    'aksi' => 'CREATE_INVITATION',
                    'deskripsi' => "Membuat undangan baru dengan slug: {$request->slug} (Paket: {$request->paket})",
                    'ip_address' => $request->ip(),
                ]);
            });

            return redirect()->route('customer.dashboard')
                ->with('success', 'Undangan berhasil dibuat! Kuota Anda telah dikurangi 1.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan sistem: '.$e->getMessage()]);
        }
    }

    /**
     * Tampilkan Form Edit Undangan
     */
    public function edit(Invitation $invitation)
    {
        $this->authorizeAccess($invitation);

        $invitation->load(['events', 'galleries', 'loveStories', 'digitalWallets']);

        $package = app(PackageService::class)->option($invitation->paket);
        $usage = [
            'events' => $invitation->events->count(),
            'love_stories' => $invitation->loveStories->count(),
            'gallery_photos' => $invitation->galleries->count(),
            'digital_wallets' => $invitation->digitalWallets->count(),
        ];

        return view('customer.invitation-edit', compact('invitation', 'package', 'usage'));
    }

    /**
     * Update undangan dengan validasi fitur & batas sesuai paket.
     */
    public function update(Request $request, Invitation $invitation)
    {
        $this->authorizeAccess($invitation);

        $request->validate([
            'nama_panggilan_pria' => ['required', 'string', 'max:100'],
            'nama_lengkap_pria' => ['required', 'string', 'max:255'],
            'nama_panggilan_wanita' => ['required', 'string', 'max:100'],
            'nama_lengkap_wanita' => ['required', 'string', 'max:255'],
            'nama_ortu_pria' => ['nullable', 'string', 'max:255'],
            'nama_ortu_wanita' => ['nullable', 'string', 'max:255'],
            'foto_utama' => ['nullable', 'image', 'max:4096'],
            'events' => ['nullable', 'array'],
            'events.*.nama_acara' => ['nullable', 'string', 'max:255'],
            'events.*.tanggal_waktu' => ['nullable', 'date'],
            'events.*.lokasi_nama' => ['nullable', 'string', 'max:255'],
            'events.*.lokasi_alamat' => ['nullable', 'string', 'max:1000'],
            'events.*.google_maps_link' => ['nullable', 'string', 'max:2048'],
            'love_stories' => ['nullable', 'array'],
            'love_stories.*.judul' => ['nullable', 'string', 'max:255'],
            'love_stories.*.tahun' => ['nullable', 'integer', 'between:1900,2100'],
            'love_stories.*.deskripsi' => ['nullable', 'string', 'max:2000'],
            'galeri_foto' => ['nullable', 'array'],
            'galeri_foto.*' => ['nullable', 'image', 'max:4096'],
            'digital_wallets' => ['nullable', 'array'],
            'digital_wallets.*.penyedia' => ['nullable', 'string', 'max:100'],
            'digital_wallets.*.no_rekening' => ['nullable', 'string', 'max:100'],
            'digital_wallets.*.nama_pemilik' => ['nullable', 'string', 'max:150'],
        ]);

        $package = app(PackageService::class);
        $warnings = [];

        try {
            DB::transaction(function () use ($request, $invitation, $package, &$warnings) {
                $data = $request->only([
                    'nama_panggilan_pria', 'nama_lengkap_pria', 'nama_ortu_pria',
                    'nama_panggilan_wanita', 'nama_lengkap_wanita', 'nama_ortu_wanita',
                ]);

                if ($request->hasFile('foto_utama')) {
                    if ($invitation->foto_utama) {
                        Storage::disk('public')->delete($invitation->foto_utama);
                    }
                    $data['foto_utama'] = $request->file('foto_utama')->store('invitations', 'public');
                }

                $invitation->update($data);

                $this->syncEvents($request, $invitation, $package, $warnings);
                $this->syncLoveStories($request, $invitation, $package, $warnings);
                $this->syncGalleries($request, $invitation, $package, $warnings);
                $this->syncDigitalWallets($request, $invitation, $package, $warnings);

                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'aksi' => 'UPDATE_INVITATION',
                    'deskripsi' => "Memperbarui undangan: {$invitation->slug}",
                    'ip_address' => $request->ip(),
                ]);
            });

            $redirect = redirect()->route('customer.invitations.edit', $invitation->id)
                ->with('success', 'Perubahan undangan berhasil disimpan.');

            if ($warnings !== []) {
                $redirect->with('warning', implode(' ', array_unique($warnings)));
            }

            return $redirect;

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan: '.$e->getMessage()]);
        }
    }

    /**
     * Sinkronisasi jadwal acara sesuai fitur & batas paket.
     *
     * @param  array<int, string>  $warnings
     */
    private function syncEvents(Request $request, Invitation $invitation, PackageService $package, array &$warnings): void
    {
        if (! $request->has('events')) {
            return;
        }

        if (! $invitation->hasPackageFeature('events')) {
            $warnings[] = "Jadwal acara tidak termasuk dalam paket {$invitation->packageLabel()}.";

            return;
        }

        $events = collect($request->input('events', []))
            ->filter(fn ($event) => is_array($event) && ! empty($event['nama_acara']) && ! empty($event['tanggal_waktu']))
            ->values();

        $limit = $package->limit($invitation->paket, 'events');

        if ($limit !== null && $events->count() > $limit) {
            $events = $events->take($limit);
            $warnings[] = "Paket {$invitation->packageLabel()} hanya mendukung {$limit} acara. Acara selebihnya tidak disimpan.";
        }

        $invitation->events()->delete();

        foreach ($events as $event) {
            $invitation->events()->create($event);
        }
    }

    /**
     * @param  array<int, string>  $warnings
     */
    private function syncLoveStories(Request $request, Invitation $invitation, PackageService $package, array &$warnings): void
    {
        if (! $request->has('love_stories')) {
            return;
        }

        if (! $invitation->hasPackageFeature('love_story')) {
            $warnings[] = "Kisah cinta tidak termasuk dalam paket {$invitation->packageLabel()}.";

            return;
        }

        $stories = collect($request->input('love_stories', []))
            ->filter(fn ($story) => is_array($story) && ! empty($story['judul']))
            ->values();

        $limit = $package->limit($invitation->paket, 'love_stories');

        if ($limit !== null && $stories->count() > $limit) {
            $stories = $stories->take($limit);
            $warnings[] = "Paket {$invitation->packageLabel()} hanya mendukung {$limit} kisah cinta. Sisanya tidak disimpan.";
        }

        $invitation->loveStories()->delete();

        foreach ($stories as $story) {
            $invitation->loveStories()->create($story);
        }
    }

    /**
     * @param  array<int, string>  $warnings
     */
    private function syncGalleries(Request $request, Invitation $invitation, PackageService $package, array &$warnings): void
    {
        if (! $request->hasFile('galeri_foto')) {
            return;
        }

        if (! $invitation->hasPackageFeature('gallery')) {
            $warnings[] = "Galeri foto tidak termasuk dalam paket {$invitation->packageLabel()}.";

            return;
        }

        $files = $request->file('galeri_foto');
        $files = is_array($files) ? $files : [$files];

        $limit = $package->limit($invitation->paket, 'gallery_photos');
        $existing = $invitation->galleries()->count();
        $allowed = $limit === null ? count($files) : max(0, $limit - $existing);
        $accepted = array_slice($files, 0, $allowed);

        foreach ($accepted as $photo) {
            $path = $photo->store('galleries', 'public');
            $invitation->galleries()->create(['foto_url' => $path]);
        }

        if (count($files) > count($accepted)) {
            $warnings[] = "Batas galeri paket {$invitation->packageLabel()} adalah {$limit} foto. ".(count($files) - count($accepted)).' foto tidak diunggah.';
        }
    }

    /**
     * @param  array<int, string>  $warnings
     */
    private function syncDigitalWallets(Request $request, Invitation $invitation, PackageService $package, array &$warnings): void
    {
        if (! $request->has('digital_wallets')) {
            return;
        }

        if (! $invitation->hasPackageFeature('digital_wallet')) {
            $warnings[] = "Dompet digital tidak termasuk dalam paket {$invitation->packageLabel()}.";

            return;
        }

        $wallets = collect($request->input('digital_wallets', []))
            ->filter(fn ($wallet) => is_array($wallet) && ! empty($wallet['penyedia']) && ! empty($wallet['no_rekening']))
            ->values();

        $limit = $package->limit($invitation->paket, 'digital_wallets');

        if ($limit !== null && $wallets->count() > $limit) {
            $wallets = $wallets->take($limit);
            $warnings[] = "Paket {$invitation->packageLabel()} hanya mendukung {$limit} dompet digital. Sisanya tidak disimpan.";
        }

        $invitation->digitalWallets()->delete();

        foreach ($wallets as $wallet) {
            $invitation->digitalWallets()->create($wallet);
        }
    }

    /**
     * Hapus Undangan
     */
    public function destroy(Invitation $invitation)
    {
        $this->authorizeAccess($invitation);

        try {
            DB::transaction(function () use ($invitation) {
                if ($invitation->foto_utama) {
                    Storage::disk('public')->delete($invitation->foto_utama);
                }
                foreach ($invitation->galleries as $gal) {
                    Storage::disk('public')->delete($gal->foto_url);
                }
                $invitation->delete();

                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'aksi' => 'DELETE_INVITATION',
                    'deskripsi' => "Menghapus undangan slug: {$invitation->slug}",
                    'ip_address' => request()->ip(),
                ]);
            });

            return redirect()->route('customer.dashboard')
                ->with('success', 'Undangan berhasil dihapus.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus undangan: '.$e->getMessage()]);
        }
    }

    /**
     * Hapus Foto Galeri Individu
     */
    public function destroyGallery(Invitation $invitation, InvitationGallery $gallery)
    {
        $this->authorizeAccess($invitation);

        if ($gallery->invitation_id !== $invitation->id) {
            abort(403);
        }

        if ($gallery->foto_url) {
            Storage::disk('public')->delete($gallery->foto_url);
        }
        $gallery->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    /**
     * Validasi Akses Milik Customer / Admin
     */
    private function authorizeAccess(Invitation $invitation)
    {
        $user = auth()->user();
        if ($invitation->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * 4.2 Validasi Masa Tayang (Helper/Middleware Check)
     */
    public function showPublicInvitation(Request $request, $slug)
    {
        $invitation = Invitation::with(['template', 'events', 'galleries', 'loveStories', 'digitalWallets'])
            ->where('slug', $slug)
            ->firstOrFail();

        if (now()->greaterThan($invitation->tayang_berakhir)) {
            if ($invitation->status !== 'expired') {
                $invitation->update(['status' => 'expired']);
            }

            return view('errors.invitation-expired', compact('invitation'));
        }

        $namaTamu = $request->query('to', 'Tamu Undangan');

        $templateSlug = optional($invitation->template)->slug ?? 'merak-hijau';
        $viewName = match ($templateSlug) {
            'elegant-gold-classic', 'elegant-gold' => 'frontend.templates.elegant-gold',
            'minimalist-sage-green', 'sage-green' => 'frontend.templates.sage-green',
            default => 'frontend.templates.merak-hijau',
        };

        if (! view()->exists($viewName)) {
            $viewName = 'frontend.templates.index';
        }

        return view($viewName, compact('invitation', 'namaTamu'));
    }

    /**
     * 4.3 Fitur Request Kuota WhatsApp (Generator Pesan Otomatis)
     */
    public function requestQuota()
    {
        $user = auth()->user();
        $adminPhone = Setting::where('key', 'whatsapp_admin')->value('value') ?? '6281234567890';
        $message = urlencode("Halo Admin, saya *{$user->name}* (Email: {$user->email}) ingin melakukan request penambahan kuota undangan digital. Mohon bantuannya, terima kasih.");
        $whatsappUrl = "https://wa.me/{$adminPhone}?text={$message}";

        return redirect()->away($whatsappUrl);
    }
}
