<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Departemen: {{ $departemen->nama_departemen }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-lg">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-slate-800">Mode Pengeditan</h2>
            <a href="{{ route('departemen.index') }}" class="text-sm font-medium text-slate-500 hover:text-red-600 transition-colors flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                Batal
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="bg-amber-400 h-1.5"></div>
            
            <div class="p-8">
                <div class="mb-8">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 bg-amber-50 px-3 py-1 rounded-full">Update Data</span>
                    <h1 class="text-2xl font-extrabold text-slate-900 mt-3">{{ $departemen->nama_departemen }}</h1>
                    <p class="text-slate-500 text-sm">Pastikan informasi supervisor dan kapasitas staff sudah akurat.</p>
                </div>

                <form action="{{ route('departemen.update', $departemen->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Departemen</label>
                        <input type="text" name="nama_departemen" value="{{ $departemen->nama_departemen }}" required
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition duration-200 bg-slate-50 focus:bg-white text-slate-700 font-medium">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Supervisor</label>
                        <div class="relative">
                            <input type="text" name="supervisor" value="{{ $departemen->supervisor }}" required
                                class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition duration-200 bg-slate-50 focus:bg-white text-slate-700 font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Kapasitas Staff</label>
                        <div class="flex items-center space-x-4">
                            <input type="number" name="jumlah_staff" value="{{ $departemen->jumlah_staff }}" min="1" required
                                class="w-32 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition duration-200 bg-slate-50 focus:bg-white text-slate-700 font-medium">
                            <span class="text-slate-400 text-sm font-medium">Personil aktif</span>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" 
                            class="w-full bg-slate-900 hover:bg-emerald-700 text-white font-bold py-4 rounded-2xl shadow-xl transition duration-300 transform hover:-translate-y-1 active:scale-95 flex justify-center items-center group">
                            <svg class="w-5 h-5 mr-2 text-emerald-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Perbarui Departemen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>