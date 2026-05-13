<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $article->title }}</h1>
        <p class="text-sm text-gray-500 mb-6">Diposting pada: {{ $article->created_at->format('d M Y') }}</p>
        
        <div class="text-gray-700 leading-relaxed mb-8 whitespace-pre-line">
            {{ $article->content }}
        </div>

        <a href="{{ route('articles.index') }}" class="text-blue-600 hover:underline">← Kembali ke Daftar Artikel</a>
    </div>
</body>
</html>