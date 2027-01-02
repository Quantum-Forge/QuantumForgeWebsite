@extends('layouts.app')

@section('title', 'Kebijakan Privasi | Quantum Forge')
@section('meta_description', 'Kebijakan privasi Quantum Forge: data yang dikumpulkan dari situs quantumitco.com dan formulir kontak.')

@section('content')
<section class="service-banner-section" style="background-image:url('{{ asset('images/background/intro-2.png') }}')">
    <div class="auto-container">
        <div class="content-box">
            <h1>Kebijakan <span>Privasi</span></h1>
            <div class="text">Cara kami menangani data pengunjung situs dan prospek bisnis.</div>
        </div>
    </div>
</section>

<div class="auto-container py-5">
    <div class="text">
        <p>Kami mengumpulkan data yang Anda kirim melalui formulir kontak (nama, telepon, topik, pesan) hanya untuk menanggapi permintaan Anda. Data tidak dijual ke pihak ketiga.</p>
        <p>Situs dapat menggunakan log server dasar (alamat IP, peramban) untuk keamanan dan analitik agregat. Cookie esensial dapat digunakan untuk fungsi situs.</p>
        <p>Untuk akses, koreksi, atau penghapusan data, hubungi <a href="mailto:support@quantumitco.com">support@quantumitco.com</a>. Lihat juga <a href="{{ route('terms') }}">syarat &amp; ketentuan</a>.</p>
    </div>
</div>
@endsection