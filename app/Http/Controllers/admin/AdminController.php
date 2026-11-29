<?php

// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\QuotaHistory;
use App\Models\Setting;
use App\Models\Template;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalInvitations = \App\Models\Invitation::count();
        $totalTemplates = Template::count();
        $totalTransactions = \App\Models\Transaction::where('status', 'success')->sum('amount');
        $pendingTransactions = \App\Models\Transaction::with('user')->where('status', 'pending')->latest()->get();
        $recentLogs = ActivityLog::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalInvitations', 'totalTemplates', 'totalTransactions', 'pendingTransactions', 'recentLogs'));
    }

    public function approveTransaction(Request $request, \App\Models\Transaction $transaction)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action. Akses khusus Administrator.');
        }

        if ($transaction->status === 'success') {
            return back()->with('error', 'Transaksi ini sudah disetujui sebelumnya.');
        }

        DB::transaction(function () use ($transaction, $request) {
            $transaction->update([
                'status' => 'success',
                'paid_at' => now(),
            ]);

            // Tambah kuota user
            $user = $transaction->user;
            $user->increment('kuota', $transaction->jumlah_kuota);

            // Catat riwayat kuota
            QuotaHistory::create([
                'user_id' => $user->id,
                'jumlah' => $transaction->jumlah_kuota,
                'tipe' => 'penambahan',
                'keterangan' => 'Top-up kuota disetujui Admin (Order ID: '.$transaction->order_id.')',
            ]);

            // Catat log aktivitas
            ActivityLog::create([
                'user_id' => auth()->id(),
                'aksi' => 'APPROVE_TOPUP',
                'deskripsi' => "Menyetujui top-up kuota sebanyak {$transaction->jumlah_kuota} untuk user: {$user->email} (Order: {$transaction->order_id})",
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('success', "Top-up kuota untuk {$transaction->user->name} berhasil disetujui (ACC).");
    }

    // ==========================================
    // 3.1 MANAJEMEN USER & KUOTA
    // ==========================================

    public function usersIndex()
    {
        $users = User::withCount('invitations')->latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function tambahKuotasi(Request $request, User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action. Akses khusus Administrator.');
        }

        // dd($user);
        $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($request, $user) {
            // Tambah kuota user
            $user->increment('kuota', $request->jumlah);

            // Catat riwayat kuota
            QuotaHistory::create([
                'user_id' => $user->id,
                'jumlah' => $request->jumlah,
                'tipe' => 'penambahan',
                'keterangan' => $request->keterangan ?? 'Top-up kuota oleh Admin',
            ]);

            // Catat log aktivitas
            ActivityLog::create([
                'user_id' => auth()->id(),
                'aksi' => 'TOP_UP_KUOTA',
                'deskripsi' => "Menambahkan kuota sebanyak {$request->jumlah} untuk user: {$user->email}",
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('success', "Berhasil menambahkan kuota ke akun {$user->name}.");
    }

    // ==========================================
    // 3.2 MANAJEMEN TEMPLATE & KATALOG
    // ==========================================

    public function templatesIndex()
    {
        $templates = Template::latest()->paginate(10);

        return view('admin.templates.index', compact('templates'));
    }

    public function storeTemplate(Request $request)
    {
        // Auto-generate slug dari nama_template jika tidak dikirim dari form
        $request->merge([
            'slug' => $request->slug ?? Str::slug($request->nama_template),
        ]);
        $request->validate([
            'nama_template' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'unique:templates,slug'],
            'deskripsi' => ['nullable', 'string'],
            'preview_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('preview_image')) {
            $imagePath = $request->file('preview_image')->store('templates', 'public');
        }

        Template::create([
            'nama_template' => $request->nama_template,
            'slug' => $request->slug,
            'deskripsi' => $request->deskripsi,
            'preview_image' => $imagePath,
            'is_active' => true,
        ]);

        return back()->with('success', 'Template baru berhasil ditambahkan.');
    }

    // ==========================================
    // 3.3 PENGATURAN SISTEM & WHATSAPP PUSAT
    // ==========================================

    public function settingsIndex()
    {
        $settings = Setting::all()->pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'whatsapp_admin' => ['required', 'string', 'max:20'],
            'site_name' => ['required', 'string', 'max:255'],
        ]);

        foreach ($request->only(['whatsapp_admin', 'site_name']) as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'UPDATE_SETTINGS',
            'deskripsi' => 'Memperbarui konfigurasi sistem/WhatsApp pusat',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    // ==========================================
    // 3.4 LOG AKTIVITAS OTOMATIS (AUDIT TRAIL)
    // ==========================================

    public function logsIndex(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('search')) {
            $query->where('aksi', 'like', '%'.$request->search.'%')
                ->orWhere('deskripsi', 'like', '%'.$request->search.'%');
        }

        $logs = $query->paginate(15);

        return view('admin.logs.index', compact('logs'));
    }
}
