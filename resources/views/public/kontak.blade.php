@extends('layouts.public')

@section('title', 'Kontak - SIM ORMAWA')

@section('content')
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Kontak</span>
            <h1 class="mt-5 max-w-4xl text-4xl font-black tracking-tight text-navy sm:text-5xl">Hubungi pengelola SIM ORMAWA.</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-600 sm:text-lg">Gunakan halaman ini untuk menyampaikan pertanyaan umum terkait portal public dan dashboard organisasi mahasiswa.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-[.9fr_1.1fr] lg:px-6">
        <div class="public-card p-6 sm:p-8">
            <h2 class="text-2xl font-black text-navy">Informasi Kontak</h2>
            <div class="mt-6 grid gap-4">
                @foreach ([['Email', 'simormawa@adzkia.ac.id'], ['Alamat', 'Universitas Adzkia, Padang, Sumatera Barat'], ['Jam Layanan', 'Senin-Jumat, 08.00-16.00 WIB'], ['Instagram', '@simormawa_adzkia']] as [$label, $value])
                    <div class="rounded-2xl bg-soft p-5">
                        <p class="text-sm font-black text-primary-700">{{ $label }}</p>
                        <p class="mt-1 font-bold text-navy">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('kontak.store') }}" class="public-card p-6 sm:p-8">
            @csrf
            <h2 class="text-2xl font-black text-navy">Kirim Pesan</h2>
            @if (session('success'))
                <div class="mt-5 rounded-2xl bg-green-50 p-4 text-sm font-bold text-green-700">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-700">Periksa kembali isian formulir.</div>
            @endif
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <input name="nama" value="{{ old('nama') }}" required placeholder="Nama" class="rounded-2xl border border-slate-200 px-4 py-3">
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email" class="rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <input name="subjek" value="{{ old('subjek') }}" required placeholder="Subjek" class="mt-4 w-full rounded-2xl border border-slate-200 px-4 py-3">
            <textarea name="pesan" rows="6" required placeholder="Pesan" class="mt-4 w-full rounded-2xl border border-slate-200 px-4 py-3">{{ old('pesan') }}</textarea>
            <button class="mt-5 w-full rounded-2xl bg-[#0069d9] px-6 py-4 font-black text-white shadow-glow">Kirim Pesan</button>
        </form>
    </section>
@endsection
