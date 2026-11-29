{{-- Kartu undangan untuk carousel mobile --}}
<div class="inv-card">
    <div class="inv-head">
        <div style="min-width:0;">
            <div class="inv-name">{{ $inv->nama_panggilan_pria }} &amp; {{ $inv->nama_panggilan_wanita }}</div>
            <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" rel="noopener" class="slug-link">
                /{{ $inv->slug }}
            </a>
        </div>
        <span class="tag tag--primary">{{ $inv->paket }}</span>
    </div>

    <div class="inv-meta">
        <span class="cell-muted">{{ $inv->template->nama_template ?? 'Template' }}</span>
        <span class="cell-muted">
            {{ $inv->tayang_mulai ? \Illuminate\Support\Carbon::parse($inv->tayang_mulai)->format('d M Y') : '-' }}
            &ndash;
            {{ $inv->tayang_berakhir ? \Illuminate\Support\Carbon::parse($inv->tayang_berakhir)->format('d M Y') : '-' }}
        </span>
        <span class="cell-muted">
            {{ $inv->guests_count ?? $inv->guests->count() }} tamu &middot;
            {{ $inv->rsvps_count ?? $inv->rsvps->count() }} RSVP
        </span>
    </div>

    <div class="inv-actions">
        <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-icon btn-sm" title="Lihat" aria-label="Lihat undangan">
            <i data-lucide="eye" class="ico"></i>
        </a>
        <a href="{{ route('customer.invitations.edit', $inv->id) }}" class="btn btn-ghost btn-icon btn-sm" title="Edit" aria-label="Edit undangan">
            <i data-lucide="pencil" class="ico"></i>
        </a>
        <a href="{{ route('customer.guests.export.rsvp', $inv->id) }}" class="btn btn-ghost btn-icon btn-sm" title="Export RSVP" aria-label="Export RSVP">
            <i data-lucide="download" class="ico"></i>
        </a>
        <a href="{{ route('customer.guests.export.wishes', $inv->id) }}" class="btn btn-ghost btn-icon btn-sm" title="Export ucapan" aria-label="Export ucapan">
            <i data-lucide="heart" class="ico"></i>
        </a>
        <form action="{{ route('customer.invitations.destroy', $inv->id) }}" method="POST" onsubmit="return confirm('Hapus undangan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-icon btn-sm" title="Hapus" aria-label="Hapus undangan">
                <i data-lucide="trash-2" class="ico"></i>
            </button>
        </form>
    </div>
</div>
