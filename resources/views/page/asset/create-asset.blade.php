<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Asset') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Error Validation --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('asset.store') }}" method="POST">
                    @csrf

                    {{-- Nama Asset --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Nama Asset</label>
                        <input type="text" name="name"
                               value="{{ old('nama') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                               placeholder="Masukkan nama asset">
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Deskripsi</label>
                        <input type="text" name="description"
                               value="{{ old('kategori') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                               placeholder="Contoh: Elektronik, Kendaraan">
                    </div>

                    {{-- Button --}}
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('asset.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                            Batal
                        </a>

                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>