@extends('template')
@section('content')
@php
    $total = 0;
@endphp
@foreach ($cart as $item)
@php
    $total = $total + ($item->price * $item->qty);
@endphp
@endforeach
<div class="container mt-10 d-flex">
    <div class="col"></div>
    <div class="col-sm-3"></div>
    <div class="col-sm-6">
        <div class="container p-5 border">
            <h4 style="text-align: center">Konfirmasi Pembayaran</h4><p></p>
            <h5>Pebayaran yang aman</h5>
            <div class="container" style="height: 48px"></div>
            <h5>Details</h5>
            <div class="container" style="height: 24px"></div>

            <div class="cotainer justify-content-between d-flex">
                <p style="font-size: 18px">Id Pesanan</p>
                <p style="font-size: 18px">{{ $data->id }}</p>
            </div>

            <div class="cotainer justify-content-between d-flex">
                <p style="font-size: 18px">Nama pembeli</p>
                <p style="font-size: 18px">{{ $data->member->name }}</p>
            </div>

            <div class="cotainer justify-content-between d-flex">
                <p style="font-size: 18px">Email Pembeli</p>
                <p style="font-size: 18px">{{ $data->email }}</p>
            </div>

            <div class="cotainer justify-content-between d-flex">
                <p style="font-size: 18px">Total Pembayaran</p>
                <p style="font-size: 18px">{{ $total }}</p>
            </div>

            <div class="container" style="height: 24px;"></div>

            <div class="cotainer">
                <h3 style="font-size: 18px">Pilih metode pembayaran</h3>
                <form action="" method="post" enctype="multipart/form-data">
                    <input type="file" name="" id="">
                </form>
            </div>

            <div class="container" style="height: 24px;"></div>

            <div class="cotainer justify-content-between d-flex">
                <a href="{{ route('balikcart') }}" class="btn btn-danger">Batal</a>
                <a href=" " class="btn btn-info">Konfirmasi Pembayaran</a>
            </div>

        </div>
    </div>
    <div class="col-sm-3"></div>
</div>
@endsection
