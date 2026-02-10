<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengembalian</title>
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
                <h2 class="text-2xl font-bold text-gray-800">Detail Pengembalian</h2>
                <a href="{{ route('petugas.pengembalian.index') }}" class="text-green-600 hover:text-green-800">
                    ← Kembali ke Daftar
                </a>
            </div>

            <!-- Info Peminjaman -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="font-semibold text-gray-700 mb-4 text-lg">Informasi Peminjaman</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <table class="w-full">
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Kode Peminjaman</td>
                                <td class="py-2 font-medium">{{ $pengembalian->peminjaman->kode_peminjaman }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Peminjam</td>
                                <td class="py-2 font-medium">{{ $pengembalian->peminjaman->user->name }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Email</td>
                                <td class="py-2 font-medium">{{ $pengembalian->peminjaman->user->email }}</td>
                            </tr>
                        </table>
                    </div>
                    <div>
                        <table class="w-full">
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Barang</td>
                                <td class="py-2 font-medium">{{ $pengembalian->peminjaman->barang->nama_barang }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Jumlah Dipinjam</td>
                                <td class="py-2 font-medium">{{ $pengembalian->peminjaman->jumlah }} unit</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Tanggal Pinjam</td>
                                <td class="py-2 font-medium">{{ date('d F Y', strtotime($pengembalian->peminjaman->tanggal_pinjam)) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Info Pengembalian -->
            <div class="bg-green-50 border border-green-200 rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-700 mb-4 text-lg">Informasi Pengembalian</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <table class="w-full">
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Tanggal Harus Kembali</td>
                                <td class="py-2 font-medium">{{ date('d F Y', strtotime($pengembalian->peminjaman->tanggal_kembali)) }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Tanggal Pengembalian</td>
                                <td class="py-2 font-medium">{{ date('d F Y', strtotime($pengembalian->tanggal_pengembalian)) }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Jumlah Dikembalikan</td>
                                <td class="py-2 font-medium">{{ $pengembalian->jumlah_kembali }} unit</td>
                            </tr>
                        </table>
                    </div>
                    <div>
                        <table class="w-full">
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Kondisi Barang</td>
                                <td class="py-2">
                                    @if($pengembalian->kondisi == 'baik')
                                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Baik</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">Rusak</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Denda</td>
                                <td class="py-2">
                                    @if($pengembalian->denda > 0)
                                        <span class="font-bold text-red-600">
                                            Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-gray-500">Tidak ada denda</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-600">Status</td>
                                <td class="py-2">
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                        {{ ucfirst($pengembalian->peminjaman->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($pengembalian->keterangan)
                <div class="mt-6 pt-6 border-t">
                    <h4 class="font-semibold text-gray-700 mb-2">Keterangan</h4>
                    <p class="text-gray-600">{{ $pengembalian->keterangan }}</p>
                </div>
                @endif

                @php
                    $tanggal_kembali = \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_kembali);
                    $tanggal_pengembalian = \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian);
                    $selisih = $tanggal_pengembalian->diffInDays($tanggal_kembali, false);
                @endphp

                @if($selisih < 0)
                <div class="mt-6 p-4 bg-red-100 border border-red-300 rounded">
                    <p class="text-red-700">
                        <strong>⚠️ Terlambat {{ abs($selisih) }} hari</strong><br>
                        Perhitungan denda: {{ abs($selisih) }} hari × Rp 5.000 = Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}
                    </p>
                </div>
                @else
                <div class="mt-6 p-4 bg-green-100 border border-green-300 rounded">
                    <p class="text-green-700">
                        ✅ Dikembalikan tepat waktu
                    </p>
                </div>
                @endif
            </div>

            <!-- Button Print (opsional) -->
            <div class="mt-6">
                <button onclick="window.print()" 
                        class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    🖨️ Cetak Bukti Pengembalian
                </button>
            </div>
        </div>
    </div>

    <style>
        @media print {
            nav, button {
                display: none;
            }
        }
    </style>
</body>
</html>