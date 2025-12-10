<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Announcement</title>
</head>
<body>

    <h1>Create Announcement</h1>

    <form action="/announcements" method="POST">
        @csrf

        <div>
            <label for="judul">Judul:</label><br>
            <input type="text" name="judul" id="judul" required>
        </div>
        <br>

        <div>
            <label for="tanggal">Tanggal:</label><br>
            <input type="date" name="tanggal" id="tanggal" required>
        </div>
        <br>

        <div>
            <label for="konten_pengumuman">Konten Pengumuman:</label><br>
            <textarea name="konten_pengumuman" id="konten_pengumuman" cols="30" rows="5" required></textarea>
        </div>
        <br>

        <button type="submit">Submit</button>
    </form>

    <br>
    <a href="/announcements">Back to Home</a>

</body>
</html>
