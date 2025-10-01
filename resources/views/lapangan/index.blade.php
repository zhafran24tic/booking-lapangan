@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Daftar Lapangan</h2>
    <div class="row">
        @foreach($lapangan as $l)
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $l['nama'] }}</h5>
                    <p class="card-text">Harga Sewa: <strong>Rp {{ number_format($l['harga'], 0, ',', '.') }}</strong></p>
                    <a href="#" class="btn btn-primary">Booking Sekarang</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
