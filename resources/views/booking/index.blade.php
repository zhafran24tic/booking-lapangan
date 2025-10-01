@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Data Booking</h2>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $b)
                    <tr>
                        <td>{{ $b['id'] }}</td>
                        <td>{{ $b['nama'] }}</td>
                        <td>{{ $b['lapangan'] }}</td>
                        <td>{{ $b['tanggal'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
