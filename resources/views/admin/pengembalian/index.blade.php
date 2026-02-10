<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengembalian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-green-600 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Petugas - Sistem Peminjaman</h1>
            <div class="flex items-center gap-4">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-green-200">Dashboard</a>
                <a href="{{ route('petugas.peminjaman.index') }}" class="hover:text-green-200">Peminjaman</a>
                <span>{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Data Pengembalian</h2>
            <a href="{{ route('petugas.pengembalian.create') }}" 
               class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                + Proses Pengembalian
            </a>
        </div>

        <!-- Alert Success -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <!-- Tabel Pengembalian -->
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode Peminjaman</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peminjam</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Kembali</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pengembalian</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kondisi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Denda</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pengembalian as $index => $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            {{ $item->peminjaman->kode_peminjaman }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $item->peminjaman->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $item->peminjaman->barang->nama_barang }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $item->jumlah_kembali }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ date('d/m/Y', strtotime($item->tanggal_pengembalian)) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($item->kondisi == 'baik')
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Baik</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">Rusak</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($item->denda > 0)
                                <span class="text-red-600 font-medium">
                                    Rp {{ number_format($item->denda, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-gray-500">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('petugas.pengembalian.show', $item->id) }}" 
                               class="text-blue-600 hover:text-blue-900">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada data pengembalian
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Summary Card -->
        @if($pengembalian->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-gray-600 text-sm">Total Pengembalian</p>
                <p class="text-2xl font-bold text-gray-800">{{ $pengembalian->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-gray-600 text-sm">Kondisi Baik</p>
                <p class="text-2xl font-bold text-green-600">
                    {{ $pengembalian->where('kondisi', 'baik')->count() }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-gray-600 text-sm">Total Denda</p>
                <p class="text-2xl font-bold text-red-600">
                    Rp {{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}
                </p>
            </div>
        </div>
        @endif
    </div>
</body>
</html>