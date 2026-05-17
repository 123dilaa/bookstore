@extends('layouts.app')

@section('content')
<div class="split--orders">
	<div class="hero-card">
		<div class="hero-kicker">Tentang Web Book</div>
			<h1 class="hero-title" style="max-width: 12ch">Bukan sekadar toko buku.</h1>
			<p class="hero-copy">Web Book dibuat agar eksplorasi buku, proses checkout, dan pelacakan pesanan terasa ringan — visualnya clean dan cocok untuk pengguna yang menyukai UI modern.</p>
	</div>
	<div class="panel">
		<div class="timeline">
			<div class="timeline__item is-active"><span class="timeline__dot"></span><span>Temukan buku dengan tampilan berani dan ramah Gen Z.</span></div>
			<div class="timeline__item is-active"><span class="timeline__dot"></span><span>Pilih pembayaran: QRIS, transfer bank, atau tunai saat checkout.</span></div>
			<div class="timeline__item is-active"><span class="timeline__dot"></span><span>Lacak status pesanan langsung dari akun kamu.</span></div>
		</div>
	</div>
</div>
@endsection
