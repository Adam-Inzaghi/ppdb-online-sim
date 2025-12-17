<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    // 1. READ: Tampilkan semua template
    public function index()
    {
        $templates = Template::all(); // Ambil semua data dari database
        return view('templates.index', compact('templates'));
    }

    // 2. CREATE: Tampilkan form tambah data
    public function create()
    {
        return view('templates.create');
    }

    // 3. STORE: Simpan data ke database
    public function store(Request $request)
    {
        // Validasi input dulu
        $request->validate([
            'name' => 'required',
            'width_cm' => 'required|numeric',
            'height_cm' => 'required|numeric',
        ]);

        // Simpan data
        Template::create($request->all());

        // Kembali ke halaman index dengan pesan sukses
        return redirect()->route('templates.index')
                        ->with('success', 'Template berhasil ditambahkan!');
    }

    // 4. EDIT: Tampilkan form edit dengan data lama
    public function edit($id)
    {
        $template = Template::findOrFail($id); // Cari data berdasarkan ID
        return view('templates.edit', compact('template'));
    }

    // 5. UPDATE: Simpan perubahan ke database
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'width_cm' => 'required|numeric',
            'height_cm' => 'required|numeric',
        ]);

        $template = Template::findOrFail($id);
        $template->update($request->all());

        return redirect()->route('templates.index')
                        ->with('success', 'Template berhasil diperbarui!');
    }

    // 6. DESTROY: Hapus data
    public function destroy($id)
    {
        $template = Template::findOrFail($id);
        $template->delete();

        return redirect()->route('templates.index')
                        ->with('success', 'Template berhasil dihapus!');
    }
}