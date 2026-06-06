@extends('layouts.public')

@section('title', 'Aspirasi Mahasiswa - SIM ORMAWA')

@section('content')
    <section class="hero-pattern bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 lg:px-6 lg:py-16">
            <span class="inline-flex rounded-full bg-primary-50 px-4 py-2 text-sm font-black text-primary-700 ring-1 ring-primary-100">Aspirasi Mahasiswa</span>
            <h1 class="mt-5 max-w-4xl text-4xl font-black tracking-tight text-navy sm:text-5xl">Sampaikan aspirasi secara tertib dan terdokumentasi.</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-600 sm:text-lg">Kritik, saran, pengaduan, rekomendasi, dan isu organisasi dapat dikirim melalui formulir ini.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-[.85fr_1.15fr] lg:px-6">
        <div class="public-card p-6 sm:p-8">
            <h2 class="text-2xl font-black text-navy">Panduan Singkat</h2>
            <div class="mt-6 grid gap-4">
                @foreach (['Gunakan judul yang jelas agar mudah ditindaklanjuti.', 'Lampirkan bukti bila dibutuhkan dalam format PDF, JPG, PNG, DOC, atau DOCX.', 'Aktifkan anonim jika tidak ingin nama, NIM, dan prodi dicatat.', 'Aspirasi masuk akan dipantau oleh pengelola sesuai kewenangan.'] as $item)
                    <div class="rounded-2xl bg-soft p-4 text-sm font-semibold leading-7 text-slate-700">{{ $item }}</div>
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('aspirasi.store') }}" enctype="multipart/form-data" class="public-card p-6 sm:p-8">
            @csrf
            <h2 class="text-2xl font-black text-navy">Form Aspirasi</h2>
            @if (session('success'))
                <div class="mt-5 rounded-2xl bg-green-50 p-4 text-sm font-bold text-green-700">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-700">Periksa kembali isian formulir.</div>
            @endif
            <label class="mt-6 flex items-center gap-3 text-sm font-bold text-slate-700">
                <input id="anonim-toggle" type="checkbox" name="is_anonim" value="1" class="h-5 w-5 rounded border-slate-300">
                Kirim sebagai anonim
            </label>
            <div id="identity-fields" class="mt-5 grid gap-4 md:grid-cols-3">
                <input name="nama" value="{{ old('nama') }}" placeholder="Nama" class="rounded-2xl border border-slate-200 px-4 py-3">
                <input name="nim" value="{{ old('nim') }}" placeholder="NIM" class="rounded-2xl border border-slate-200 px-4 py-3">
                <input name="prodi" value="{{ old('prodi') }}" placeholder="Prodi" class="rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <select name="kategori" required class="rounded-2xl border border-slate-200 px-4 py-3">
                    <option value="">Pilih kategori</option>
                    @foreach (['Kritik', 'Saran', 'Pengaduan', 'Rekomendasi', 'Laporan Fasilitas', 'Isu Akademik', 'Isu Organisasi', 'Isu Kemahasiswaan'] as $item)
                        <option value="{{ $item }}" @selected(old('kategori') === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                <input name="judul" value="{{ old('judul') }}" required placeholder="Judul aspirasi" class="rounded-2xl border border-slate-200 px-4 py-3">
            </div>
            <textarea name="isi" rows="6" required placeholder="Isi aspirasi" class="mt-4 w-full rounded-2xl border border-slate-200 px-4 py-3">{{ old('isi') }}</textarea>
            <input type="file" name="lampiran" class="mt-4 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3">
            <button class="mt-5 w-full rounded-2xl bg-[#0069d9] px-6 py-4 font-black text-white shadow-glow">Kirim Aspirasi</button>
        </form>
    </section>
@endsection

@push('scripts')
    <script>
        const anonimToggle = document.getElementById('anonim-toggle');
        const identityFields = document.getElementById('identity-fields');
        anonimToggle?.addEventListener('change', () => {
            identityFields?.classList.toggle('hidden', anonimToggle.checked);
        });
    </script>
@endpush
