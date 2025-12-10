<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Announcements Page</title>
</head>
<body>

    <a href="/announcements/create">Create Announcement</a>

    <div class="sidebar">
    <h1>Announcements Page</h1>
    <a href=""></a>
    <a href=""></a>
    </div>

    <div class="main">
    <table border="1">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Konten Pengumuman</th>
                <th>Actions</th>
            </tr>
        </thead>

       <tbody>
    @foreach ($announcements as $item)
        <tr>
            <td>{{ $item->judul }}</td>
            <td>{{ $item->tanggal }}</td>
            <td>{{ $item->konten_pengumuman }}</td>
            <td>
                <a href="/announcements/{{ $item->id }}/edit">Edit</a>

                <form action="/announcements/{{ $item->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>

    </table>
</div>
</body>
</html>
