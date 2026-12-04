<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestInteractionController extends Controller
{
    /**
     * 5.1 Manajemen Tamu & Generate Link Personal
     */
    public function storeGuest(Request $request, Invitation $invitation)
    {
        $this->authorize('update', $invitation);

        $request->validate([
            'nama_tamu' => ['required', 'string', 'max:255'],
        ]);

        Guest::create([
            'invitation_id' => $invitation->id,
            'nama_tamu' => $request->nama_tamu,
            'kode_unik' => Str::random(10),
            'status_kirim' => 'belum',
        ]);

        return back()->with('success', 'Tamu berhasil ditambahkan ke daftar.');
    }

    /**
     * 5.2 Sistem RSVP & Ucapan (Public Endpoint)
     */
    public function storeRsvpAndWish(Request $request, $slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        if (! $invitation->hasPackageFeature('rsvp')) {
            return back()->withErrors(['rsvp' => 'Fitur RSVP tidak tersedia pada paket undangan ini.']);
        }

        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kehadiran' => ['required', 'in:hadir,tidak_hadir,ragu'],
            'jumlah_pax' => ['required', 'integer', 'min:1'],
            'pesan' => ['nullable', 'string', 'max:1000'],
        ]);

        // 1. Simpan RSVP
        Rsvp::create([
            'invitation_id' => $invitation->id,
            'nama' => $request->nama,
            'kehadiran' => $request->kehadiran,
            'jumlah_pax' => $request->jumlah_pax,
        ]);

        // 2. Simpan ucapan hanya jika paket mendukung fitur ucapan.
        $pesan = trim((string) $request->input('pesan'));

        if ($invitation->hasPackageFeature('wishes') && $pesan !== '') {
            Wish::create([
                'invitation_id' => $invitation->id,
                'nama' => $request->nama,
                'pesan' => $pesan,
                'is_visible' => true,
            ]);
        }

        return back()->with('success', 'Konfirmasi dan ucapan berhasil dikirim!');
    }

    /**
     * 5.3 Halaman Generate Tamu Tanpa Login
     */
    public function accessByGuestToken($slug, $token)
    {
        $invitation = Invitation::with(['template', 'events', 'galleries', 'loveStories', 'digitalWallets', 'wishes'])
            ->where('slug', $slug)
            ->firstOrFail();

        $guest = Guest::where('invitation_id', $invitation->id)
            ->where('kode_unik', $token)
            ->first();

        if (! $guest && $invitation->guest_token !== $token) {
            abort(404, 'Tautan undangan atau token tamu tidak valid.');
        }

        $namaTamu = $guest ? $guest->nama_tamu : 'Tamu Undangan';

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
     * Regenerate Guest Token oleh Customer
     */
    public function regenerateGuestToken(Invitation $invitation)
    {
        $this->authorize('update', $invitation);

        $invitation->update([
            'guest_token' => Str::random(32),
        ]);

        return back()->with('success', 'Token tamu berhasil diperbarui.');
    }
}
