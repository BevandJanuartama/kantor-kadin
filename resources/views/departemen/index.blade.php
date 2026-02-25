<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Departemen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 p-6 md:p-12">

    <div class="max-w-6xl mx-auto">
        <nav class="flex mb-4 text-sm text-slate-500" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li><a href="#" class="hover:text-emerald-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="font-semibold text-slate-800">Departemen</li>
            </ol>
        </nav>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Struktur Departemen</h1>
                <p class="text-slate-500 mt-1">Kelola departemen, supervisor, dan pantau kapasitas staff.</p>
            </div>
            <a href="{{ route('departemen.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-lg shadow-emerald-200 transition-all duration-200 transform hover:-translate-y-0.5">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Departemen
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-200">
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Nama Departemen</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Supervisor</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-center">Jumlah Staff</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($departemens as $departemen)
                        <tr class="hover:bg-slate-50/80 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800">{{ $departemen->nama_departemen }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold mr-3">
                                        {{ strtoupper(substr($departemen->supervisor, 0, 2)) }}
                                    </div>
                                    <span class="text-slate-600 font-medium">{{ $departemen->supervisor }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $departemen->jumlah_staff }} Orang
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                {{-- <a href="{{ route('departemen.show', $departemen->id) }}" class="inline-flex items-center px-3 py-1.5 border border-slate-200 text-xs font-medium rounded-lg text-slate-600 hover:bg-slate-50 transition-all">
                                    Detail
                                </a> --}}
                                <a href="{{ route('departemen.edit', $departemen->id) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-600 text-xs font-medium rounded-lg hover:bg-amber-100 transition-all">
                                    Edit
                                </a>
                                <form action="{{ route('departemen.destroy', $departemen->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus departemen ini? Semua data terkait mungkin akan terdampak.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 text-xs font-medium rounded-lg hover:bg-red-100 transition-all">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($departemens->isEmpty())
            <div class="p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <h3 class="mt-2 text-sm font-medium text-slate-900">Tidak ada departemen</h3>
                <p class="mt-1 text-sm text-slate-500">Mulai dengan membuat departemen baru.</p>
            </div>
            @endif
        </div>
    </div>

</body>
</html>