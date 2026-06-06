@extends('layouts.public')

@section('title', $berita->judul . ' - SIM ORMAWA')

@section('content')
    @php $imageUrl = \App\Http\Controllers\PublicController::publicFileUrl($berita->gambar); @endphp
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">{{ $berita->kategori }}</span>
            <h1 class="mt-5 max-w-4xl text-4xl font-black tracking-tight text-navy sm:text-5xl">{{ $berita->judul }}</h1>
            <p class="mt-5 text-sm font-bold text-slate-500">{{ $berita->published_at?->translatedFormat('d F Y') }} &middot; {{ $berita->penulis?->name ?: 'SIM ORMAWA' }}</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-[1fr_340px] lg:px-6">
        <article class="public-card overflow-hidden">
            @if ($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $berita->judul }}" class="h-80 w-full object-cover">
            @else
                <div class="h-80 bg-gradient-to-br from-primary-100 via-white to-primary-600"></div>
            @endif
            <div class="prose prose-slate max-w-none p-6 prose-headings:text-navy prose-a:text-primary-700 sm:p-8">
                {!! $berita->isi !!}
            </div>
        </article>
        <aside>
            <div class="public-card p-6">
                <h2 class="text-xl font-black text-navy">Berita Lainnya</h2>
                <div class="mt-5 grid gap-4">
                    @forelse ($beritaLainnya as $item)
                        <a href="{{ route('berita.detail', $item->slug) }}" class="rounded-2xl bg-soft p-4 transition hover:bg-primary-50">
                            <span class="text-xs font-black text-primary-700">{{ $item->kategori }}</span>
                            <h3 class="mt-2 line-clamp-2 font-black text-navy">{{ $item->judul }}</h3>
                        </a>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada berita lainnya.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </section>
@endsection
