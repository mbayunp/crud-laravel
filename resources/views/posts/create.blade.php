<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tambah Post Baru</title>
</head>
<body>
    <h1>Tambah Post Baru</h1>
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <div>
            <label for="title">Judul:</label>
            <input type="text" name="title" id="title">
        </div>
        <div>
            <label for="content">Konten:</label>
            <textarea name="content" id="content"></textarea>
        </div>
        <button type="submit">Simpan</button>
        <a href="{{ route('posts.index') }}">Batal</a>
    </form>
</body>
</html>
