@extends('layouts.public')

@section('title', 'Berita ORMAWA - SIM ORMAWA')

@section('content')
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Berita ORMAWA</span>
            <h1 class="mt-5 max-w-4xl text-4xl font-black tracking-tight text-navy sm:text-5xl">Kabar terbaru dari kegiatan mahasiswa.</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-600 sm:text-lg">Ikuti informasi kegiatan, prestasi, kolaborasi, dan agenda organisasi mahasiswa Universitas Adzkia.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 lg:px-6">
        <div class="mb-8 flex gap-2 overflow-x-auto pb-2">
            <a href="{{ route('berita') }}" @class(['shrink-0 rounded-full px-4 py-2 text-sm font-black', 'bg-primary-600 text-white' => ! $kategori, 'bg-white text-slate-700 shadow-sm' => $kategori])>Semua</a>
            @foreach ($kategoris as $item)
                <a href="{{ route('berita', ['kategori' => $item]) }}" @class(['shrink-0 rounded-full px-4 py-2 text-sm font-black', 'bg-primary-600 text-white' => $kategori === $item, 'bg-white text-slate-700 shadow-sm' => $kategori !== $item])>{{ $item }}</a>
            @endforeach
        </div>

        @php
            $newsDescriptions = [
                'MPM Gelar Forum Aspirasi Mahasiswa Bulanan' => 'Forum ini menjadi ruang dialog mahasiswa untuk menyampaikan aspirasi, membahas isu kampus, dan menyusun rekomendasi kepada pihak terkait.',
                'HIMA Informatika Adakan Workshop UI/UX' => 'Kegiatan ini memperkenalkan dasar desain antarmuka dan pengalaman pengguna kepada mahasiswa melalui sesi praktik dan diskusi.',
                'UKM Seni Tampilkan Pentas Kolaborasi' => 'Pentas kolaborasi ini menjadi ruang bagi mahasiswa untuk menampilkan karya, memperkuat kreativitas, dan membangun apresiasi seni di lingkungan kampus.',
            ];
        @endphp
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($beritas as $berita)
                @php $imageUrl = \App\Http\Controllers\PublicController::publicFileUrl($berita->gambar); @endphp
                <article class="public-card overflow-hidden transition hover:-translate-y-1 hover:shadow-glow">
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="{{ $berita->judul }}" class="h-48 w-full object-cover">
                    @else
                        <div class="h-48 bg-gradient-to-br from-primary-100 via-white to-primary-600"></div>
                    @endif
                    <div class="p-6">
                        <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-black text-primary-700">{{ $berita->kategori }}</span>
                        <h2 class="mt-4 line-clamp-2 text-xl font-black text-navy">{{ $berita->judul }}</h2>
                        <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">{{ $newsDescriptions[$berita->judul] ?? \Illuminate\Support\Str::limit(strip_tags($berita->isi), 140) }}</p>
                        <div class="mt-5 flex items-center justify-between gap-4">
                            <span class="text-xs font-bold text-slate-500">{{ $berita->published_at?->translatedFormat('d F Y') }}</span>
                            <a href="{{ route('berita.detail', $berita->slug) }}" class="font-black text-primary-700">Baca</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="public-card p-6 md:col-span-2 lg:col-span-3">Belum ada berita untuk filter ini.</div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $beritas->links() }}
        </div>
    </section>
@endsection
