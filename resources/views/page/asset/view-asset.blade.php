<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Asset
            </h2>

            <a href="{{ route('asset.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl ml-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Nama Asset --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-500">Nama Asset</label>
                    <div class="text-lg font-semibold">
                        {{ $asset->name }}
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-500">Deskripsi</label>
                    <div>
                        {{ $asset->description ?? '-' }}
                    </div>
                </div>


                {{-- Action --}}
                <div class="flex justify-end gap-2 mt-6">
                    <a href="{{ route('asset.edit', $asset->id) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                        Edit
                    </a>

                    <form action="{{ route('asset.destroy', $asset->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin hapus data?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>