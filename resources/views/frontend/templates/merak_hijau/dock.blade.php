<nav class="dock" aria-label="Navigasi bagian">
    @foreach($nav as $n)
        <a href="#{{ $n[0] }}" aria-label="{{ $n[1] }}" title="{{ $n[1] }}">{!! $i($n[2]) !!}</a>
    @endforeach
</nav>
