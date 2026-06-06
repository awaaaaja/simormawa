@extends('layouts.public')

@section('title', 'Beranda - SIM ORMAWA KM Universitas Adzkia')

@section('content')
    <section class="hero-pattern overflow-hidden bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:py-20 lg:grid-cols-2 lg:px-6 lg:py-24">
            <div>
                <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Public Portal SIM ORMAWA</span>
                <h1 class="mt-6 text-4xl font-black tracking-tight text-navy sm:text-5xl lg:text-6xl">Satu Portal untuk Semua Aktivitas Organisasi Mahasiswa.</h1>
                <p class="mt-6 max-w-xl text-base leading-8 text-slate-600 sm:text-lg">Pantau profil ORMAWA, program kerja, berita, kalender kegiatan, aspirasi, dan arsip dokumen public KM Universitas Adzkia dalam satu tempat.</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('ormawa') }}" class="btn-primary text-center">Lihat Data ORMAWA</a>
                    <a href="{{ route('aspirasi') }}" class="btn-secondary text-center">Kirim Aspirasi</a>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-4 shadow-soft ring-1 ring-slate-100">
                <div class="rounded-3xl bg-gradient-to-br from-navy via-primary-900 to-primary-600 p-5 text-white">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-primary-100">Dashboard Preview</p>
                            <h2 class="text-2xl font-black">Monitoring ORMAWA</h2>
                        </div>
                        <span class="rounded-2xl bg-white/15 px-3 py-2 text-xs font-bold">Public</span>
                    </div>
                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl bg-white/10 p-4"><p class="text-3xl font-black">{{ $stats['ormawa'] }}</p><p class="text-sm text-primary-100">ORMAWA Aktif</p></div>
                        <div class="rounded-2xl bg-white/10 p-4"><p class="text-3xl font-black">{{ $stats['hima'] }}</p><p class="text-sm text-primary-100">HIMA/HMPS</p></div>
                        <div class="rounded-2xl bg-white/10 p-4"><p class="text-3xl font-black">{{ $stats['program'] }}</p><p class="text-sm text-primary-100">Program Kerja</p></div>
                        <div class="rounded-2xl bg-white/10 p-4"><p class="text-3xl font-black">{{ $stats['agenda'] }}</p><p class="text-sm text-primary-100">Agenda Bulan Ini</p></div>
                    </div>
                    <div class="mt-5 rounded-2xl bg-white p-4 text-slate-800">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <p class="font-black">Status Dokumen</p>
                            <span class="text-xs font-bold text-primary-600">{{ now()->translatedFormat('F Y') }}</span>
                        </div>
                        @foreach ([['Proposal Disetujui', 78], ['RAB Tervalidasi', 64], ['LPJ Diterima', 52]] as [$label, $value])
                            <div class="mt-4">
                                <div class="flex justify-between text-sm"><span>{{ $label }}</span><span class="font-black">{{ $value }}%</span></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-[#0069d9]" style="width: {{ $value }}%"></div></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 lg:px-6">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['Total ORMAWA Aktif', $stats['ormawa'], 'BEM, MPM, HIMA, UKM, dan komunitas'], ['Program Kerja', $stats['program'], 'Agenda organisasi per periode'], ['Dokumen Arsip', $stats['dokumen'], 'Dokumen public siap diakses'], ['Kegiatan Bulan Ini', $stats['agenda'], 'Agenda tampil di kalender']] as [$label, $number, $desc])
                <div class="public-card p-6">
                    <p class="text-4xl font-black text-navy">{{ $number }}</p>
                    <p class="mt-2 font-black text-slate-800">{{ $label }}</p>
                    <p class="mt-2 text-sm leading-6 text-slate-500">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 lg:px-6">
        <div class="mb-8">
            <p class="text-sm font-black uppercase tracking-wider text-primary-600">Fitur Public</p>
            <h2 class="mt-2 text-3xl font-black text-navy">Akses informasi mahasiswa dibuat lebih mudah.</h2>
        </div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([['🏛️', 'Profil KM', 'Identitas, visi misi, struktur, dan nilai organisasi mahasiswa.'], ['👥', 'Data ORMAWA', 'Daftar BEM, MPM, HIMA/HMPS, UKM, komunitas, dan detailnya.'], ['🗓️', 'Kalender', 'Agenda kegiatan mahasiswa tersusun berdasarkan tanggal dan pelaksana.'], ['📝', 'Aspirasi', 'Ruang menyampaikan kritik, saran, laporan, dan rekomendasi.'], ['📁', 'Arsip', 'Dokumen public dapat dicari dan diunduh sesuai kebutuhan.'], ['📰', 'Berita', 'Publikasi kegiatan dan prestasi mahasiswa Universitas Adzkia.']] as [$icon, $title, $desc])
                <div class="public-card p-6 transition hover:-translate-y-1 hover:shadow-glow">
                    <div class="text-3xl">{{ $icon }}</div>
                    <h3 class="mt-4 text-xl font-black text-navy">{{ $title }}</h3>
                    <p class="mt-3 leading-7 text-slate-600">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-6">
            <div class="mb-8 flex items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-black uppercase tracking-wider text-primary-600">Berita Terbaru</p>
                    <h2 class="mt-2 text-3xl font-black text-navy">Kabar terbaru dari ORMAWA.</h2>
                </div>
                <a href="{{ route('berita') }}" class="hidden rounded-full bg-navy px-5 py-3 text-sm font-bold text-white md:block">Lihat Semua</a>
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                @forelse ($beritas as $berita)
                    <article class="public-card overflow-hidden transition hover:-translate-y-1 hover:shadow-glow">
                        <div class="h-44 bg-gradient-to-br from-primary-100 via-white to-primary-600"></div>
                        <div class="p-6">
                            <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-black text-primary-700">{{ $berita->kategori }}</span>
                            <h3 class="mt-4 line-clamp-2 text-xl font-black text-navy">{{ $berita->judul }}</h3>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags($berita->isi), 130) }}</p>
                            <a href="{{ route('berita.detail', $berita->slug) }}" class="mt-5 inline-flex font-black text-primary-700">Baca selengkapnya</a>
                        </div>
                    </article>
                @empty
                    <div class="public-card p-6 md:col-span-3">Belum ada berita publik.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
