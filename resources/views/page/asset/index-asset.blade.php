<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Asset') }}
            </h2>

            <a href="{{ route('asset.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                + Tambah Asset
            </a>
        </div>
    </x-slot>

    <div class="py-2">
        <div class="mx-auto">

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- 🔍 Search --}}
                <form method="GET" action="{{ route('asset.index') }}" class="mb-4">
                       <div class="flex gap-2 max-w-md ml-auto">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari asset..."
                               class="border rounded-lg px-3 py-2 w-full">

                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 rounded-lg">
                            Cari
                        </button>
                    </div>
                </form>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">Nama Asset</th>
                                <th class="px-4 py-2 text-left">Deskripsi</th>
                                <th class="px-4 py-2 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assets as $index => $asset)
                                <tr class="border-t">
                                    <td class="px-4 py-2">
                                        {{ $assets->firstItem() + $index }}
                                    </td>

                                    <td class="px-4 py-2">{{ $asset->name }}</td>
                                    <td class="px-4 py-2">{{ $asset->description }}</td>

                                    <td class="px-4 py-2 flex gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('asset.edit', $asset->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                            Edit
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('asset.destroy', $asset->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin hapus data?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                                Hapus
                                            </button>
                                        </form>

                                        <a href="{{ route('asset.show', $asset->id) }}"
                                           class="bg-blue-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                            View
                                        </a>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">
                                        Data kosong
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $assets->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>