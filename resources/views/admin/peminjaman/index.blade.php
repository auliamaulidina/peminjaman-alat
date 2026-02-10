<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-green-600 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Petugas - Sistem Peminjaman</h1>
            <div class="flex items-center gap-4">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-green-200">Dashboard</a>
                <a href="{{ route('petugas.pengembalian.index') }}" class="hover:text-green-200">Pengembalian</a>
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
            <h2 class="text-2xl font-bold text-gray-800">Data Peminjaman</h2>
            <a href="{{ route('petugas.peminjaman.create') }}" 
               class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                + Tambah Peminjaman
            </a>
        </div>

        <!-- Alert Success/Error -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        <!-- Filter Status -->
        <div class="bg-white rounded-lg shadow p-4 mb-4">
            <div class="flex gap-2">
                <a href="{{ route('petugas.peminjaman.index') }}" 
                   class="px-4 py-2 rounded {{ !request('status') ? 'bg-green-500 text-white' : 'bg-gray-200' }}">
                    Semua
                </a>
                <a href="{{ route('petugas.peminjaman.index', ['status' => 'dipinjam']) }}" 
                   class="px-4 py-2 rounded {{ request('status') == 'dipinjam' ? 'bg-green-500 text-white' : 'bg-gray-200' }}">
                    Dipinjam
                </a>
                <a href="{{ route('petugas.peminjaman.index', ['status' => 'dikembalikan']) }}" 
                   class="px-4 py-2 rounded {{ request('status') == 'dikembalikan' ? 'bg-green-500 text-white' : 'bg-gray-200' }}">
                    Dikembalikan
                </a>
                <a href="{{ route('petugas.peminjaman.index', ['status' => 'terlambat']) }}" 
                   class="px-4 py-2 rounded {{ request('status') == 'terlambat' ? 'bg-green-500 text-white' : 'bg-gray-200' }}">
                    Terlambat
                </a>
            </div>
        </div>

        <!-- Tabel Peminjaman -->
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peminjam</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Kembali</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($peminjaman as $index => $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $item->kode_peminjaman }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->barang->nama_barang }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ date('d/m/Y', strtotime($item->tanggal_pinjam)) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ date('d/m/Y', strtotime($item->tanggal_kembali)) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($item->status == 'dipinjam')
                                <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">Dipinjam</span>
                            @elseif($item->status == 'dikembalikan')
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Dikembalikan</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">Terlambat</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('petugas.peminjaman.show', $item->id) }}" 
                               class="text-blue-600 hover:text-blue-900 mr-2">Detail</a>
                            
                            @if($item->status == 'dipinjam')
                                <a href="{{ route('petugas.peminjaman.edit', $item->id) }}" 
                                   class="text-yellow-600 hover:text-yellow-900 mr-2">Edit</a>
                                
                                <form action="{{ route('petugas.peminjaman.destroy', $item->id) }}" 
                                      method="POST" 
                                      class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada data peminjaman
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>