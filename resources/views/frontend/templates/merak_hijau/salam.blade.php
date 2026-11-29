<section class="sec sec--paper" id="salam">
    {!! $corner !!}
    <div class="wrap">
        {!! $flo !!}
        <h2 class="title" data-split>Undangan Pernikahan</h2>
        <p class="lead" data-r="fade" style="--d:.5s; margin-top: 18px;">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>
        <div class="qr" data-r="fade" style="--d:.3s">
            <i></i><i></i><i></i><i></i>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&amp;data={{ urlencode(request()->url()) }}" alt="Kode QR untuk check-in">
            <p class="qr-cap">Scan untuk check-in</p>
        </div>
    </div>
</section>
