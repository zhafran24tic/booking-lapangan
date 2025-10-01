<!DOCTYPE html>
<html>
<head>
    <title>Detail Pengguna</title>
</head>
<body>
    @if($username)
        <h1>Anda mengakses pengguna {{ $username }}</h1>
    @else
        <h1>Masukkan nama pengguna!</h1>
    @endif
</body>
</html>
