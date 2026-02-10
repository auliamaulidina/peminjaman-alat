<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-green-600 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Petugas - Sistem Peminjaman</h1>
            <div class="flex items-center gap-4">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-green-200">Dashboard</a>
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
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Detail Peminjaman</h2>
                <a href="{{ route('petugas.peminjaman.index') }}" class="text-green-600 hover:text-green-800">
                    ← Kembali ke Daftar
                </a>
            </div>

            <!-- Detail Card -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-3">Informasi Peminjaman</h3>
                        <table class="w-full">
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Kode Peminjaman</td>
                                <td class="py-2 font-medium">{{ $peminjaman->kode_peminjaman }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Status</td>
                                <td class="py-2">
                                    @if($peminjaman->status == 'dipinjam')
                                        <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">Dipinjam</span>
                                    @elseif($peminjaman->status == 'dikembalikan')
                                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Dikembalikan</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">Terlambat</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Tanggal Pinjam</td>
                                <td class="py-2 font-medium">{{ date('d F Y', strtotime($peminjaman->tanggal_pinjam)) }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Tanggal Kembali</td>
                                <td class="py-2 font-medium">{{ date('d F Y', strtotime($peminjaman->tanggal_kembali)) }}</td>
                            </tr>
                        </table>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-700 mb-3">Informasi Peminjam & Barang</h3>
                        <table class="w-full">
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Nama Peminjam</td>
                                <td class="py-2 font-medium">{{ $peminjaman->user->name }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Email</td>
                                <td class="py-2 font-medium">{{ $peminjaman->user->email }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Barang</td>
                                <td class="py-2 font-medium">{{ $peminjaman->barang->nama_barang }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Jumlah</td>
                                <td class="py-2 font-medium">{{ $peminjaman->jumlah }} unit</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($peminjaman->keperluan)
                <div class="mt-6 pt-6 border-t">
                    <h3 class="font-semibold text-gray-700 mb-2">Keperluan</h3>
                    <p class="text-gray-600">{{ $peminjaman->keperluan }}</p>
                </div>
                @endif
            </div>

            <!-- Info Pengembalian (jika sudah dikembalikan) -->
            @if($peminjaman->pengembalian)
            <div class="bg-green-50 border border-green-200 rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-700 mb-4">Informasi Pengembalian</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600 text-sm">Tanggal Pengembalian</p>
                        <p class="font-medium">{{ date('d F Y', strtotime($peminjaman->pengembalian->tanggal_pengembalian)) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Jumlah Dikembalikan</p>
                        <p class="font-medium">{{ $peminjaman->pengembalian->jumlah_kembali }} unit</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Kondisi</p>
                        <p class="font-medium">{{ ucfirst($peminjaman->pengembalian->kondisi) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Denda</p>
                        <p class="font-medium">Rp {{ number_format($peminjaman->pengembalian->denda, 0, ',', '.') }}</p>
                    </div>
                    @if($peminjaman->pengembalian->keterangan)
                    <div class="md:col-span-2">
                        <p class="text-gray-600 text-sm">Keterangan</p>
                        <p class="font-medium">{{ $peminjaman->pengembalian->keterangan }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Tombol Aksi -->
            <div class="mt-6 flex gap-2">
                @if($peminjaman->status == 'dipinjam')
                    <a href="{{ route('petugas.pengembalian.create', ['peminjaman_id' => $peminjaman->id]) }}" 
                       class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                        Proses Pengembalian
                    </a>
                    <a href="{{ route('petugas.peminjaman.edit', $peminjaman->id) }}" 
                       class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600">
                        Edit
                    </a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>