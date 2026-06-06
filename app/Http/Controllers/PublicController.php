<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAspirasiRequest;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Aspirasi;
use App\Models\Berita;
use App\Models\ContactMessage;
use App\Models\Dokumen;
use App\Models\Dokumentasi;
use App\Models\KalenderKegiatan;
use App\Models\Ormawa;
use App\Models\ProgramKerja;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function beranda(): View
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $stats = [
            'ormawa' => Ormawa::where('status', true)->count(),
            'hima' => Ormawa::where('status', true)->where('jenis_ormawa', 'HIMA/HMPS')->count(),
            'program' => ProgramKerja::count(),
            'dokumen' => Dokumen::where('akses', 'Public')->count(),
            'agenda' => KalenderKegiatan::whereBetween('tanggal_mulai', [$monthStart, $monthEnd])->count(),
        ];

        return view('public.beranda', [
            'stats' => $stats,
            'beritas' => Berita::where('status', 'Publikasi')->latest('published_at')->take(3)->get(),
            'agendas' => KalenderKegiatan::with('ormawa')
                ->whereDate('tanggal_mulai', '>=', now()->toDateString())
                ->orderBy('tanggal_mulai')
                ->take(3)
                ->get(),
        ]);
    }

    public function profil(): View
    {
        return view('public.profil', [
            'stats' => [
                'ormawa' => Ormawa::where('status', true)->count(),
                'hima' => Ormawa::where('status', true)->where('jenis_ormawa', 'HIMA/HMPS')->count(),
                'ukm' => Ormawa::where('status', true)->where('jenis_ormawa', 'UKM')->count(),
                'program' => ProgramKerja::count(),
            ],
        ]);
    }

    public function ormawa(Request $request): View
    {
        $jenis = $request->query('jenis');
        $search = $request->query('q');

        $ormawas = Ormawa::query()
            ->where('is_active', true)
            ->when($jenis, fn ($query) => $query->where(function ($query) use ($jenis): void {
                $query->where('type', $jenis)->orWhere('jenis_ormawa', $jenis);
            }))
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%")
                        ->orWhere('jenis_ormawa', 'like', "%{$search}%")
                        ->orWhere('program_studi', 'like', "%{$search}%");
                });
            })
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('public.ormawa', compact('ormawas', 'jenis', 'search'));
    }

    public function detailOrmawa(string $slug): View
    {
        $ormawa = Ormawa::with([
            'pengurus' => fn ($query) => $query->where('status', true)
                ->orderByRaw("CASE jabatan WHEN 'Ketua' THEN 1 WHEN 'Wakil Ketua' THEN 2 WHEN 'Sekretaris' THEN 3 WHEN 'Bendahara' THEN 4 ELSE 5 END")
                ->orderBy('nama'),
            'programKerjas' => fn ($query) => $query->whereIn('status', ['Disetujui', 'Berjalan', 'Selesai'])->latest('tanggal_mulai'),
            'members' => fn ($query) => $query->where('is_active', true)->whereNull('division_id')->orderBy('sort_order')->orderBy('name'),
            'divisions' => fn ($query) => $query->where('is_active', true)
                ->with([
                    'members' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('name'),
                    'programs' => fn ($query) => $query->where('is_featured', true)->orderBy('name'),
                ])
                ->orderBy('sort_order')
                ->orderBy('name'),
            'programs' => fn ($query) => $query->where('is_featured', true)
                ->orderByRaw("CASE status WHEN 'ongoing' THEN 1 WHEN 'planned' THEN 2 WHEN 'completed' THEN 3 WHEN 'cancelled' THEN 4 ELSE 5 END")
                ->orderBy('name'),
        ])->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('public.ormawa-detail', compact('ormawa'));
    }

    public function berita(Request $request): View
    {
        $kategori = $request->query('kategori');
        $kategoris = Berita::where('status', 'Publikasi')->select('kategori')->distinct()->pluck('kategori')->filter()->values();

        $beritas = Berita::where('status', 'Publikasi')
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.berita', compact('beritas', 'kategoris', 'kategori'));
    }

    public function detailBerita(string $slug): View
    {
        $berita = Berita::where('status', 'Publikasi')->where('slug', $slug)->firstOrFail();
        $beritaLainnya = Berita::where('status', 'Publikasi')
            ->whereKeyNot($berita->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('public.berita-detail', compact('berita', 'beritaLainnya'));
    }

    public function kalender(Request $request): View
    {
        $currentMonth = Carbon::create(
            (int) $request->query('tahun', now()->year),
            (int) $request->query('bulan', now()->month),
            1
        );

        $start = $currentMonth->copy()->startOfMonth();
        $end = $currentMonth->copy()->endOfMonth();

        $agendas = KalenderKegiatan::with('ormawa')
            ->whereBetween('tanggal_mulai', [$start, $end->copy()->addMonth()->endOfMonth()])
            ->orderBy('tanggal_mulai')
            ->get();

        $agendaByDate = $agendas->groupBy(fn (KalenderKegiatan $agenda) => $agenda->tanggal_mulai?->toDateString());
        $calendarDays = collect(CarbonPeriod::create($start->copy()->startOfWeek(), $end->copy()->endOfWeek()));

        return view('public.kalender', compact('currentMonth', 'agendas', 'agendaByDate', 'calendarDays'));
    }

    public function aspirasi(): View
    {
        return view('public.aspirasi');
    }

    public function storeAspirasi(StoreAspirasiRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $validated['is_anonim'] = $request->boolean('is_anonim');
        $validated['status'] = 'Masuk';

        if ($validated['is_anonim']) {
            $validated['nama'] = null;
            $validated['nim'] = null;
            $validated['prodi'] = null;
        }

        if ($request->hasFile('lampiran')) {
            $validated['lampiran'] = $request->file('lampiran')->store('aspirasi', 'public');
        }

        Aspirasi::create($validated);

        return back()->with('success', 'Aspirasi berhasil dikirim. Terima kasih sudah ikut menjaga ruang organisasi mahasiswa.');
    }

    public function arsip(Request $request): View
    {
        $search = $request->query('q');
        $kategori = $request->query('kategori');
        $kategoris = Dokumen::where('akses', 'Public')->select('kategori')->distinct()->pluck('kategori')->filter()->values();

        $dokumens = Dokumen::with('ormawa')
            ->where('akses', 'Public')
            ->when($search, fn ($query) => $query->where('judul', 'like', "%{$search}%"))
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->latest()
            ->get();

        return view('public.arsip', compact('dokumens', 'kategoris', 'search', 'kategori'));
    }

    public function galeri(Request $request): View
    {
        $ormawaId = $request->query('ormawa_id');
        $ormawas = Ormawa::where('status', true)->orderBy('nama')->get(['id', 'nama']);
        $dokumentasis = Dokumentasi::with(['ormawa', 'programKerja'])
            ->when($ormawaId, fn ($query) => $query->where('ormawa_id', $ormawaId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.galeri', compact('dokumentasis', 'ormawas', 'ormawaId'));
    }

    public function kontak(): View
    {
        return view('public.kontak');
    }

    public function storeKontak(StoreContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        ContactMessage::create([
            'name' => $validated['nama'],
            'email' => $validated['email'],
            'subject' => $validated['subjek'],
            'message' => $validated['pesan'],
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 1000),
            'status' => 'unread',
        ]);

        return back()->with('success', 'Pesan berhasil dikirim. Terima kasih sudah menghubungi pengelola SIM ORMAWA.');
    }

    public static function publicFileUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk('public')->exists($path) ? asset('storage/'.$path) : null;
    }
}
