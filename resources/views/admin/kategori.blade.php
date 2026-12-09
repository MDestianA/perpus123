
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite('resources/css/app.css')

    <title>Data Kategori - Perpustakaan Digital</title>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div x-data="{ sidebarOpen: false }">

        <!-- NAVBAR -->
        <nav class="fixed top-0 left-0 w-full bg-white shadow-md z-50">
            <div class="h-16 flex items-center justify-between px-6">

                <div class="flex items-center gap-4">

                    <button @click="sidebarOpen = !sidebarOpen"
                        class="text-gray-600 hover:text-blue-600 text-xl">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <a href="/admin/dashboard" class="text-xl font-bold text-blue-600">
                        <i class="fa-solid fa-book-open mr-2"></i>
                        Perpustakaan Digital
                    </a>

                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:flex items-center gap-2">

                        <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-700">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-gray-500">
                                {{ ucfirst(Auth::user()->role) }}
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </nav>


        <!-- SIDEBAR -->
        <aside
            class="fixed top-16 left-0 h-[calc(100vh-4rem)]
            w-64 bg-white shadow-md z-40
            transform transition-transform duration-300"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            <div class="p-5">

                <p class="text-xs font-semibold text-gray-400 uppercase mb-4">
                    Menu Utama
                </p>

                <a href="/admin/dashboard"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg
                    text-gray-600 hover:bg-blue-50 hover:text-blue-600 mb-2">
                    <i class="fa-solid fa-chart-line w-5"></i>
                    Dashboard
                </a>

                <a href="{{ route('buku.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg
                    text-gray-600 hover:bg-blue-50 hover:text-blue-600 mb-2">
                    <i class="fa-solid fa-book w-5"></i>
                    Data Buku
                </a>

                <!-- Kategori aktif -->
                <a href="{{ route('kategori.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg
                    bg-blue-50 text-blue-600 font-medium mb-2">
                    <i class="fa-solid fa-tags w-5"></i>
                    Data Kategori
                </a>

                <a href="{{ route('anggota.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg
                    text-gray-600 hover:bg-blue-50 hover:text-blue-600 mb-2">
                    <i class="fa-solid fa-users w-5"></i>
                    Data Anggota
                </a>

                <a href="{{ route('peminjaman.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg
                    text-gray-600 hover:bg-blue-50 hover:text-blue-600 mb-2">
                    <i class="fa-solid fa-hand-holding-heart w-5"></i>
                    Peminjaman
                </a>

                <a href="{{ route('pengembalian.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg
                    text-gray-600 hover:bg-blue-50 hover:text-blue-600 mb-2">
                    <i class="fa-solid fa-rotate-left w-5"></i>
                    Pengembalian
                </a>

                <div class="border-t border-gray-200 my-5"></div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3
                        rounded-lg text-red-500 hover:bg-red-50">
                        <i class="fa-solid fa-right-from-bracket w-5"></i>
                        Logout
                    </button>
                </form>

            </div>
        </aside>


        <!-- CONTENT -->
        <main class="pt-20 px-6 pb-10 transition-all duration-300"
            :class="sidebarOpen ? 'md:ml-64' : 'md:ml-0'">

            <!-- HEADER -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Data Kategori
                </h1>

                <p class="text-gray-500 mt-1">
                    Daftar kategori buku perpustakaan
                </p>
            </div>


            <!-- CARD TABEL -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                <!-- HEADER TABEL -->
                <div class="p-5 border-b border-gray-200 flex flex-col sm:flex-row justify-between gap-3 sm:items-center">

                    <div>
                        <h2 class="font-bold text-gray-800">
                            Daftar Kategori
                        </h2>

                        <p class="text-sm text-gray-500">
                            Kelola kategori buku perpustakaan
                        </p>
                    </div>

                    <a href="{{ route('kategori.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white
                        px-4 py-2 rounded-lg text-sm
                        flex items-center gap-2 justify-center">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Kategori
                    </a>

                </div>


                <!-- NOTIFIKASI -->
                @if (session('success'))
                    <div class="mx-5 mt-5 rounded-lg bg-green-50 border border-green-200 p-3 text-green-700">
                        <i class="fa-solid fa-circle-check mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mx-5 mt-5 rounded-lg bg-red-50 border border-red-200 p-3 text-red-700">
                        <i class="fa-solid fa-circle-exclamation mr-2"></i>
                        {{ session('error') }}
                    </div>
                @endif


                <!-- SEARCH KATEGORI -->
                <form action="{{ route('kategori.index') }}" method="GET"
                    class="mb-5 mx-5 mt-5 flex flex-col gap-3 sm:flex-row">

                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                        <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama kategori..."
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-11 pr-4 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    </div>

                    <button type="submit"
                        class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">
                        <i class="fa-solid fa-magnifying-glass mr-1"></i>
                        Cari Kategori
                    </button>

                    @if (request('search'))
                        <a href="{{ route('kategori.index') }}"
                            class="rounded-xl bg-gray-200 px-6 py-3 text-center font-semibold text-gray-700 hover:bg-gray-300">
                            Reset
                        </a>
                    @endif

                </form>


                <!-- TABEL -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">

                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>

                                <th class="px-5 py-4 text-left font-semibold text-gray-600">
                                    No
                                </th>

                                <th class="px-5 py-4 text-left font-semibold text-gray-600">
                                    Nama Kategori
                                </th>

                                <th class="px-5 py-4 text-center font-semibold text-gray-600">
                                    Jumlah Buku
                                </th>

                                <th class="px-5 py-4 text-center font-semibold text-gray-600">
                                    Aksi
                                </th>

                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($kategori as $index => $item)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-5 py-4">
                                        {{ $kategori->firstItem() + $index }}
                                    </td>

                                    <td class="px-5 py-4 text-gray-800 font-medium">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                                <i class="fa-solid fa-folder"></i>
                                            </div>

                                            {{ $item->nama_kategori }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <span class="rounded-full bg-blue-100 px-3 py-1 text-blue-600 font-medium">
                                            {{ $item->buku_count }} Buku
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex justify-center gap-2">

                                            <a href="{{ route('kategori.edit', $item->id) }}"
                                                title="Edit"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg
                                                bg-yellow-100 text-yellow-600 hover:bg-yellow-200">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <form action="{{ route('kategori.destroy', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    title="Hapus"
                                                    class="flex h-8 w-8 items-center justify-center rounded-lg
                                                    bg-red-100 text-red-600 hover:bg-red-200">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-gray-500">
                                        <i class="fa-solid fa-folder-open text-3xl mb-3 block"></i>
                                        Belum ada data kategori.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>


                <!-- PAGINATION -->
                <div class="flex flex-col sm:flex-row items-center justify-between
                    gap-4 px-5 py-4 border-t border-gray-200">

                    <p class="text-sm text-gray-500">
                        Menampilkan
                        {{ $kategori->firstItem() ?? 0 }}
                        sampai
                        {{ $kategori->lastItem() ?? 0 }}
                        dari
                        {{ $kategori->total() }} kategori
                    </p>

                    <div>
                        {{ $kategori->links() }}
                    </div>

                </div>

            </div>

        </main>

    </div>

</body>
</html>
