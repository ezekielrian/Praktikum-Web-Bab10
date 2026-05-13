<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center border-b pb-4 mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Artikel</h1>
            
            @auth
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600">Halo, <b>{{ auth()->user()->name }}</b></span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Logout</button>
                    </form>
                </div>
            @else
                <div>
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline mr-4">Login</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Register</a>
                </div>
            @endauth
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @auth
            <a href="{{ route('articles.create') }}" class="inline-block bg-green-600 text-white px-4 py-2 rounded font-semibold hover:bg-green-700 mb-6">+ Tambah Artikel</a>
        @endauth

        <div class="space-y-6">
            @forelse($articles as $item)
                <div class="border p-4 rounded-lg hover:bg-gray-50">
                    <a href="{{ route('articles.show', $item->id) }}" class="text-xl font-semibold text-blue-600 hover:underline">{{ $item->title }}</a>
                    <p class="text-gray-600 mt-2 line-clamp-2">{{ $item->content }}</p>
                    
                    @auth
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('articles.edit', $item->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">Edit</a>
                            <form action="{{ route('articles.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Hapus</button>
                            </form>
                        </div>
                    @endauth
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Belum ada artikel yang diterbitkan.</p>
            @endforelse
        </div>
    </div>
</body>
</html>