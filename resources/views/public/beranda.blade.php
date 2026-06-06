@extends('layouts.public')

@section('title', 'Beranda - SIM ORMAWA KM Universitas Adzkia')

@section('content')
    <section class="hero-pattern overflow-hidden bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:py-20 lg:grid-cols-2 lg:px-6 lg:py-24">
            <div>
                <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Portal ORMAWA KM Universitas Adzkia</span>
                <h1 class="mt-6 text-4xl font-black tracking-tight text-navy sm:text-5xl lg:text-6xl">Informasi organisasi mahasiswa Universitas Adzkia dalam satu portal.</h1>
                <p class="mt-6 max-w-xl text-base leading-8 text-slate-600 sm:text-lg">Akses profil ORMAWA, program kerja, berita kegiatan, kalender agenda, arsip dokumen, dan kanal aspirasi mahasiswa secara lebih mudah dan tertata.</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('ormawa') }}" class="btn-primary text-center">Lihat ORMAWA</a>
                    <a href="{{ route('aspirasi') }}" class="btn-secondary text-center">Kirim Aspirasi</a>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-4 shadow-soft ring-1 ring-slate-100">
                <div class="rounded-3xl bg-gradient-to-br from-navy via-primary-900 to-primary-600 p-5 text-white">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-primary-100">Ringkasan Informasi</p>
                            <h2 class="text-2xl font-black">Aktivitas ORMAWA</h2>
                        </div>
                        <span class="rounded-2xl bg-white/15 px-3 py-2 text-xs font-bold">Terkini</span>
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
        <div class="mb-8">
            <p class="text-sm font-black uppercase tracking-wider text-primary-600">Ringkasan Informasi</p>
            <h2 class="mt-2 text-3xl font-black text-navy">Aktivitas ORMAWA</h2>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['ORMAWA Aktif', $stats['ormawa'], 'BEM, MPM, HIMA/HMPS, UKM, dan komunitas mahasiswa.'], ['Program Kerja', $stats['program'], 'Program dan kegiatan yang disusun oleh setiap ORMAWA.'], ['Arsip Dokumen', $stats['dokumen'], 'Dokumen publik yang dapat diakses sesuai kebutuhan.'], ['Agenda Bulan Ini', $stats['agenda'], 'Kegiatan mahasiswa yang telah terjadwal.']] as [$label, $number, $desc])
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
            <p class="text-sm font-black uppercase tracking-wider text-primary-600">Layanan Portal</p>
            <h2 class="mt-2 text-3xl font-black text-navy">Informasi ORMAWA disajikan lebih rapi dan mudah diakses.</h2>
            <p class="mt-3 max-w-3xl leading-7 text-slate-600">Portal ini membantu mahasiswa, pengurus organisasi, dan pihak kampus dalam melihat data kelembagaan, kegiatan, dokumen, serta aspirasi mahasiswa.</p>
        </div>
        @php
            $services = [
                ['building', 'Profil KM', 'Informasi tentang identitas, arah gerak, struktur, dan nilai Keluarga Mahasiswa Universitas Adzkia.'],
                ['users', 'Data ORMAWA', 'Daftar organisasi mahasiswa aktif beserta profil, pengurus, divisi, dan program kerjanya.'],
                ['calendar', 'Kalender', 'Agenda kegiatan mahasiswa yang disusun berdasarkan waktu dan pelaksana.'],
                ['message', 'Aspirasi', 'Ruang bagi mahasiswa untuk menyampaikan masukan, kritik, laporan, atau rekomendasi.'],
                ['archive', 'Arsip', 'Dokumen publik ORMAWA yang tersusun dan dapat dicari sesuai kebutuhan.'],
                ['newspaper', 'Berita', 'Informasi terbaru tentang kegiatan, prestasi, dan dinamika organisasi mahasiswa.'],
            ];
        @endphp
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as [$icon, $title, $desc])
                <div class="public-card p-6 transition hover:-translate-y-1 hover:shadow-glow">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-50 text-primary-700">
                        @switch($icon)
                            @case('building')
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M6 21V7l6-4 6 4v14M9 21v-4h6v4M9 9h.01M15 9h.01M9 13h.01M15 13h.01"/></svg>
                                @break
                            @case('users')
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                @break
                            @case('calendar')
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>
                                @break
                            @case('message')
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"/></svg>
                                @break
                            @case('archive')
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M5 6v14h14V6M4 3h16v3H4zM9 10h6"/></svg>
                                @break
                            @case('newspaper')
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20V4H6a2 2 0 0 0-2 2v13.5ZM8 8h8M8 12h8M8 16h5"/></svg>
                                @break
                        @endswitch
                    </div>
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
                    <p class="text-sm font-black uppercase tracking-wider text-primary-600">Berita ORMAWA</p>
                    <h2 class="mt-2 text-3xl font-black text-navy">Kabar terbaru dari kegiatan mahasiswa.</h2>
                    <p class="mt-3 max-w-3xl leading-7 text-slate-600">Ikuti informasi kegiatan, prestasi, kolaborasi, dan agenda organisasi mahasiswa Universitas Adzkia.</p>
                </div>
                <a href="{{ route('berita') }}" class="hidden rounded-full bg-navy px-5 py-3 text-sm font-bold text-white md:block">Lihat Semua Berita</a>
            </div>
            @php
                $newsDescriptions = [
                    'MPM Gelar Forum Aspirasi Mahasiswa Bulanan' => 'Forum ini menjadi ruang dialog mahasiswa untuk menyampaikan aspirasi, membahas isu kampus, dan menyusun rekomendasi kepada pihak terkait.',
                    'HIMA Informatika Adakan Workshop UI/UX' => 'Kegiatan ini memperkenalkan dasar desain antarmuka dan pengalaman pengguna kepada mahasiswa melalui sesi praktik dan diskusi.',
                    'UKM Seni Tampilkan Pentas Kolaborasi' => 'Pentas kolaborasi ini menjadi ruang bagi mahasiswa untuk menampilkan karya, memperkuat kreativitas, dan membangun apresiasi seni di lingkungan kampus.',
                ];
            @endphp
            <div class="grid gap-5 md:grid-cols-3">
                @forelse ($beritas as $berita)
                    <article class="public-card overflow-hidden transition hover:-translate-y-1 hover:shadow-glow">
                        <div class="h-44 bg-gradient-to-br from-primary-100 via-white to-primary-600"></div>
                        <div class="p-6">
                            <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-black text-primary-700">{{ $berita->kategori }}</span>
                            <h3 class="mt-4 line-clamp-2 text-xl font-black text-navy">{{ $berita->judul }}</h3>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">{{ $newsDescriptions[$berita->judul] ?? \Illuminate\Support\Str::limit(strip_tags($berita->isi), 130) }}</p>
                            <a href="{{ route('berita.detail', $berita->slug) }}" class="mt-5 inline-flex font-black text-primary-700">Baca selengkapnya</a>
                        </div>
                    </article>
                @empty
                    <div class="public-card p-6 md:col-span-3">Belum ada berita yang dipublikasikan.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
