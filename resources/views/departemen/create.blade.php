<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Departemen Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-lg">
        <a href="{{ route('departemen.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-emerald-600 mb-6 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Departemen
        </a>

        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
            <div class="bg-emerald-600 px-8 py-6 text-white">
                <h2 class="text-2xl font-bold">Buat Departemen</h2>
                <p class="text-emerald-100 text-sm mt-1">Definisikan unit kerja baru dalam organisasi Anda.</p>
            </div>

            <form action="{{ route('departemen.store') }}" method="POST" class="p-8 space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Departemen</label>
                    <input type="text" name="nama_departemen" required value="{{ old('nama_departemen') }}"
                        placeholder="E.g. Human Resources, IT Support"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition duration-200 bg-slate-50 focus:bg-white text-slate-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Supervisor</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </span>
                        <input type="text" name="supervisor" required value="{{ old('supervisor') }}"
                            placeholder="Nama penanggung jawab"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition duration-200 bg-slate-50 focus:bg-white text-slate-700">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kapasitas Staff</label>
                    <div class="relative w-32">
                        <input type="number" name="jumlah_staff" min="1" required value="{{ old('jumlah_staff', 0) }}"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition duration-200 bg-slate-50 focus:bg-white text-slate-700">
                    </div>
                    <p class="mt-2 text-xs text-slate-400 italic">*Jumlah awal staff yang tersedia di unit ini.</p>
                </div>

                <div class="pt-4">
                    <button type="submit" 
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-emerald-100 transition duration-300 transform hover:-translate-y-1 active:scale-95">
                        Simpan Departemen
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>