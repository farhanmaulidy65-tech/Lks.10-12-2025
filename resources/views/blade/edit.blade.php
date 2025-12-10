<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Announcement</title>
</head>
<body>

    <h1>Edit Announcement</h1>

    <form action="/announcements/{{ $announcement->id }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="judul">Judul:</label><br>
            <input type="text" name="judul" id="judul" value="{{ old('judul', $announcement->judul) }}" required>
        </div>
        <br>

        <div>
            <l for="tanggal">Tanggal:</l
                abel><br>
            <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $announcement->tanggal) }}" required>
        </div>
        <br>

        <div>
            <label for="konten_pengumuman">Konten Pengumuman:</label><br>
            <textarea name="konten_pengumuman" id="konten_pengumuman" cols="30" rows="5" required>{{ old('konten_pengumuman', $announcement->konten_pengumuman) }}</textarea>
        </div>
        <br>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="/announcements">Back to Home</a>

</body>
</html>
