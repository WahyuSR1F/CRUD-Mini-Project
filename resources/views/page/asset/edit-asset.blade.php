<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Asset') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl ml-6">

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

                <form action="{{ route('asset.update', $asset->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama Asset --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Nama Asset</label>
                        <input type="text" name="name"
                               value="{{ old('name', $asset->name) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                               placeholder="Masukkan nama asset">
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Deskripsi</label>
                        <input type="text" name="description"
                               value="{{ old('description', $asset->description) }}"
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
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                            Update
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>