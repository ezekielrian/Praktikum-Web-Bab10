<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Artikel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Artikel</h1>
        
        <form action="{{ route('articles.update', $article->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Judul Artikel</label>
                <input type="text" name="title" value="{{ $article->title }}" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Isi Artikel</label>
                <textarea name="content" rows="6" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ $article->content }}</textarea>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded font-semibold hover:bg-yellow-600">Simpan Perubahan</button>
                <a href="{{ route('articles.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded font-semibold hover:bg-gray-600">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>