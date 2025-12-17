<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    // --- HALAMAN DEPAN (SISWA) ---

    // 1. Tampilkan Form Pendaftaran
    public function register()
    {
        return view('ppdb.register');
    }

    // 2. Simpan Data Pendaftaran
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_lengkap' => 'required',
            'nisn' => 'required|numeric|unique:students,nisn',
            'asal_sekolah' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required',
            'nilai_rata_rata' => 'required|numeric|min:0|max:100',
        ]);

        // Generate Nomor Pendaftaran Otomatis (Contoh: REG-2024001)
        $count = Student::count() + 1;
        $no_daftar = 'REG-' . date('Y') . sprintf('%03d', $count);

        // Simpan ke database (Simpan ke variabel $student dulu)
        $student = Student::create([
            'no_daftar' => $no_daftar,
            'nama_lengkap' => $request->nama_lengkap,
            'nisn' => $request->nisn,
            'asal_sekolah' => $request->asal_sekolah,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'nilai_rata_rata' => $request->nilai_rata_rata,
            'status' => 'pending'
        ]);

        // Redirect langsung ke halaman cetak
        return redirect()->route('ppdb.cetak', $student->id);
    }

    // --- HALAMAN ADMIN (VERIFIKASI) ---

    // 3. Tampilkan Daftar Pendaftar (Dengan Search & Pagination)
    public function dataPendaftar(Request $request)
    {
        // Mulai query, urutkan dari yang terbaru
        $query = Student::orderBy('created_at', 'desc');

        // Jika ada input pencarian (keyword)
        if ($request->has('search')) {
            $keyword = $request->search;
            
            // Cari berdasarkan Nama ATAU Asal Sekolah ATAU No Daftar
            $query->where(function($q) use ($keyword) {
                $q->where('nama_lengkap', 'LIKE', "%{$keyword}%")
                  ->orWhere('asal_sekolah', 'LIKE', "%{$keyword}%")
                  ->orWhere('no_daftar', 'LIKE', "%{$keyword}%");
            });
        }

        // Ambil data dengan Pagination (10 data per halaman)
        // Gunakan withQueryString supaya saat pindah halaman, pencarian tidak hilang
        $students = $query->paginate(10)->withQueryString();

        return view('ppdb.admin', compact('students'));
    }

    // 4. Proses Verifikasi (Terima/Tolak)
    public function verifikasi($id, $status)
    {
        $student = Student::findOrFail($id);
        
        // Pastikan status hanya boleh 'valid' atau 'rejected'
        if (in_array($status, ['valid', 'rejected'])) {
            $student->update(['status' => $status]);
        }

        return redirect()->route('ppdb.cetak', $student->id)->with('success', 'Selamat! Pendaftaran berhasil.');
    }

    // 5. Tampilkan Halaman Cetak Bukti
    public function cetakBukti($id)
    {
        $student = Student::findOrFail($id);
        return view('ppdb.cetak', compact('student'));
    }

    // 6. Fitur Cari Data
    public function cari(Request $request)
    {
        // Ambil kata kunci dari inputan user
        $keyword = $request->query('q');

        // Cari siswa berdasarkan No Daftar
        $student = Student::where('no_daftar', $keyword)->first();

        if ($student) {
            // Jika ketemu, langsung arahkan ke halaman cetak
            return redirect()->route('ppdb.cetak', $student->id);
        } else {
            // Jika tidak ketemu, kembalikan ke home dengan pesan error
            return redirect()->route('home')->with('error', 'Nomor Pendaftaran tidak ditemukan!');
        }
    }
}