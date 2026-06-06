@extends('layouts.public')

@section('title', 'Arsip Dokumen - SIM ORMAWA')

@section('content')
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Arsip Dokumen</span>
            <h1 class="mt-5 max-w-4xl text-4xl font-black tracking-tight text-navy sm:text-5xl">Dokumen ORMAWA dalam satu arsip.</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-600 sm:text-lg">Temukan template proposal, RAB, LPJ, pedoman administrasi, dan laporan yang dapat digunakan sesuai kebutuhan.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 lg:px-6">
        <form method="GET" class="public-card grid gap-3 p-4 md:grid-cols-[1fr_240px_auto]">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari dokumen" class="rounded-2xl border border-slate-200 px-4 py-3">
            <select name="kategori" class="rounded-2xl border border-slate-200 px-4 py-3">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $item)
                    <option value="{{ $item }}" @selected($kategori === $item)>{{ $item }}</option>
                @endforeach
            </select>
            <button class="rounded-2xl bg-[#0069d9] px-6 py-3 font-black text-white">Filter</button>
        </form>

        <div class="mt-8 grid gap-4">
            @forelse ($dokumens as $dokumen)
                @php
                    $fileUrl = \App\Http\Controllers\PublicController::publicFileUrl($dokumen->file);
                    $ext = strtoupper(pathinfo($dokumen->file ?? 'PDF', PATHINFO_EXTENSION) ?: 'PDF');
                @endphp
                <div class="public-card flex flex-col gap-4 p-5 md:flex-row md:items-center md:justify-between">
                    <div class="flex gap-4">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-primary-50 text-sm font-black text-primary-700">{{ $ext }}</div>
                        <div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-600">{{ $dokumen->kategori ?: 'Dokumen' }}</span>
                            <h2 class="mt-2 text-lg font-black text-navy">{{ $dokumen->judul }}</h2>
                            <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $dokumen->deskripsi ?: 'Dokumen SIM ORMAWA yang dapat diakses sesuai kebutuhan.' }}</p>
                        </div>
                    </div>
                    <a href="{{ $fileUrl ?: '#' }}" @if($fileUrl) download @endif class="rounded-2xl bg-[#0069d9] px-5 py-3 text-center text-sm font-black text-white">Download</a>
                </div>
            @empty
                <div class="public-card p-6">Dokumen tidak ditemukan.</div>
            @endforelse
        </div>
    </section>
@endsection
