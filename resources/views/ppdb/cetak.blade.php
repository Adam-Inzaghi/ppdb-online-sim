<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran - {{ $student->no_daftar }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #ccc; }
        .page {
            background: white;
            width: 21cm;
            height: 29.7cm;
            display: block;
            margin: 0 auto;
            margin-bottom: 0.5cm;
            box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
            padding: 2.5cm;
        }
        @media print {
            body { background: none; }
            .page { margin: 0; box-shadow: none; width: 100%; height: auto; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print text-center py-4">
        <button onclick="window.print()" class="bg-blue-600 text-white font-bold py-2 px-6 rounded shadow hover:bg-blue-700">
            🖨️ Cetak Bukti / Simpan PDF
        </button>
        <a href="{{ route('home') }}" class="ml-4 text-gray-700 underline">Kembali ke Home</a>
    </div>

    <div class="page">
        <div class="border-b-4 border-double border-black pb-4 mb-8 text-center">
            <h1 class="text-2xl font-bold uppercase">Panitia Penerimaan Peserta Didik Baru</h1>
            <h2 class="text-3xl font-extrabold uppercase mt-1">SMK DIGITAL INDONESIA</h2>
            <p class="text-sm text-gray-600 mt-2">Jl. Teknologi No. 1, Jakarta Selatan | Telp: (021) 12345678</p>
            <p class="text-sm text-gray-600">Website: www.smkdigital.sch.id | Email: info@smkdigital.sch.id</p>
        </div>

        <div class="text-center mb-8">
            <h3 class="text-xl font-bold underline">BUKTI PENDAFTARAN</h3>
            <p class="text-gray-500 mt-1">Tahun Ajaran 2024/2025</p>
        </div>

        <div class="mb-8">
            <p class="mb-4">Telah diterima data pendaftaran siswa baru dengan rincian sebagai berikut:</p>
            
            <table class="w-full text-left border-collapse">
                <tr>
                    <td class="py-2 w-1/3 font-bold">Nomor Pendaftaran</td>
                    <td class="py-2">: <span class="bg-yellow-200 px-2 font-mono text-lg font-bold">{{ $student->no_daftar }}</span></td>
                </tr>
                <tr>
                    <td class="py-2 font-bold">Tanggal Daftar</td>
                    <td class="py-2">: {{ $student->created_at->format('d F Y, H:i') }} WIB</td>
                </tr>
                <tr>
                    <td class="py-2 font-bold">Nama Lengkap</td>
                    <td class="py-2">: {{ $student->nama_lengkap }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-bold">NISN</td>
                    <td class="py-2">: {{ $student->nisn }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-bold">Asal Sekolah</td>
                    <td class="py-2">: {{ $student->asal_sekolah }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-bold">Email</td>
                    <td class="py-2">: {{ $student->email }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-bold">Status Verifikasi</td>
                    <td class="py-2 font-bold uppercase text-blue-600">: {{ $student->status }}</td>
                </tr>
            </table>
        </div>

        <div class="border border-gray-400 p-4 rounded bg-gray-50 text-sm mb-12">
            <p class="font-bold mb-1">Catatan Penting:</p>
            <ul class="list-disc ml-5">
                <li>Simpan bukti pendaftaran ini sebagai syarat daftar ulang.</li>
                <li>Pantau status kelulusan melalui website secara berkala.</li>
                <li>Jika status masih <b>PENDING</b>, mohon tunggu verifikasi admin 1x24 jam.</li>
            </ul>
        </div>

        <div class="flex justify-end">
            <div class="text-center">
                <p class="mb-20">Jakarta, {{ date('d F Y') }}</p>
                <p class="font-bold underline">Panitia PPDB</p>
            </div>
        </div>
    </div>

</body>
</html>