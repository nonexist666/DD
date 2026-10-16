<?php

// app/Http/Controllers/Customer/InvitationController.php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    /**
     * Tampilkan Dashboard Customer
     */
    public function dashboard()
    {
        $user = auth()->user();
        $invitations = $user->invitations()->with(['template', 'guests', 'rsvps'])->latest()->get();
        $templates = \App\Models\Template::where('is_active', true)->get();
        $transactions = $user->transactions()->latest()->get();

        return view('customer.dashboard', compact('user', 'invitations', 'templates', 'transactions'));
    }

    /**
     * 4.1 Logika Pembuatan Undangan Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'template_id' => ['required', 'exists:templates,id'],
            'slug' => ['required', 'string', 'alpha_dash', 'unique:invitations,slug'],
            'nama_panggilan_pria' => ['required', 'string', 'max:100'],
            'nama_lengkap_pria' => ['required', 'string', 'max:255'],
            'nama_panggilan_wanita' => ['required', 'string', 'max:100'],
            'nama_lengkap_wanita' => ['required', 'string', 'max:255'],
        ]);

        $user = auth()->user();

        // 1. Validasi Sesuai BRD: Customer harus memiliki kuota > 0
        if ($user->kuota <= 0 && $user->role !== 'admin') {
            return back()->withErrors(['kuota' => 'Kuota Anda tidak mencukupi. Silakan lakukan request top-up kuota ke Admin.']);
        }

        try {
            DB::transaction(function () use ($request, $user) {
                // 2. Jika bukan admin, kurangi kuota user sebanyak 1
                if ($user->role !== 'admin') {
                    $user->decrement('kuota', 1);
                }

                // 3. Tentukan masa tayang 4 bulan dari sekarang (Sesuai BRD)
                $tayangMulai = now();
                $tayangBerakhir = now()->addMonths(4);

                // 4. Buat Undangan dengan Slug Permanen & Guest Token unik
                Invitation::create([
                    'user_id' => $user->id,
                    'template_id' => $request->template_id,
                    'slug' => $request->slug, // Permanen
                    'nama_panggilan_pria' => $request->nama_panggilan_pria,
                    'nama_lengkap_pria' => $request->nama_lengkap_pria,
                    'nama_panggilan_wanita' => $request->nama_panggilan_wanita,
                    'nama_lengkap_wanita' => $request->nama_lengkap_wanita,
                    'tayang_mulai' => $tayangMulai,
                    'tayang_berakhir' => $tayangBerakhir,
                    'guest_token' => Str::random(32), // Token untuk generate tamu tanpa login
                    'status' => 'active',
                ]);

                // 5. Catat Log Aktivitas
                ActivityLog::create([
                    'user_id' => $user->id,
                    'aksi' => 'CREATE_INVITATION',
                    'deskripsi' => "Membuat undangan baru dengan slug: {$request->slug}",
                    'ip_address' => $request->ip(),
                ]);
            });

            return redirect()->route('test.backend')
                ->with('success', 'Undangan berhasil dibuat! Kuota Anda telah dikurangi 1.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan sistem: '.$e->getMessage()]);
        }
    }

    /**
     * 4.2 Validasi Masa Tayang (Helper/Middleware Check)
     */
    public function showPublicInvitation($slug)
    {
        $invitation = Invitation::with(['events', 'galleries', 'loveStories', 'digitalWallets'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Cek apakah masa tayang sudah berakhir (expired)
        if (now()->greaterThan($invitation->tayang_berakhir)) {
            if ($invitation->status !== 'expired') {
                $invitation->update(['status' => 'expired']);
            }

            return view('errors.invitation-expired', compact('invitation'));
        }

        return view('frontend.templates.index', compact('invitation'));
    }

    /**
     * 4.3 Fitur Request Kuota WhatsApp (Generator Pesan Otomatis)
     */
    public function requestQuota()
    {
        $user = auth()->user();

        // Ambil nomor WhatsApp admin dari tabel settings
        $adminPhone = Setting::where('key', 'whatsapp_admin')->value('value') ?? '6281234567890';

        // Format pesan WhatsApp otomatis
        $message = urlencode("Halo Admin, saya *{$user->name}* (Email: {$user->email}) ingin melakukan request penambahan kuota undangan digital. Mohon bantuannya, terima kasih.");

        $whatsappUrl = "https://wa.me/{$adminPhone}?text={$message}";

        return redirect()->away($whatsappUrl);
    }
}
