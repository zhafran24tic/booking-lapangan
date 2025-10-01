<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); width: 400px; margin: auto; }
        h2 { margin-top: 0; }
        ul { padding-left: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>{{ $name }}</h2>
        <p><b>Umur:</b> {{ $my_age }} tahun</p>
        <p><b>Semester:</b> {{ $current_semester }}</p>
        <p><b>Info Semester:</b> {{ $semester_info }}</p>
        <p><b>Tanggal Harus Wisuda:</b> {{ $tgl_harus_wisuda }}</p>
        <p><b>Sisa Waktu Belajar:</b> {{ $time_to_study_left }}</p>
        <p><b>Hobi:</b></p>
        <ul>
            @foreach($hobbies as $hobi)
                <li>{{ $hobi }}</li>
            @endforeach
        </ul>
        <p><b>Cita-cita:</b> {{ $future_goal }}</p>
    </div>
</body>
</html>
