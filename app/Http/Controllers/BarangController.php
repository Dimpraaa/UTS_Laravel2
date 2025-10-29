<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    // index (list + search + filter)
    public function index(Request $r)
    {
        if (!Auth::check()) return redirect('/login');

        // Ambil daftar kategori unik dari database untuk dropdown filter
        // Ini hanya mengambil kategori yang tidak null atau string kosong
        $kategoriList = Barang::select('kategori')
                              ->whereNotNull('kategori')
                              ->where('kategori', '!=', '')
                              ->distinct()
                              ->pluck('kategori');

        $query = Barang::query();

        // Filter untuk search 'q' (kode atau nama)
        if ($r->filled('q')) {
            $q = $r->q;
            // Gunakan closure agar tidak bentrok dengan filter kategori
            $query->where(function($subQuery) use ($q) {
                $subQuery->where('nama','like',"%{$q}%")
                         ->orWhere('kode','like',"%{$q}%");
            });
        }

        // TAMBAHAN: Filter baru untuk 'kategori'
        if ($r->filled('kategori')) {
            $query->where('kategori', $r->kategori);
        }

        $barangs = $query->orderBy('id','desc')->paginate(10);

        // Kirim data barangs dan kategoriList ke view
        return view('barang.index', compact('barangs', 'kategoriList'));
    }

    // show create form
    public function create()
    {
    if (!Auth::check()) return redirect('/login');
    return view('barang.form')->with(['barang' => new Barang()]);
    }

    // store
    public function store(Request $r)
    {
        if (!Auth::check()) return redirect('/login');

        $r->validate([
            'kode'=>'required|unique:barangs,kode',
            'nama'=>'required',
            'stok'=>'required|integer|min:1',
            'harga'=>'required|numeric|min:1000',
        ]);

        Barang::create([
            'kode'=>$r->kode,
            'nama'=>$r->nama,
            'kategori'=>$r->kategori,
            'stok'=>$r->stok,
            'harga'=>$r->harga,
            'user_id'=>Auth::id(),
        ]);

        return redirect()->route('barang.index')->with('success','Barang ditambahkan');
    }

    // edit form
    public function edit($id)
    {
        if (!Auth::check()) return redirect('/login');
        $barang = Barang::findOrFail($id);
        return view('barang.form', compact('barang'));
    }

    // update
    public function update(Request $r, $id)
    {
        if (!Auth::check()) return redirect('/login');

        $barang = Barang::findOrFail($id);

        $r->validate([
            'kode'=>"required|unique:barangs,kode,{$id}",
            'nama'=>'required',
            'stok'=>'required|integer|min:1',
            'harga'=>'required|numeric|min:1000',
        ]);

        $barang->update($r->only('kode','nama','kategori','stok','harga'));

        return redirect()->route('barang.index')->with('success','Barang diperbarui');
    }

    public function destroy($id)
    {
        if (!Auth::check()) return redirect('/login');
        $barang = Barang::findOrFail($id);


        $barang->delete();
        return redirect()->route('barang.index')->with('success','Barang dihapus');
    }

    
}
