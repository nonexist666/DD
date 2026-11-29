@if($invitation->loveStories->count() > 0)
    <section class="sec sec--dark" id="cerita">
        <div class="bot-corner c--bl">{!! $corner !!}</div>
        <div class="bot-corner c--br">{!! $corner !!}</div>
        <div class="wrap">
            <h2 class="title" data-split>Kisah Cinta</h2>
            {!! $flo !!}
            <div class="tl">
                @foreach($invitation->loveStories as $story)
                    <div class="story" data-r="wipe">
                        @if($story->tahun)<span class="story-year">{{ $story->tahun }}</span>@endif
                        <h3>{{ $story->judul }}</h3>
                        <p>{{ $story->deskripsi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
