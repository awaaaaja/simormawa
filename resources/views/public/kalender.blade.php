@extends('layouts.public')

@section('title', 'Kalender Kegiatan - SIM ORMAWA')

@section('content')
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Kalender Kegiatan</span>
            <h1 class="mt-5 max-w-4xl text-4xl font-black tracking-tight text-navy sm:text-5xl">Agenda mahasiswa bulan ini dan bulan depan.</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-600 sm:text-lg">Lihat jadwal kegiatan ORMAWA berdasarkan tanggal, pelaksana, lokasi, dan status kegiatan.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-[1fr_380px] lg:px-6">
        <div class="public-card p-5">
            <form method="GET" class="mb-5 grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
                <select name="bulan" class="rounded-2xl border border-slate-200 px-4 py-3">
                    @foreach (range(1, 12) as $month)
                        <option value="{{ $month }}" @selected((int) $currentMonth->month === $month)>{{ \Carbon\Carbon::create(null, $month, 1)->translatedFormat('F') }}</option>
                    @endforeach
                </select>
                <input type="number" name="tahun" value="{{ $currentMonth->year }}" class="rounded-2xl border border-slate-200 px-4 py-3">
                <button class="rounded-2xl bg-[#0069d9] px-5 py-3 font-black text-white">Lihat</button>
            </form>
            <h2 class="text-2xl font-black text-navy">{{ $currentMonth->translatedFormat('F Y') }}</h2>
            <div class="mt-5 grid grid-cols-7 gap-2 text-center text-xs font-black text-slate-500">
                @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $day)
                    <div>{{ $day }}</div>
                @endforeach
            </div>
            <div class="mt-2 grid grid-cols-7 gap-2">
                @foreach ($calendarDays as $day)
                    @php
                        $dateKey = $day->toDateString();
                        $hasAgenda = $agendaByDate->has($dateKey);
                    @endphp
                    <div @class([
                        'min-h-20 rounded-2xl border p-2 text-sm',
                        'bg-white border-slate-100' => $day->isSameMonth($currentMonth) && ! $hasAgenda,
                        'bg-primary-600 text-white border-primary-600 shadow-glow' => $hasAgenda,
                        'bg-slate-50 text-slate-300 border-slate-100' => ! $day->isSameMonth($currentMonth),
                    ])>
                        <span class="font-black">{{ $day->day }}</span>
                        @if ($hasAgenda)
                            <p class="mt-2 line-clamp-2 text-xs font-bold">{{ $agendaByDate[$dateKey]->first()->nama_kegiatan }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <aside class="space-y-4">
            <h2 class="text-2xl font-black text-navy">Agenda Terdekat</h2>
            @forelse ($agendas as $agenda)
                <div class="public-card flex gap-4 p-5">
                    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-primary-600 text-white">
                        <span class="text-xs font-black">{{ $agenda->tanggal_mulai?->translatedFormat('M') }}</span>
                        <span class="text-2xl font-black">{{ $agenda->tanggal_mulai?->format('d') }}</span>
                    </div>
                    <div>
                        <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-black text-primary-700">{{ $agenda->status }}</span>
                        <h3 class="mt-2 font-black text-navy">{{ $agenda->nama_kegiatan }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $agenda->ormawa?->nama ?: 'KM Universitas Adzkia' }} &middot; {{ $agenda->lokasi ?: 'Lokasi menyusul' }}</p>
                    </div>
                </div>
            @empty
                <div class="public-card p-6">Belum ada agenda pada rentang bulan ini.</div>
            @endforelse
        </aside>
    </section>
@endsection
