<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daftar Post</title>
</head>
<body>
    <h1>Daftar Post</h1>
    <a href="{{ route('create') }}">Tambah Post Baru</a>

    @if ($message = Session::get('success'))
        <div>
            <p>{{ $message }}</p>
        </div>
    @endif

    @foreach ($posts as $post)
        <div>
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
            <a href="{{ route('edit', $post->id) }}">Edit</a>
            <form action="{{ route('destroy', $post->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </div>
        <hr>
    @endforeach
</body>
</html>
