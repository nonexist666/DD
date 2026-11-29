@extends('customer.layouts.app')

@section('title', 'Top-Up Kuota - Beranjak')

@section('content')
    @php
        $tx = $activeTransaction;
        $txOrderId = $tx->order_id ?? null;
        $txStatus = $tx->status ?? null;
        $txAmount = (float) ($tx->amount ?? 0);
        $txQuota = (int) ($tx->jumlah_kuota ?? 0);
        $txId = $tx->id ?? null;

        $waText = urlencode(
            "Halo Admin, saya sudah melakukan checkout top-up {$txQuota} kuota dengan Order ID: {$txOrderId} " .
            "(Nominal: Rp " . number_format($txAmount, 0, ',', '.') . "). " .
            "Berikut saya lampirkan screenshot bukti transfer pembayarannya."
        );

        $statusMap = [
            'pending' => ['label' => 'Menunggu ACC Admin', 'class' => 'tag--warning', 'icon' => 'clock'],
            'success' => ['label' => 'Sukses', 'class' => 'tag--success', 'icon' => 'circle-check'],
            'failed' => ['label' => 'Gagal', 'class' => 'tag--danger', 'icon' => 'circle-x'],
            'expired' => ['label' => 'Kedaluwarsa', 'class' => 'tag--danger', 'icon' => 'circle-alert'],
        ];
    @endphp

    <div class="page-head reveal" style="--d:.1s">
        <h2>Top-Up Kuota</h2>
        <p>Pilih paket kuota, lakukan checkout, lalu konfirmasi pembayaran ke admin.</p>
        <div class="rule"></div>
    </div>

    @include('customer.partials.alerts')

    <section class="stats reveal" style="--d:.15s">
        <article class="stat">
            <div class="stat-top">
                <span class="stat-label">Kuota Saat Ini</span>
                <span class="stat-icon"><i data-lucide="wallet" class="ico"></i></span>
            </div>
            <div class="stat-value">{{ number_format($summary['kuota']) }}</div>
            <div class="stat-hint">Siap dipakai untuk undangan baru</div>
        </article>
        <article class="stat">
            <div class="stat-top">
                <span class="stat-label">Menunggu Konfirmasi</span>
                <span class="stat-icon"><i data-lucide="clock" class="ico"></i></span>
            </div>
            <div class="stat-value">{{ number_format($summary['pending']) }}</div>
            <div class="stat-hint">Transaksi pending</div>
        </article>
        <article class="stat">
            <div class="stat-top">
                <span class="stat-label">Transaksi Sukses</span>
                <span class="stat-icon"><i data-lucide="circle-check" class="ico"></i></span>
            </div>
            <div class="stat-value">{{ number_format($summary['success']) }}</div>
            <div class="stat-hint">Total top-up berhasil</div>
        </article>
    </section>

    @if($tx && $txOrderId)
        <section class="checkout-box reveal" style="--d:.2s;margin-bottom:24px;">
            <h4><i data-lucide="credit-card" class="ico"></i> Pesanan Top-Up</h4>
            <div class="checkout-meta">
                <div>
                    <span>Order ID</span>
                    <b>{{ $txOrderId }}</b>
                </div>
                <div>
                    <span>Jumlah Kuota</span>
                    <b>{{ $txQuota }} kuota</b>
                </div>
                <div>
                    <span>Nominal</span>
                    <b>Rp {{ number_format($txAmount, 0, ',', '.') }}</b>
                </div>
                <div>
                    <span>Status</span>
                    <b>
                        @php $st = $statusMap[$txStatus] ?? ['label' => ucfirst((string) $txStatus), 'class' => '']; @endphp
                        <span class="tag {{ $st['class'] }}">{{ $st['label'] }}</span>
                    </b>
                </div>
            </div>
            <p class="checkout-note">
                @if($txStatus === 'pending')
                    Selesaikan pembayaran melalui Midtrans. Setelah itu kirim <b>screenshot bukti pembayaran</b> ke admin melalui WhatsApp agar kuota segera ditambahkan.
                @elseif($txStatus === 'success')
                    Pembayaran berhasil. Kuota sudah ditambahkan ke akun Anda.
                @else
                    Transaksi ini tidak berhasil. Silakan buat pesanan baru atau hubungi admin.
                @endif
            </p>
            @if($txStatus === 'pending')
                <a href="https://wa.me/{{ $whatsappAdmin }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn-ok" style="margin-top:12px;">
                    <i data-lucide="message-circle" class="ico"></i> Konfirmasi via WhatsApp
                </a>
            @endif
        </section>
    @endif

    <div class="content-split reveal" style="--d:.25s">
        <div class="stack">
            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="wallet" class="ico"></i></span>
                        <div>
                            <h3>Pilih Paket Kuota</h3>
                            <p>Harga sudah termasuk seluruh fitur paket.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('customer.payment.checkout') }}" method="POST">
                    @csrf
                    <div class="plan-grid" style="margin-bottom:18px;">
                        @php
                            $pakets = [
                                ['value' => '5', 'name' => 'Hemat', 'quota' => 5, 'price' => 50000, 'desc' => 'Cocok untuk kebutuhan dasar.'],
                                ['value' => '15', 'name' => 'Pro', 'quota' => 15, 'price' => 120000, 'desc' => 'Paling hemat untuk beberapa undangan.'],
                                ['value' => '30', 'name' => 'Unlimited', 'quota' => 30, 'price' => 200000, 'desc' => 'Untuk kebutuhan besar dan reseller.'],
                            ];
                        @endphp
                        @foreach($pakets as $paket)
                            <div class="plan">
                                <input type="radio" name="paket" id="topup-{{ $paket['value'] }}" value="{{ $paket['value'] }}"
                                    {{ old('paket', '15') == $paket['value'] ? 'checked' : '' }} required>
                                <label for="topup-{{ $paket['value'] }}">
                                    <span class="plan-name">Paket {{ $paket['name'] }}</span>
                                    <span class="plan-quota">{{ $paket['quota'] }} <small>kuota</small></span>
                                    <span class="plan-price">Rp {{ number_format($paket['price'], 0, ',', '.') }}</span>
                                    <span class="plan-desc">{{ $paket['desc'] }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-tan btn-block">
                        <i data-lucide="credit-card" class="ico"></i> Checkout &amp; Buat Pesanan
                    </button>
                    <p class="muted-small" style="margin-top:10px;text-align:center;">
                        Pembayaran diproses melalui Midtrans. Setelah checkout, konfirmasi bukti transfer ke admin.
                    </p>
                </form>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="receipt" class="ico"></i></span>
                        <div>
                            <h3>Riwayat Transaksi</h3>
                            <p>10 transaksi terakhir Anda.</p>
                        </div>
                    </div>
                </div>

                @if($transactions->count())
                    <div class="table-wrap">
                        <table class="data">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Tanggal</th>
                                    <th>Kuota</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $trx)
                                    <tr>
                                        <td><span class="cell-strong">{{ $trx->order_id }}</span></td>
                                        <td><span class="cell-muted">{{ $trx->created_at?->format('d M Y H:i') }}</span></td>
                                        <td>{{ $trx->jumlah_kuota }} kuota</td>
                                        <td>Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                                        <td>
                                            @php $st = $statusMap[$trx->status] ?? ['label' => ucfirst($trx->status), 'class' => '']; @endphp
                                            <span class="tag {{ $st['class'] }}">{{ $st['label'] }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty">
                        <div class="empty-icon"><i data-lucide="receipt" class="ico"></i></div>
                        <h4>Belum ada transaksi</h4>
                        <p>Riwayat pembelian kuota akan muncul di sini.</p>
                    </div>
                @endif
            </section>
        </div>

        <div class="stack">
            <section class="panel">
                <div class="panel-head">
                    <div class="panel-head-group">
                        <span class="head-icon"><i data-lucide="list-ordered" class="ico"></i></span>
                        <div>
                            <h3>Cara Top-Up</h3>
                            <p>Ikuti langkah berikut.</p>
                        </div>
                    </div>
                </div>
                <div class="steps">
                    <div class="step"><div><b>Pilih paket</b><span>Tentukan jumlah kuota yang dibutuhkan.</span></div></div>
                    <div class="step"><div><b>Checkout</b><span>Pesanan dibuat dan status menjadi menunggu.</span></div></div>
                    <div class="step"><div><b>Bayar via Midtrans</b><span>Selesaikan pembayaran sesuai nominal.</span></div></div>
                    <div class="step"><div><b>Konfirmasi ke admin</b><span>Kirim screenshot bukti transfer via WhatsApp.</span></div></div>
                </div>
            </section>

            <section class="panel contact-card">
                <div class="contact-icon"><i data-lucide="shield-check" class="ico"></i></div>
                <h4>Butuh Kuota Manual?</h4>
                <p>Admin dapat menambahkan kuota secara manual setelah verifikasi pembayaran.</p>
                <a href="{{ route('customer.request.quota') }}" class="btn btn-ghost btn-block">
                    <i data-lucide="message-circle" class="ico"></i> Request Kuota via WhatsApp
                </a>
            </section>
        </div>
    </div>
@endsection
