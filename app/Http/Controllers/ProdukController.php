<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProdukController extends Controller
{
    public function home(Request $r)
    {
        $produk = Produk::when($r->cari, fn ($q, $c) => $q->where('nama_produk', 'like', "%$c%"))
            ->when($r->kategori, fn ($q, $k) => $q->where('kategori', $k))->get();
        $kategori = Produk::distinct()->pluck('kategori');
        return view('home', compact('produk', 'kategori'));
    }
    public function detail(Produk $produk) { return view('produk.show', compact('produk')); }
    public function index() { return view('produk.index', ['produk' => Produk::all()]); }
    public function create() { return view('produk.form', ['produk' => new Produk]); }
    public function show(Produk $produk) { return view('produk.show', compact('produk')); }
    public function edit(Produk $produk) { return view('produk.form', compact('produk')); }

    public function store(Request $r)
    {
        Produk::create($this->data($r));
        return redirect()->route('produk.index')->with('ok', 'Produk ditambahkan.');
    }

    public function update(Request $r, Produk $produk)
    {
        $lama = $produk->gambar;
        $produk->update($this->data($r, $produk));
        if ($lama !== $produk->gambar) File::delete(public_path("assets/images/$lama"));
        return redirect()->route('produk.index')->with('ok', 'Produk diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        File::delete(public_path("assets/images/{$produk->gambar}"));
        $produk->delete();
        return redirect()->route('produk.index')->with('ok', 'Produk dihapus.');
    }

    public function pdf()
    {
        return Pdf::loadView('produk.pdf', ['produk' => Produk::all()])->download('laporan-produk.pdf');
    }

    private function data(Request $r, ?Produk $p = null): array
    {
        $data = $r->validate([
            'gambar' => ($p ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|integer|min:100',
            'stok' => 'required|integer|min:0',
        ], [
            'required' => ':attribute wajib diisi.', 'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.', 'max' => ':attribute terlalu besar/panjang.',
            'image' => 'File harus berupa gambar.', 'mimes' => 'Gambar harus jpg, png, atau webp.',
        ]);
        if ($r->hasFile('gambar')) {
            $nama = uniqid('img') . '.' . $r->file('gambar')->extension();
            $r->file('gambar')->move(public_path('assets/images'), $nama);
            $data['gambar'] = $nama;
        }
        return $data;
    }
}
