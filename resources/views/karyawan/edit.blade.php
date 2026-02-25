<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden">
        <div class="h-2 bg-indigo-600"></div>

        <div class="p-8">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-slate-800">Edit Karyawan</h2>
                <p class="text-slate-500 text-sm mt-1">Perbarui informasi profil untuk <strong>{{ $karyawan->nama_karyawan }}</strong>.</p>
            </div>

            <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_karyawan" value="{{ $karyawan->nama_karyawan }}" required 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition duration-200 bg-slate-50 focus:bg-white text-slate-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">NIP</label>
                    <input type="text" name="nip" value="{{ $karyawan->nip }}" minlength="8" maxlength="8" required 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition duration-200 bg-slate-50 focus:bg-white text-slate-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Ubah Departemen</label>
                    <div class="relative">
                        <select name="departemen_id" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition duration-200 bg-slate-50 focus:bg-white text-slate-700 appearance-none cursor-pointer">
                            @foreach ($departemens as $dept)
                                <option value="{{ $dept->id }}" {{ $karyawan->departemen_id == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->nama_departemen }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex items-center justify-between gap-4">
                    <a href="{{ route('karyawan.index') }}" 
                        class="flex-1 text-center text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 py-3 rounded-xl transition duration-200">
                        Batal
                    </a>
                    <button type="submit" 
                        class="flex-[2] bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl shadow-lg shadow-indigo-100 transition duration-300 transform hover:-translate-y-0.5">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>