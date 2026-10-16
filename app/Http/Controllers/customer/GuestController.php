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
            'no_whatsapp' => ['nullable', 'string', 'max:20'],
        ]);

        Guest::create([
            'invitation_id' => $invitation->id,
            'nama_tamu' => $request->nama_tamu,
            'no_whatsapp' => $request->no_whatsapp,
            'kode_unik' => Str::random(10),
            'status_kirim' => 'belum',
        ]);

        return back()->with('success', 'Tamu berhasil ditambahkan ke daftar.');
    }

    /**
     * Import Tamu Massal via CSV (Kolom 1: Nama Tamu, Kolom 2: No WhatsApp)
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
            $header = fgetcsv($handle, 1000, ',');

            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                if (! empty($data[0])) {
                    Guest::create([
                        'invitation_id' => $invitation->id,
                        'nama_tamu' => trim($data[0]),
                        'no_whatsapp' => isset($data[1]) ? trim($data[1]) : null,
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
     * Ekspor Rekap RSVP ke Excel (.xls dengan Border & Styling)
     */
    public function exportRsvp(Invitation $invitation): StreamedResponse
    {
        $this->authorize('view', $invitation);

        $fileName = 'rekap-rsvp-'.$invitation->slug.'-'.date('Y-m-d').'.xls';
        $rsvps = Rsvp::where('invitation_id', $invitation->id)->get();

        $headers = [
            'Content-type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($rsvps, $invitation) {
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta charset="UTF-8"></head>';
            echo '<body>';
            echo '<h2>Rekap RSVP Undangan: '.$invitation->nama_panggilan_pria.' & '.$invitation->nama_panggilan_wanita.'</h2>';
            echo '<table border="1" style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 12px;">';
            echo '<thead>';
            echo '<tr style="background-color: #4f46e5; color: white; font-weight: bold; text-align: center;">';
            echo '<th style="border: 1px solid #000; padding: 8px;">No</th>';
            echo '<th style="border: 1px solid #000; padding: 8px;">Nama Tamu</th>';
            echo '<th style="border: 1px solid #000; padding: 8px;">Kehadiran</th>';
            echo '<th style="border: 1px solid #000; padding: 8px;">Jumlah Pax</th>';
            echo '<th style="border: 1px solid #000; padding: 8px;">Waktu Konfirmasi</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            foreach ($rsvps as $index => $rsvp) {
                echo '<tr>';
                echo '<td style="border: 1px solid #000; padding: 6px; text-align: center;">'.($index + 1).'</td>';
                echo '<td style="border: 1px solid #000; padding: 6px;">'.htmlspecialchars($rsvp->nama).'</td>';
                echo '<td style="border: 1px solid #000; padding: 6px; text-align: center;">'.htmlspecialchars($rsvp->kehadiran).'</td>';
                echo '<td style="border: 1px solid #000; padding: 6px; text-align: center;">'.$rsvp->jumlah_pax.'</td>';
                echo '<td style="border: 1px solid #000; padding: 6px; text-align: center;">'.$rsvp->created_at.'</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
            echo '</body>';
            echo '</html>';
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Ekspor Rekap Ucapan (Wishes) ke Excel (.xls dengan Border & Styling)
     */
    public function exportWishes(Invitation $invitation): StreamedResponse
    {
        $this->authorize('view', $invitation);

        $fileName = 'rekap-ucapan-'.$invitation->slug.'-'.date('Y-m-d').'.xls';
        $wishes = Wish::where('invitation_id', $invitation->id)->get();

        $headers = [
            'Content-type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($wishes, $invitation) {
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta charset="UTF-8"></head>';
            echo '<body>';
            echo '<h2>Rekap Ucapan & Doa Undangan: '.$invitation->nama_panggilan_pria.' & '.$invitation->nama_panggilan_wanita.'</h2>';
            echo '<table border="1" style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 12px;">';
            echo '<thead>';
            echo '<tr style="background-color: #6366f1; color: white; font-weight: bold; text-align: center;">';
            echo '<th style="border: 1px solid #000; padding: 8px;">No</th>';
            echo '<th style="border: 1px solid #000; padding: 8px;">Nama Tamu</th>';
            echo '<th style="border: 1px solid #000; padding: 8px;">Pesan / Ucapan</th>';
            echo '<th style="border: 1px solid #000; padding: 8px;">Waktu Kirim</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            foreach ($wishes as $index => $wish) {
                echo '<tr>';
                echo '<td style="border: 1px solid #000; padding: 6px; text-align: center;">'.($index + 1).'</td>';
                echo '<td style="border: 1px solid #000; padding: 6px;">'.htmlspecialchars($wish->nama).'</td>';
                echo '<td style="border: 1px solid #000; padding: 6px;">'.htmlspecialchars($wish->pesan).'</td>';
                echo '<td style="border: 1px solid #000; padding: 6px; text-align: center;">'.$wish->created_at.'</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
            echo '</body>';
            echo '</html>';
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

    /**
     * Tandai Status Kirim Tamu Menjadi 'sudah'
     */
    public function markAsSent(Invitation $invitation, Guest $guest)
    {
        $this->authorize('update', $invitation);

        if ($guest->invitation_id !== $invitation->id) {
            abort(403);
        }

        $guest->update(['status_kirim' => 'sudah']);

        return back()->with('success', "Status kirim untuk {$guest->nama_tamu} diperbarui menjadi Sudah Dikirim.");
    }
}
