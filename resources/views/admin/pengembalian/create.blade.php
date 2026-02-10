<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Pengembalian</title>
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
                <h2 class="text-2xl font-bold text-gray-800">Proses Pengembalian</h2>
                <a href="{{ route('petugas.pengembalian.index') }}" class="text-green-600 hover:text-green-800">
                    ← Kembali ke Daftar
                </a>
            </div>

            @if(isset($peminjaman))
            <!-- Info Peminjaman Card -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg shadow p-6 mb-6">
                <h3 class="font-semibold text-gray-700 mb-4">Informasi Peminjaman</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600 text-sm">Kode Peminjaman</p>
                        <p class="font-medium">{{ $peminjaman->kode_peminjaman }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Peminjam</p>
                        <p class="font-medium">{{ $peminjaman->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Barang</p>
                        <p class="font-medium">{{ $peminjaman->barang->nama_barang }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Jumlah Dipinjam</p>
                        <p class="font-medium">{{ $peminjaman->jumlah }} unit</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Tanggal Pinjam</p>
                        <p class="font-medium">{{ date('d F Y', strtotime($peminjaman->tanggal_pinjam)) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Tanggal Harus Kembali</p>
                        <p class="font-medium">{{ date('d F Y', strtotime($peminjaman->tanggal_kembali)) }}</p>
                    </div>
                </div>

                @php
                    $today = \Carbon\Carbon::now();
                    $tanggal_kembali = \Carbon\Carbon::parse($peminjaman->tanggal_kembali);
                    $selisih = $today->diffInDays($tanggal_kembali, false);
                @endphp

                @if($selisih < 0)
                <div class="mt-4 p-3 bg-red-100 border border-red-300 rounded">
                    <p class="text-red-700 font-medium">
                        ⚠️ Terlambat {{ abs($selisih) }} hari! Denda: Rp {{ number_format(abs($selisih) * 5000, 0, ',', '.') }}
                    </p>
                </div>
                @endif
            </div>

            <!-- Form Pengembalian -->
            <div class="bg-white rounded-lg shadow p-6">
                <form action="{{ route('petugas.pengembalian.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="peminjaman_id" value="{{ $peminjaman->id }}">

                    <!-- Tanggal Pengembalian -->
                    <div class="mb-4">
                        <label for="tanggal_pengembalian" class="block text-gray-700 font-medium mb-2">
                            Tanggal Pengembalian <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="tanggal_pengembalian" 
                               id="tanggal_pengembalian"
                               value="{{ old('tanggal_pengembalian', date('Y-m-d')) }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('tanggal_pengembalian') border-red-500 @enderror"
                               required>
                        @error('tanggal_pengembalian')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jumlah Kembali -->
                    <div class="mb-4">
                        <label for="jumlah_kembali" class="block text-gray-700 font-medium mb-2">
                            Jumlah Dikembalikan <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="jumlah_kembali" 
                               id="jumlah_kembali"
                               value="{{ old('jumlah_kembali', $peminjaman->jumlah) }}"
                               min="1"
                               max="{{ $peminjaman->jumlah }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('jumlah_kembali') border-red-500 @enderror"
                               required>
                        <p class="text-sm text-gray-500 mt-1">Maksimal: {{ $peminjaman->jumlah }} unit</p>
                        @error('jumlah_kembali')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kondisi Barang -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            Kondisi Barang <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input type="radio" 
                                       name="kondisi" 
                                       value="baik" 
                                       {{ old('kondisi', 'baik') == 'baik' ? 'checked' : '' }}
                                       class="mr-2">
                                <span>Baik</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" 
                                       name="kondisi" 
                                       value="rusak" 
                                       {{ old('kondisi') == 'rusak' ? 'checked' : '' }}
                                       class="mr-2">
                                <span>Rusak</span>
                            </label>
                        </div>
                        @error('kondisi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-6">
                        <label for="keterangan" class="block text-gray-700 font-medium mb-2">
                            Keterangan
                        </label>
                        <textarea name="keterangan" 
                                  id="keterangan"
                                  rows="3"
                                  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                  placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    </div>

                    <!-- Info Denda -->
                    <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded">
                        <p class="text-sm text-gray-700">
                            <strong>Informasi:</strong> Denda keterlambatan sebesar Rp 5.000 per hari akan dihitung otomatis.
                        </p>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-2">
                        <button type="submit" 
                                class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">
                            Proses Pengembalian
                        </button>
                        <a href="{{ route('petugas.pengembalian.index') }}" 
                           class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
            @else
            <!-- Pilih Peminjaman (jika tidak ada parameter peminjaman_id) -->
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 mb-4">Pilih peminjaman yang ingin diproses pengembaliannya:</p>
                <a href="{{ route('petugas.peminjaman.index') }}" 
                   class="text-green-600 hover:text-green-800">
                    Lihat Daftar Peminjaman →
                </a>
            </div>
            @endif
        </div>
    </div>
</body>
</html>