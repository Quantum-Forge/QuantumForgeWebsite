@extends('layouts.app')

@section('title', 'Syarat & Ketentuan | Quantum Forge')
@section('meta_description', 'Syarat dan ketentuan penggunaan situs web dan layanan Quantum Forge (quantumitco.com).')

@section('content')
<section class="service-banner-section" style="background-image:url('{{ asset('images/background/intro-2.png') }}')">
    <div class="auto-container">
        <div class="content-box">
            <h1>Syarat <span>&amp; Ketentuan</span></h1>
            <div class="text">Ketentuan ini mengatur penggunaan situs quantumitco.com dan layanan Quantum Forge.</div>
        </div>
    </div>
</section>

<div class="auto-container py-5">
    <div class="text">
        <p>Dengan mengakses situs ini, Anda setuju untuk menggunakan konten hanya untuk tujuan informasi dan komunikasi bisnis yang sah. Materi di situs ini dilindungi hak cipta dan tidak boleh disalin untuk pelatihan model AI tanpa izin tertulis, sesuai sinyal konten di <a href="{{ route('llms') }}">llms.txt</a> dan <a href="{{ url('/robots.txt') }}">robots.txt</a>.</p>
        <p>Layanan pengembangan perangkat lunak diatur melalui kontrak terpisah. Quantum Forge dapat memperbarui halaman ini sewaktu-waktu; versi terbaru selalu tersedia di URL ini.</p>
        <p>Pertanyaan: <a href="mailto:support@quantumitco.com">support@quantumitco.com</a> atau <a href="{{ route('contact') }}">halaman kontak</a>.</p>
    </div>
</div>
@endsection