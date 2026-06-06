@extends('layouts.public')

@section('title', 'Data ORMAWA - SIM ORMAWA')

@section('content')
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Data ORMAWA</span>
            <h1 class="mt-5 max-w-4xl text-4xl font-black tracking-tight text-navy sm:text-5xl">Direktori organisasi mahasiswa aktif.</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-600 sm:text-lg">Temukan profil BEM, MPM, HIMA/HMPS, UKM, komunitas, dan lembaga semi otonom di Universitas Adzkia.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 lg:px-6">
        <form method="GET" class="public-card grid gap-3 p-4 md:grid-cols-[1fr_240px_auto]">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama ORMAWA atau prodi" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-primary-600">
            <select name="jenis" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-primary-600">
                <option value="">Semua Jenis</option>
                @foreach (['BEM', 'MPM', 'HIMA/HMPS', 'UKM', 'Komunitas', 'Lembaga Semi Otonom'] as $item)
                    <option value="{{ $item }}" @selected($jenis === $item)>{{ $item }}</option>
                @endforeach
            </select>
            <button class="rounded-2xl bg-[#0069d9] px-6 py-3 font-black text-white">Filter</button>
        </form>

        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($ormawas as $ormawa)
                <article class="public-card flex flex-col p-6 transition hover:-translate-y-1 hover:shadow-glow">
                    <div class="flex items-start gap-4">
                        @php $logoUrl = \App\Http\Controllers\PublicController::publicFileUrl($ormawa->logo); @endphp
                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="Logo {{ $ormawa->nama }}" class="h-14 w-14 rounded-2xl object-cover">
                        @else
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-600 text-lg font-black text-white">{{ \Illuminate\Support\Str::of($ormawa->nama)->explode(' ')->map(fn ($word) => \Illuminate\Support\Str::substr($word, 0, 1))->take(2)->join('') }}</div>
                        @endif
                        <div>
                            <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-black text-primary-700">{{ $ormawa->jenis_ormawa }}</span>
                            <h2 class="mt-3 text-xl font-black text-navy">{{ $ormawa->nama }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $ormawa->program_studi ?: $ormawa->fakultas ?: 'Universitas Adzkia' }}</p>
                        </div>
                    </div>
                    <p class="mt-5 line-clamp-3 flex-1 leading-7 text-slate-600">{{ $ormawa->deskripsi ?: 'Profil ORMAWA aktif KM Universitas Adzkia.' }}</p>
                    <div class="mt-6 flex gap-3">
                        <a href="{{ route('ormawa.detail', $ormawa->slug) }}" class="rounded-2xl bg-[#0069d9] px-4 py-3 text-sm font-black text-white">Detail</a>
                        <a href="{{ route('ormawa.detail', $ormawa->slug) }}#program-kerja" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-black text-navy">Program Kerja</a>
                    </div>
                </article>
            @empty
                <div class="public-card p-6 md:col-span-2 lg:col-span-3">Data ORMAWA tidak ditemukan.</div>
            @endforelse
        </div>
    </section>
@endsection
