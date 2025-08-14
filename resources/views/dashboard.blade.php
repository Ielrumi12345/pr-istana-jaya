<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('PR ISTANA JAYA') }}
            </h2>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                {{ now()->format('l, F j, Y') }}
            </div>
        </div>
    </x-slot>

    {{-- Main Content --}}
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Company Profile Card --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-md bg-indigo-100 dark:bg-indigo-900 mr-4">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-300" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                            Profil Perusahaan
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Deskripsi</h3>
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">
                                    PR Istana Jaya Lenteng Timur Sumenep adalah perusahaan rokok yang berkomitmen pada
                                    kualitas dan kepuasan pelanggan.
                                </p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Visi</h3>
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">
                                    Menjadi produsen rokok terkemuka yang mengutamakan mutu dan pelayanan.
                                </p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Misi</h3>
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">
                                    Menghasilkan produk berkualitas dengan harga bersaing dan pelayanan terbaik.
                                </p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Motto</h3>
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">
                                    "Kualitas adalah prioritas."
                                </p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">No. Rekening</h3>
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">
                                    1234567890 (BCA a.n PR Istana Jaya)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @can('admin')
                {{-- Stats Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Total Stores --}}
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition transform hover:scale-[1.02]">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900/50">
                                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Toko</p>
                                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $totalStores }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Active Stores --}}
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition transform hover:scale-[1.02]">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-green-100 dark:bg-green-900/50">
                                    <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toko Aktif</p>
                                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $activeStores }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-green-500"
                                        style="width: {{ $totalStores > 0 ? ($activeStores / $totalStores) * 100 : 0 }}%">
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $totalStores > 0 ? round(($activeStores / $totalStores) * 100, 2) : 0 }}% dari total
                                    toko
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Inactive Stores --}}
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition transform hover:scale-[1.02]">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-red-100 dark:bg-red-900/50">
                                    <svg class="w-6 h-6 text-red-600 dark:text-red-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toko Nonaktif</p>
                                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $inactiveStores }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-red-500"
                                        style="width: {{ $totalStores > 0 ? ($inactiveStores / $totalStores) * 100 : 0 }}%">
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $totalStores > 0 ? round(($inactiveStores / $totalStores) * 100, 2) : 0 }}% dari
                                    total
                                    toko
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Recent Orders --}}
            @endcan

            @can('sales')
                @if (isset($products) && count($products) > 0)
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 mt-6">
                        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">
                            📦 Daftar Produk
                        </h2>

                        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th
                                            class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">
                                            No</th>
                                        <th
                                            class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">
                                            Nama Produk</th>
                                        <th
                                            class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">
                                            Harga</th>
                                        <th
                                            class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-300">
                                            Stok</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($products as $index => $product)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                            <td class="px-4 py-2 text-sm text-gray-800 dark:text-gray-200">
                                                {{ $products->firstItem() + $index }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-800 dark:text-gray-200">
                                                {{ $product->product_name }}</td>
                                            <td class="px-4 py-2 text-sm text-green-600 dark:text-green-400 font-semibold">
                                                Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-800 dark:text-gray-200">
                                                {{ $product->stock }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $products->links('pagination::tailwind') }}
                        </div>
                    </div>
                @else
                    <p class="mt-4 text-gray-500 dark:text-gray-300">Tidak ada produk tersedia.</p>
                @endif

            @endcan
        </div>
    </div>
</x-app-layout>
