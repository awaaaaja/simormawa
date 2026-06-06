@extends('layouts.public')

@section('title', 'Profil KM - SIM ORMAWA')

@section('content')
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Profil KM</span>
            <h1 class="mt-5 max-w-4xl text-4xl font-black tracking-tight text-navy sm:text-5xl">Keluarga Mahasiswa Universitas Adzkia</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-600 sm:text-lg">Wadah bagi mahasiswa untuk berorganisasi, menyalurkan aspirasi, mengembangkan potensi, dan berkontribusi dalam kegiatan kampus.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-14 lg:grid-cols-3 lg:px-6">
        <div class="lg:col-span-2">
            <div class="public-card p-6 sm:p-8">
                <h2 class="text-2xl font-black text-navy">Tentang KM Universitas Adzkia</h2>
                <p class="mt-4 leading-8 text-slate-600">Keluarga Mahasiswa Universitas Adzkia merupakan ruang koordinasi organisasi mahasiswa yang mendukung pengembangan kepemimpinan, kreativitas, advokasi, kolaborasi, dan partisipasi aktif mahasiswa.</p>
                <p class="mt-4 leading-8 text-slate-600">Melalui SIM ORMAWA, data kelembagaan, program kerja, dokumen, berita, dan aspirasi mahasiswa dapat dikelola lebih tertib serta diakses dengan lebih mudah.</p>
                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-primary-50 p-5">
                        <h3 class="font-black text-navy">Visi</h3>
                        <p class="mt-2 leading-7 text-slate-600">Menjadi wadah mahasiswa yang aktif, kritis, kolaboratif, berintegritas, dan memberi dampak positif bagi lingkungan kampus.</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-5">
                        <h3 class="font-black text-navy">Misi</h3>
                        <p class="mt-2 leading-7 text-slate-600">Mendorong tata kelola organisasi yang tertib, meningkatkan partisipasi mahasiswa, serta menghadirkan kegiatan yang edukatif, produktif, dan bermanfaat.</p>
                    </div>
                </div>
            </div>
        </div>
        <aside class="space-y-4">
            <div class="rounded-3xl bg-navy p-6 text-white shadow-soft">
                <h3 class="text-xl font-black">Struktur KM</h3>
                <div class="mt-4 grid gap-3 text-sm text-slate-300">
                    <span>BEM Universitas Adzkia</span>
                    <span>MPM Universitas Adzkia</span>
                    <span>HIMA/HMPS Program Studi</span>
                    <span>UKM dan Komunitas Mahasiswa</span>
                </div>
            </div>
            <div class="public-card p-6">
                <h3 class="font-black text-navy">Link Cepat</h3>
                <div class="mt-4 grid gap-2 text-sm font-bold text-primary-700">
                    <a href="{{ route('ormawa') }}">Data ORMAWA</a>
                    <a href="{{ route('kalender') }}">Kalender Kegiatan</a>
                    <a href="{{ route('aspirasi') }}">Kirim Aspirasi</a>
                    <a href="{{ route('arsip') }}">Arsip Dokumen</a>
                </div>
            </div>
        </aside>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-14 lg:px-6">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['ORMAWA Aktif', $stats['ormawa']], ['HIMA/HMPS', $stats['hima']], ['UKM', $stats['ukm']], ['Program Kerja', $stats['program']]] as [$label, $number])
                <div class="public-card p-6">
                    <p class="text-4xl font-black text-primary-700">{{ $number }}</p>
                    <p class="mt-2 font-black text-navy">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 lg:px-6">
        <div class="public-section bg-white p-6 shadow-soft sm:p-8">
            <h2 class="text-2xl font-black text-navy">Nilai-Nilai Organisasi</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-4">
                @foreach (['Integritas', 'Kolaborasi', 'Transparansi', 'Kebermanfaatan'] as $nilai)
                    <div class="rounded-2xl bg-soft p-5 font-black text-navy">{{ $nilai }}</div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
