<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestController extends Controller
{
    /**
     * Tambah Tamu Satuan
     */
    public function store(Request $request, Invitation $invitation)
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
     * Import Tamu Massal via CSV
     */
    public function importCsv(Request $request, Invitation $invitation)
    {
        $this->authorize('update', $invitation);

        $request->validate([
            'file_csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $file = $request->file('file_csv');
        $path = $file->getRealPath();

        if (($handle = fopen($path, 'r')) !== false) {
            // Lewati header jika ada (opsional, baca baris pertama)
            $header = fgetcsv($handle, 1000, ',');

            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                if (! empty($data[0])) {
                    Guest::create([
                        'invitation_id' => $invitation->id,
                        'nama_tamu' => trim($data[0]),
                        'kode_unik' => Str::random(10),
                        'status_kirim' => 'belum',
                    ]);
                }
            }
            fclose($handle);
        }

        return back()->with('success', 'Daftar tamu berhasil diimpor dari file CSV.');
    }

    /**
     * Ekspor Rekap RSVP ke CSV
     */
    public function exportRsvp(Invitation $invitation): StreamedResponse
    {
        $this->authorize('view', $invitation);

        $fileName = 'rekap-rsvp-'.$invitation->slug.'-'.date('Y-m-d').'.csv';
        $rsvps = Rsvp::where('invitation_id', $invitation->id)->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($rsvps) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Tamu', 'Kehadiran', 'Jumlah Pax', 'Waktu Konfirmasi']);

            foreach ($rsvps as $index => $rsvp) {
                fputcsv($file, [
                    $index + 1,
                    $rsvp->nama,
                    $rsvp->kehadiran,
                    $rsvp->jumlah_pax,
                    $rsvp->created_at,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Ekspor Rekap Ucapan (Wishes) ke CSV
     */
    public function exportWishes(Invitation $invitation): StreamedResponse
    {
        $this->authorize('view', $invitation);

        $fileName = 'rekap-ucapan-'.$invitation->slug.'-'.date('Y-m-d').'.csv';
        $wishes = Wish::where('invitation_id', $invitation->id)->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($wishes) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Tamu', 'Pesan / Ucapan', 'Waktu Kirim']);

            foreach ($wishes as $index => $wish) {
                fputcsv($file, [
                    $index + 1,
                    $wish->nama,
                    $wish->pesan,
                    $wish->created_at,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Hapus Tamu
     */
    public function destroy(Invitation $invitation, Guest $guest)
    {
        $this->authorize('update', $invitation);

        if ($guest->invitation_id !== $invitation->id) {
            abort(403);
        }

        $guest->delete();

        return back()->with('success', 'Tamu berhasil dihapus dari daftar.');
    }
}
