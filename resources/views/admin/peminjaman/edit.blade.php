<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman</title>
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
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Edit Data Peminjaman</h2>
                <p class="text-gray-600">Kode: {{ $peminjaman->kode_peminjaman }}</p>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <form action="{{ route('petugas.peminjaman.update', $peminjaman->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Peminjam -->
                    <div class="mb-4">
                        <label for="user_id" class="block text-gray-700 font-medium mb-2">
                            Peminjam <span class="text-red-500">*</span>
                        </label>
                        <select name="user_id" 
                                id="user_id"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('user_id') border-red-500 @enderror"
                                required>
                            <option value="">Pilih Peminjam</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $peminjaman->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} - {{ $user->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Barang -->
                    <div class="mb-4">
                        <label for="barang_id" class="block text-gray-700 font-medium mb-2">
                            Barang <span class="text-red-500">*</span>
                        </label>
                        <select name="barang_id" 
                                id="barang_id"
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('barang_id') border-red-500 @enderror"
                                required>
                            <option value="">Pilih Barang</option>
                            @foreach($barang as $item)
                                <option value="{{ $item->id }}" {{ old('barang_id', $peminjaman->barang_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_barang }} - Stok: {{ $item->stok }}
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jumlah -->
                    <div class="mb-4">
                        <label for="jumlah" class="block text-gray-700 font-medium mb-2">
                            Jumlah <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="jumlah" 
                               id="jumlah"
                               value="{{ old('jumlah', $peminjaman->jumlah) }}"
                               min="1"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('jumlah') border-red-500 @enderror"
                               required>
                        @error('jumlah')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Pinjam -->
                    <div class="mb-4">
                        <label for="tanggal_pinjam" class="block text-gray-700 font-medium mb-2">
                            Tanggal Pinjam <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="tanggal_pinjam" 
                               id="tanggal_pinjam"
                               value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('tanggal_pinjam') border-red-500 @enderror"
                               required>
                        @error('tanggal_pinjam')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Kembali -->
                    <div class="mb-4">
                        <label for="tanggal_kembali" class="block text-gray-700 font-medium mb-2">
                            Tanggal Kembali <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="tanggal_kembali" 
                               id="tanggal_kembali"
                               value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('tanggal_kembali') border-red-500 @enderror"
                               required>
                        @error('tanggal_kembali')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Keperluan -->
                    <div class="mb-6">
                        <label for="keperluan" class="block text-gray-700 font-medium mb-2">
                            Keperluan
                        </label>
                        <textarea name="keperluan" 
                                  id="keperluan"
                                  rows="3"
                                  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                  placeholder="Jelaskan keperluan peminjaman (opsional)">{{ old('keperluan', $peminjaman->keperluan) }}</textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-2">
                        <button type="submit" 
                                class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">
                            Update
                        </button>
                        <a href="{{ route('petugas.peminjaman.index') }}" 
                           class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>