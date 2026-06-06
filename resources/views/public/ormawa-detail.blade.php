@extends('layouts.public')

@section('title', $ormawa->nama . ' - SIM ORMAWA')

@section('content')
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <div class="flex flex-col gap-6 md:flex-row md:items-center">
                @php $logoUrl = \App\Http\Controllers\PublicController::publicFileUrl($ormawa->logo); @endphp
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo {{ $ormawa->nama }}" class="h-24 w-24 rounded-3xl object-cover shadow-soft">
                @else
                    <div class="flex h-24 w-24 items-center justify-center rounded-3xl bg-primary-600 text-3xl font-black text-white shadow-glow">KM</div>
                @endif
                <div>
                    <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">{{ $ormawa->jenis_ormawa }}</span>
                    <h1 class="mt-4 text-4xl font-black tracking-tight text-navy sm:text-5xl">{{ $ormawa->nama }}</h1>
                    <div class="mt-4 flex flex-wrap gap-3 text-sm font-bold text-slate-600">
                        <span>Periode {{ $ormawa->periode ?: '2025/2026' }}</span>
                        @if ($ormawa->kontak)<span>{{ $ormawa->kontak }}</span>@endif
                        @if ($ormawa->instagram)<span>{{ $ormawa->instagram }}</span>@endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 lg:px-6">
        <div class="mb-6 flex flex-wrap gap-2">
            <a href="#profil" class="rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700">Profil</a>
            <a href="#pengurus" class="rounded-full bg-white px-4 py-2 text-sm font-black text-slate-700 shadow-sm">Pengurus</a>
            <a href="#program-kerja" class="rounded-full bg-white px-4 py-2 text-sm font-black text-slate-700 shadow-sm">Program Kerja</a>
        </div>

        <div id="profil" class="public-card p-6 sm:p-8">
            <h2 class="text-2xl font-black text-navy">Profil ORMAWA</h2>
            <p class="mt-4 leading-8 text-slate-600">{{ $ormawa->deskripsi ?: 'Deskripsi ORMAWA belum tersedia.' }}</p>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl bg-soft p-5"><p class="font-black text-navy">Ketua</p><p class="mt-2 text-slate-600">{{ $ormawa->ketua ?: '-' }}</p></div>
                <div class="rounded-2xl bg-soft p-5"><p class="font-black text-navy">Visi</p><p class="mt-2 text-slate-600">{{ $ormawa->visi ?: '-' }}</p></div>
                <div class="rounded-2xl bg-soft p-5"><p class="font-black text-navy">Misi</p><p class="mt-2 text-slate-600">{{ $ormawa->misi ?: '-' }}</p></div>
            </div>
        </div>

        <div id="pengurus" class="mt-8">
            <h2 class="text-2xl font-black text-navy">Pengurus</h2>
            <div class="mt-5 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                @forelse ($ormawa->pengurus as $pengurus)
                    <div class="public-card p-5">
                        @php $fotoUrl = \App\Http\Controllers\PublicController::publicFileUrl($pengurus->foto); @endphp
                        @if ($fotoUrl)
                            <img src="{{ $fotoUrl }}" alt="{{ $pengurus->nama }}" class="h-20 w-20 rounded-2xl object-cover">
                        @else
                            <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-primary-50 text-xl font-black text-primary-700">{{ \Illuminate\Support\Str::substr($pengurus->nama, 0, 1) }}</div>
                        @endif
                        <h3 class="mt-4 font-black text-navy">{{ $pengurus->nama }}</h3>
                        <p class="text-sm font-bold text-primary-700">{{ $pengurus->jabatan }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $pengurus->divisi ?: $pengurus->prodi }}</p>
                    </div>
                @empty
                    <div class="public-card p-6 md:col-span-2 lg:col-span-4">Data pengurus belum tersedia.</div>
                @endforelse
            </div>
        </div>

        <div id="program-kerja" class="mt-8">
            <h2 class="text-2xl font-black text-navy">Program Kerja Aktif</h2>
            <div class="mt-5 grid gap-4">
                @forelse ($ormawa->programKerjas as $program)
                    <div class="public-card flex flex-col justify-between gap-4 p-5 md:flex-row md:items-center">
                        <div>
                            <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-black text-primary-700">{{ $program->status }}</span>
                            <h3 class="mt-3 text-lg font-black text-navy">{{ $program->nama_program }}</h3>
                            <p class="mt-2 text-sm text-slate-500">{{ $program->tanggal_mulai?->translatedFormat('d F Y') ?: 'Tanggal belum ditentukan' }} · {{ $program->lokasi ?: 'Lokasi menyusul' }}</p>
                        </div>
                        <p class="font-black text-primary-700">Rp {{ number_format((float) $program->estimasi_anggaran, 0, ',', '.') }}</p>
                    </div>
                @empty
                    <div class="public-card p-6">Program kerja aktif belum tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
