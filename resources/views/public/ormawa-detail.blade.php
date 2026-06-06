@extends('layouts.public')

@section('title', $ormawa->name . ' - SIM ORMAWA')

@section('content')
    @php
        $logoUrl = \App\Http\Controllers\PublicController::publicFileUrl($ormawa->logo);
        $bannerUrl = \App\Http\Controllers\PublicController::publicFileUrl($ormawa->banner);
        $initials = \Illuminate\Support\Str::of($ormawa->name)->explode(' ')->map(fn ($word) => \Illuminate\Support\Str::substr($word, 0, 1))->take(2)->join('');
        $statusLabels = ['planned' => 'Direncanakan', 'ongoing' => 'Berjalan', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
    @endphp

    <section class="relative min-h-[460px] overflow-hidden bg-navy">
        @if ($bannerUrl)
            <img src="{{ $bannerUrl }}" alt="Banner {{ $ormawa->name }}" class="absolute inset-0 h-full w-full object-cover opacity-45">
        @else
            <div class="hero-pattern absolute inset-0 opacity-20"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-[#071527] via-[#071527]/75 to-[#071527]/20"></div>
        <div class="relative mx-auto flex min-h-[460px] max-w-7xl items-end px-4 py-12 lg:px-6">
            <div class="flex max-w-4xl flex-col gap-6 sm:flex-row sm:items-end">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo {{ $ormawa->name }}" class="h-28 w-28 rounded-3xl border-4 border-white/80 bg-white object-cover shadow-glow">
                @else
                    <div class="flex h-28 w-28 items-center justify-center rounded-3xl border-4 border-white/80 bg-primary-600 text-3xl font-black text-white shadow-glow">{{ $initials }}</div>
                @endif
                <div>
                    <span class="inline-flex rounded-full bg-white/15 px-4 py-2 text-sm font-black text-white ring-1 ring-white/20 backdrop-blur-lg">{{ $ormawa->type }}</span>
                    <h1 class="mt-4 text-4xl font-black text-white sm:text-5xl">{{ $ormawa->name }}</h1>
                    <p class="mt-4 max-w-3xl text-base leading-8 text-slate-200">{{ $ormawa->short_description ?: $ormawa->description }}</p>
                    <div class="mt-5 flex flex-wrap gap-3 text-sm font-bold text-white">
                        @if ($ormawa->instagram)<a href="https://instagram.com/{{ ltrim($ormawa->instagram, '@') }}" target="_blank" class="rounded-full bg-white/15 px-4 py-2 backdrop-blur-lg">{{ $ormawa->instagram }}</a>@endif
                        @if ($ormawa->email)<a href="mailto:{{ $ormawa->email }}" class="rounded-full bg-white/15 px-4 py-2 backdrop-blur-lg">{{ $ormawa->email }}</a>@endif
                        @if ($ormawa->website)<a href="{{ $ormawa->website }}" target="_blank" class="rounded-full bg-white/15 px-4 py-2 backdrop-blur-lg">Website</a>@endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 lg:px-6">
        <nav class="mb-8 flex flex-wrap gap-2">
            @foreach ([['profil', 'Profil'], ['visi-misi', 'Visi & Misi'], ['pengurus', 'Pengurus'], ['divisi', 'Divisi'], ['program-unggulan', 'Program Kerja']] as [$target, $label])
                <a href="#{{ $target }}" class="rounded-full bg-white px-4 py-2 text-sm font-black text-slate-700 shadow-sm ring-1 ring-slate-100 hover:bg-primary-50 hover:text-primary-700">{{ $label }}</a>
            @endforeach
        </nav>

        <div id="profil" class="grid gap-6 lg:grid-cols-[1.5fr_0.8fr]">
            <article class="public-card p-6 sm:p-8">
                <span class="text-sm font-black uppercase text-primary-700">Tentang Organisasi</span>
                <h2 class="mt-3 text-3xl font-black text-navy">{{ $ormawa->name }}</h2>
                <p class="mt-5 whitespace-pre-line leading-8 text-slate-600">{{ $ormawa->description ?: ($ormawa->name . ' menjadi wadah bagi mahasiswa untuk mengembangkan kepemimpinan, kolaborasi, kreativitas, dan kontribusi melalui kegiatan yang sesuai dengan karakter organisasi.') }}</p>
                <div class="mt-7 rounded-2xl bg-soft p-5">
                    <h3 class="font-black text-navy">Tujuan Organisasi</h3>
                    <p class="mt-2 whitespace-pre-line leading-7 text-slate-600">{{ $ormawa->objectives ?: 'Membangun organisasi yang tertib, terbuka, kolaboratif, dan mampu menghadirkan program yang bermanfaat bagi mahasiswa serta lingkungan kampus.' }}</p>
                </div>
            </article>
            <aside class="rounded-3xl bg-navy p-6 text-white shadow-soft">
                <h2 class="text-xl font-black">Informasi ORMAWA</h2>
                <dl class="mt-6 space-y-5 text-sm">
                    <div><dt class="font-black text-slate-400">Jenis Organisasi</dt><dd class="mt-1">{{ $ormawa->type }}</dd></div>
                    <div><dt class="font-black text-slate-400">Ketua Umum</dt><dd class="mt-1">{{ $ormawa->ketua ?: '-' }}</dd></div>
                    <div><dt class="font-black text-slate-400">Periode Kepengurusan</dt><dd class="mt-1">{{ $ormawa->periode ?: '-' }}</dd></div>
                    <div><dt class="font-black text-slate-400">Kontak</dt><dd class="mt-1">{{ $ormawa->phone ?: '-' }}</dd></div>
                    <div><dt class="font-black text-slate-400">Sekretariat</dt><dd class="mt-1 leading-6">{{ $ormawa->address ?: 'Universitas Adzkia, Padang' }}</dd></div>
                </dl>
            </aside>
        </div>

        <div id="visi-misi" class="mt-10 grid gap-6 md:grid-cols-2">
            <article class="public-card p-6 sm:p-8">
                <span class="text-sm font-black uppercase text-primary-700">Arah Organisasi</span>
                <h2 class="mt-3 text-2xl font-black text-navy">Visi</h2>
                <p class="mt-4 whitespace-pre-line leading-8 text-slate-600">{{ $ormawa->vision ?: 'Visi belum tersedia.' }}</p>
            </article>
            <article class="public-card p-6 sm:p-8">
                <span class="text-sm font-black uppercase text-primary-700">Langkah Strategis</span>
                <h2 class="mt-3 text-2xl font-black text-navy">Misi</h2>
                <p class="mt-4 whitespace-pre-line leading-8 text-slate-600">{{ $ormawa->mission ?: 'Misi belum tersedia.' }}</p>
            </article>
        </div>

        <section id="pengurus" class="mt-14">
            <div class="max-w-3xl">
                <span class="text-sm font-black uppercase text-primary-700">Orang di Balik Organisasi</span>
                <h2 class="mt-3 text-3xl font-black text-navy">Struktur Pengurus</h2>
                <p class="mt-3 leading-7 text-slate-600">Kenali pengurus yang menjalankan program, koordinasi, dan kegiatan organisasi pada periode kepengurusan berjalan.</p>
            </div>

            @if ($ormawa->members->isNotEmpty())
                <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($ormawa->members as $member)
                        @include('public.partials.ormawa-member-card', ['member' => $member])
                    @endforeach
                </div>
            @endif

            @forelse ($ormawa->divisions as $division)
                @if ($division->members->isNotEmpty())
                    <div class="mt-9">
                        <h3 class="text-xl font-black text-navy">{{ $division->name }}</h3>
                        <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($division->members as $member)
                                @include('public.partials.ormawa-member-card', ['member' => $member])
                            @endforeach
                        </div>
                    </div>
                @endif
            @empty
                @if ($ormawa->pengurus->isNotEmpty())
                    <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($ormawa->pengurus as $pengurus)
                            <article class="public-card p-5">
                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-primary-50 text-xl font-black text-primary-700">{{ \Illuminate\Support\Str::substr($pengurus->nama, 0, 1) }}</div>
                                <h3 class="mt-4 font-black text-navy">{{ $pengurus->nama }}</h3>
                                <p class="text-sm font-bold text-primary-700">{{ $pengurus->jabatan }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $pengurus->divisi ?: $pengurus->prodi }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            @endforelse
        </section>

        <section id="divisi" class="mt-14">
            <span class="text-sm font-black uppercase text-primary-700">Ruang Kolaborasi</span>
            <h2 class="mt-3 text-3xl font-black text-navy">Divisi, Kementerian, dan Komisi</h2>
            <div class="mt-7 grid gap-5 lg:grid-cols-2">
                @forelse ($ormawa->divisions as $division)
                    <article class="public-card p-6">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-xl font-black text-navy">{{ $division->name }}</h3>
                            <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-black text-primary-700">{{ $division->type ?: 'Unit' }}</span>
                        </div>
                        <p class="mt-4 leading-7 text-slate-600">{{ $division->description ?: 'Deskripsi unit belum tersedia.' }}</p>
                        <div class="mt-5 rounded-2xl bg-soft p-4">
                            <h4 class="text-sm font-black text-navy">Tugas Utama</h4>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $division->main_tasks ?: '-' }}</p>
                        </div>
                        @if ($division->featured_programs)
                            <p class="mt-4 text-sm font-bold text-primary-700">Program unggulan: {{ $division->featured_programs }}</p>
                        @endif
                    </article>
                @empty
                    <div class="public-card p-6 lg:col-span-2">Data divisi belum tersedia. Informasi akan ditampilkan setelah pengelola ORMAWA melengkapi profil organisasi.</div>
                @endforelse
            </div>
        </section>

        <section id="program-unggulan" class="mt-14">
            <span class="text-sm font-black uppercase text-primary-700">Dampak dan Karya</span>
            <h2 class="mt-3 text-3xl font-black text-navy">Program Kerja Unggulan</h2>
            <div class="mt-7 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($ormawa->programs as $program)
                    @php $coverUrl = \App\Http\Controllers\PublicController::publicFileUrl($program->cover_image); @endphp
                    <article class="public-card overflow-hidden">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="{{ $program->name }}" class="aspect-[16/9] w-full object-cover">
                        @else
                            <div class="hero-pattern flex aspect-[16/9] items-end bg-navy p-5"><span class="text-2xl font-black text-white">{{ $program->name }}</span></div>
                        @endif
                        <div class="p-5">
                            <div class="flex flex-wrap gap-2">
                                <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-black text-primary-700">{{ ucfirst($program->category) }}</span>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-700">{{ $statusLabels[$program->status] ?? ucfirst($program->status) }}</span>
                            </div>
                            <h3 class="mt-4 text-xl font-black text-navy">{{ $program->name }}</h3>
                            <p class="mt-3 line-clamp-3 leading-7 text-slate-600">{{ $program->description }}</p>
                            <p class="mt-4 text-sm font-bold text-slate-500">{{ $program->division?->name ?: 'Program ORMAWA' }} &middot; {{ $program->period ?: 'Periode berjalan' }}</p>
                        </div>
                    </article>
                @empty
                    <div class="public-card p-6 md:col-span-2 lg:col-span-3">Program kerja belum tersedia. Informasi akan ditampilkan setelah pengelola ORMAWA menambahkan data program.</div>
                @endforelse
            </div>
        </section>
    </section>
@endsection
