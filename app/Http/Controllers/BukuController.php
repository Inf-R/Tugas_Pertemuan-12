<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;

class BukuController extends Controller
{
    public function index()
    {
        $bukus        = Buku::with('kategori')->latest()->get();
        $totalBuku    = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $bukuHabis    = Buku::where('stok', 0)->count();

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis'
        ));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('buku.create', compact('kategoris'));
    }

    /**
     * Tugas 1: Simpan buku baru dengan validasi advanced.
     */
    public function store(StoreBukuRequest $request)
    {
        Buku::create($request->validated());

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        return view('buku.show', compact('buku'));
    }

    public function edit(string $id)
    {
        $buku      = Buku::findOrFail($id);
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('buku.edit', compact('buku', 'kategoris'));
    }

    /**
     * Tugas 1: Update buku dengan validasi advanced.
     */
    public function update(UpdateBukuRequest $request, string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->update($request->validated());

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil dihapus!');
    }

    public function filterKategori($kategori)
    {
        $bukus = Buku::with('kategori')
            ->whereHas('kategori', function ($q) use ($kategori) {
                $q->where('nama_kategori', $kategori);
            })->latest()->get();

        $totalBuku    = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis    = $bukus->where('stok', 0)->count();

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'kategori'
        ));
    }

    public function search(Request $request)
    {
        $query = Buku::with('kategori');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('judul',     'like', "%{$keyword}%")
                  ->orWhere('pengarang', 'like', "%{$keyword}%")
                  ->orWhere('penerbit',  'like', "%{$keyword}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_terbit', $request->tahun);
        }

        if ($request->filled('ketersediaan')) {
            if ($request->ketersediaan === 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($request->ketersediaan === 'habis') {
                $query->where('stok', 0);
            }
        }

        $bukus        = $query->latest()->get();
        $totalBuku    = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis    = $bukus->where('stok', 0)->count();

        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $tahunList = Buku::selectRaw('DISTINCT tahun_terbit')
                          ->orderByDesc('tahun_terbit')
                          ->pluck('tahun_terbit');

        return view('buku.search', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'kategoris',
            'tahunList'
        ));
    }

    /**
     * Tugas 2: Bulk Delete Operations.
     * Menghapus beberapa buku sekaligus berdasarkan array ID yang dipilih.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'buku_ids'   => ['required', 'array', 'min:1'],
            'buku_ids.*' => ['integer', 'exists:buku,id'],
        ], [
            'buku_ids.required' => 'Pilih minimal satu buku yang ingin dihapus.',
            'buku_ids.min'      => 'Pilih minimal satu buku yang ingin dihapus.',
        ]);

        $ids = $request->buku_ids;
        Buku::whereIn('id', $ids)->delete();

        return redirect()->route('buku.index')
                         ->with('success', count($ids) . ' buku berhasil dihapus!');
    }

    /**
     * Tugas 3: Export data buku ke file CSV.
     */
    public function export()
    {
        $bukus = Buku::with('kategori')->get();

        $filename = 'buku_' . date('Y-m-d_His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($bukus) {
            $file = fopen('php://output', 'w');

            // Header CSV
            fputcsv($file, [
                'Kode Buku', 'Judul', 'Kategori', 'Pengarang',
                'Penerbit', 'Tahun', 'Bahasa', 'ISBN', 'Harga', 'Stok',
            ]);

            // Data
            foreach ($bukus as $buku) {
                fputcsv($file, [
                    $buku->kode_buku,
                    $buku->judul,
                    optional($buku->kategori)->nama_kategori,
                    $buku->pengarang,
                    $buku->penerbit,
                    $buku->tahun_terbit,
                    $buku->bahasa,
                    $buku->isbn,
                    $buku->harga,
                    $buku->stok,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
