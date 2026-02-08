<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
// use Illuminate\Container\Attributes\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

use Symfony\Component\HttpKernel\HttpCache\Store;

class MobilController extends Controller
{
    public function index() : View
    {
        $mobil = Mobil::latest()->paginate(5);
        return view('mobil.index', compact('mobil'));
    }

    public function create() : View
    {
        return view('mobil.create');
    }

    public function edit(Mobil $mobil) : View
    {
        return view('mobil.edit', compact('mobil'));
    }

    public function store(Request $request) : RedirectResponse
    {
        $request->validate([
            'gambar'      => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'nama'        => 'required|min:5',
            'deskripsi'   => 'required|min:10',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric'
        ]);

        $gambar = $request->file('gambar');
        $gambar->storeAs('mobil', $gambar->hashName());
        
        // dd($request->all());
        Mobil::create([
            'gambar'      => $gambar->hashName(),
            'nama'        => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stock'        => $request->stok
        ]);

        //redirect to index
        return redirect()->route('mobil.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function show(Mobil $mobil) : View
    {
        return view('mobil.show', compact('mobil'));
    }

    public function destroy(Mobil $mobil) : RedirectResponse
    {
        //hapus old image
        // unlink('storage/mobil/'.$mobil->gambar);
        Storage::delete('/mobil'.$mobil->gambar);
        $mobil->delete();
        return redirect()->route('mobil.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }

    public function update(Request $request, Mobil $mobil) : RedirectResponse
    {
        $request->validate([
            'gambar'      => 'image|mimes:jpeg,jpg,png|max:2048',
            'nama'        => 'required|min:5',
            'deskripsi'   => 'required|min:10',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric'
        ]);

        //get data mobil by ID
        $mobil = Mobil::findOrFail($mobil->id);

        if ($request->file('gambar') == "") {
            
            $mobil->update([
                'nama'        => $request->nama,
                'deskripsi'   => $request->deskripsi,
                'harga'       => $request->harga,
                'stock'        => $request->stok
            ]);

        } else {

            //hapus old image
            Storage::delete('/mobil'.$mobil->gambar);

            //upload new image
            $gambar = $request->file('gambar');
            $gambar->storeAs('mobil', $gambar->hashName());

            $mobil->update([
                'gambar'      => $gambar->hashName(),
                'nama'        => $request->nama,
                'deskripsi'   => $request->deskripsi,
                'harga'       => $request->harga,
                'stock'        => $request->stok
            ]);
        }

        //redirect to index
        return redirect()->route('mobil.index')->with(['success' => 'Data Berhasil Diupdate!']);
    }
}
