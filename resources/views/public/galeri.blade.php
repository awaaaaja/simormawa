@extends('layouts.public')

@section('title', 'Galeri Kegiatan - SIM ORMAWA')

@section('content')
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Galeri Kegiatan</span>
            <h1 class="mt-5 max-w-4xl text-4xl font-black tracking-tight text-navy sm:text-5xl">Dokumentasi kegiatan mahasiswa.</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-600 sm:text-lg">Kumpulan dokumentasi kegiatan ORMAWA dari program kerja, LPJ, dan agenda mahasiswa.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 lg:px-6">
        <form method="GET" class="public-card mb-8 grid gap-3 p-4 md:grid-cols-[1fr_auto]">
            <select name="ormawa_id" class="rounded-2xl border border-slate-200 px-4 py-3">
                <option value="">Semua ORMAWA</option>
                @foreach ($ormawas as $ormawa)
                    <option value="{{ $ormawa->id }}" @selected((string) $ormawaId === (string) $ormawa->id)>{{ $ormawa->nama }}</option>
                @endforeach
            </select>
            <button class="rounded-2xl bg-[#0069d9] px-6 py-3 font-black text-white">Filter</button>
        </form>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($dokumentasis as $dokumentasi)
                @php $fileUrl = \App\Http\Controllers\PublicController::publicFileUrl($dokumentasi->file); @endphp
                <article class="public-card overflow-hidden">
                    @if ($fileUrl && in_array(strtolower(pathinfo($dokumentasi->file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp']))
                        <a href="{{ $fileUrl }}" target="_blank"><img src="{{ $fileUrl }}" alt="{{ $dokumentasi->caption ?: 'Dokumentasi kegiatan' }}" class="h-56 w-full object-cover"></a>
                    @else
                        <div class="flex h-56 items-center justify-center bg-gradient-to-br from-primary-100 via-white to-primary-600 text-4xl font-black text-primary-700">KM</div>
                    @endif
                    <div class="p-6">
                        <h2 class="line-clamp-2 text-xl font-black text-navy">{{ $dokumentasi->caption ?: $dokumentasi->programKerja?->nama_program ?: 'Album Kegiatan ORMAWA' }}</h2>
                        <p class="mt-2 text-sm font-bold text-slate-500">{{ $dokumentasi->ormawa?->nama ?: 'KM Universitas Adzkia' }}</p>
                    </div>
                </article>
            @empty
                <div class="public-card p-6 md:col-span-2 lg:col-span-3">Galeri belum memiliki dokumentasi. Data akan muncul setelah LPJ memiliki dokumentasi.</div>
            @endforelse
        </div>
        <div class="mt-8">{{ $dokumentasis->links() }}</div>
    </section>
@endsection
