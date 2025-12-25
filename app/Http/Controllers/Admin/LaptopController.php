<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\laptop;
use Illuminate\Http\Request;

class LaptopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $search = $request->search;
        $laptops = Laptop::when($search, function ($query, $search) {
            $query->where('kode_laptop', 'like', "%$search%")
                  ->orWhere('merk', 'like', "%$search%")
                  ->orWhere('tipe', 'like', "%$search%")
                  ->orWhere('kondisi', 'like', "%$search%");
        })->get();

        return view('admin.laptop.index', compact('laptops'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.laptop.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'kode_laptop' => 'required|unique:laptops',
            'merk' => 'required',
            'tipe' => 'required',
            'spesifikasi' => 'required',
            'kondisi' => 'required',
        ]);

        Laptop::create([
            'kode_laptop' => $request->kode_laptop,
            'merk' => $request->merk,
            'tipe' => $request->tipe,
            'spesifikasi' => $request->spesifikasi,
            'kondisi' => $request->kondisi
        ]);

        return redirect()->route('admin.laptop.index')->with('success', 'Laptop berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(laptop $laptop)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $laptop = laptop::findOrFail($id);
        return view('admin.laptop.edit', compact('laptop'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $laptop = laptop::findOrFail($id);
        $request->validate([
            'kode_laptop' => 'required|unique:laptops,kode_laptop,' . $laptop->id,
            'merk' => 'required',
            'tipe' => 'required',
            'spesifikasi' => 'required',
            'kondisi' => 'required',
            'status' => 'required',
        ]);

        $laptop -> update($request->all());

        return redirect()->route('admin.laptop.index')->with('success', 'Laptop berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        Laptop::destroy($id);
        return redirect()->route('admin.laptop.index')->with('success', 'Laptop berhasil dihapus');
    }
}
