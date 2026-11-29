{{-- Notifikasi & validasi global --}}
@if(session('success'))
    <div class="alert alert--ok" role="status">
        <i data-lucide="circle-check" class="ico"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if(session('error'))
    <div class="alert alert--err" role="alert">
        <i data-lucide="circle-alert" class="ico"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

@if($errors->any())
    <div class="alert alert--err" role="alert">
        <i data-lucide="circle-alert" class="ico"></i>
        <div>
            <b>Ada kesalahan:</b>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
