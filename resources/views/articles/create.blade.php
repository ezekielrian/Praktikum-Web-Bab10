<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Artikel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Artikel Baru</h1>
        
        <form action="{{ route('articles.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Judul Artikel</label>
                <input type="text" name="title" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required placeholder="Masukkan judul...">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Isi Artikel</label>
                <textarea name="content" rows="6" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required placeholder="Tulis isi artikel di sini..."></textarea>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-semibold hover:bg-blue-700">Simpan Artikel</button>
                <a href="{{ route('articles.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded font-semibold hover:bg-gray-600">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>