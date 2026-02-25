<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Karyawan</h2>
            <p class="text-gray-500 text-sm mt-1">Lengkapi formulir di bawah untuk mendaftarkan karyawan baru.</p>
        </div>

        <form action="{{ route('karyawan.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama_karyawan" required 
                    placeholder="Masukkan nama lengkap"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white text-gray-700">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Induk Pegawai (NIP)</label>
                <input type="text" name="nip" minlength="8" maxlength="8" required 
                    placeholder="Contoh: 12345678"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white text-gray-700">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Departemen</label>
                <div class="relative">
                    <select name="departemen_id" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white text-gray-700 appearance-none">
                        <option value="" disabled selected>-- Pilih Departemen --</option>
                        @foreach ($departemens as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->nama_departemen }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex flex-col space-y-3">
                <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl shadow-lg shadow-blue-200 transition duration-300 transform hover:-translate-y-0.5">
                    Simpan Data
                </button>
                <a href="{{ route('karyawan.index') }}" 
                    class="w-full text-center text-sm text-gray-500 hover:text-gray-700 font-medium py-2 transition duration-200">
                    Kembali ke Daftar
                </a>
            </div>
        </form>
    </div>

</body>
</html>