
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Edit Kategori - Perpustakaan Digital</title>
</head>

<body class="min-h-screen bg-gray-100 py-10 px-4">

    <div class="mx-auto max-w-3xl rounded-2xl bg-white p-8 shadow-lg">

        <div class="mb-8 border-b border-gray-200 pb-5">
            <h1 class="text-3xl font-bold text-gray-800">
                <i class="fa-solid fa-pen-to-square mr-2 text-blue-600"></i>
                Edit Kategori
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Perbarui informasi kategori buku.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="mb-2 font-semibold">Terjadi kesalahan!</p>

                <ul class="list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kategori.update', $kategori->id) }}"
              method="POST"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label for="nama_kategori"
                       class="mb-2 block font-semibold text-gray-700">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    id="nama_kategori"
                    name="nama_kategori"
                    value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                    placeholder="Masukkan nama kategori"
                    required
                    autofocus
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >
            </div>

            <div class="flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('kategori.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-center font-semibold text-gray-700 transition hover:bg-gray-100">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white shadow transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-200">
                    <i class="fa-solid fa-floppy-disk mr-2"></i>
                    Update Kategori
                </button>

            </div>

        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js"></script>

</body>
</html>
