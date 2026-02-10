<x-app-layout>
    <div class="max-w-lg mx-auto py-10">

        <h1 class="text-xl font-bold mb-4">Tambah Alat</h1>

        @if (session('success'))
            <div class="bg-green-200 p-2 mb-3">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('alat.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama Alat</label>
                <input type="text" name="nama_alat" class="border w-full p-2">
            </div>

            <button class="bg-blue-500 text-white px-4 py-2">
                Simpan
            </button>
        </form>

    </div>
</x-app-layout>
