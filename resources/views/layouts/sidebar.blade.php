<aside class="w-64 bg-white border-r border-gray-200 hidden md:flex md:flex-col min-h-screen">
    <div class="h-16 flex items-center px-6 border-b border-gray-100 shrink-0">
        <div class="shrink-0 flex items-center">
            <a href="{{ route('dashboard') }}">
                <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
            </a>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto py-4">
        <nav class="px-3 space-y-1">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-md">
                {{ __('Dashboard') }}
            </x-nav-link>
            <x-nav-link :href="route('asset.index')" active="request()->routeIs('asset.index')" class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-md border-transparent hover:bg-gray-50 hover:text-gray-700">
                {{ __('Assets') }}
            </x-nav-link>
            <x-nav-link :href="route('transaction.index')" active="request()->routeIs('transaction.index')" class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-md border-transparent hover:bg-gray-50 hover:text-gray-700">
                {{ __('Transaksi') }}
            </x-nav-link>
             <x-nav-link :href="route('role.index')" active="request()->routeIs('role.index')" class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-md border-transparent hover:bg-gray-50 hover:text-gray-700">
                {{ __('Role') }}
            </x-nav-link>
        </nav>
    </div>

    <div class="p-4 border-t border-gray-200">
        <div class="flex items-center px-3 py-2">
            <div class="text-sm font-medium text-gray-700">
                {{ Auth::user()->name }}
            </div>
        </div>
    </div>
</aside>