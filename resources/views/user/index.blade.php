<!DOCTYPE html>
<html>
<head>
    <title>Data Pengguna</title>
</head>
<body>
    <h1>Daftar Pengguna Sistem Booking Padel</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>Username</th>
            <th>Nama</th>
            <th>Role</th>
        </tr>
        @foreach($users as $u)
        <tr>
            <td>{{ $u['username'] }}</td>
            <td>{{ $u['nama'] }}</td>
            <td>{{ $u['role'] }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
