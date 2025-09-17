@extends('template')

@section('title')
@endsection

@section('content')
<div class="container">
    <div class="mt-4 p-5 bg-grey text-white rounded">
        <h1>Rik Store</h1>
        <p>Kami dengan bangga mempersembahkan toko kami yang baru saja dibuka! Di sini, Anda akan menemukan berbagai produk berkualitas dengan harga yang terjangkau. Kami berkomitmen untuk memberikan pengalaman belanja yang menyenangkan dan memuaskan bagi setiap pelanggan.
            Kami menyediakan berbagai pilihan baju, tas, dan berbagai aksesoris lainya. yang tentunya telah dipilih dengan cermat agar memenuhi kebutuhan Anda. Dengan pelayanan ramah dan produk terbaik, kami berharap dapat menjadi pilihan utama Anda.
            Jangan lewatkan promo spesial yang hanya berlaku selama periode pembukaan toko ini! Kunjungi kami di Jl. Cendrawasih, Singaparna, Tasikmalaya atau kunjungi juga toko online kami di www.rikstore.com untuk berbelanja dengan mudah.
            Terima kasih atas dukungan dan kepercayaan Anda. Mari berburu barang berkualitas di Rik Store sekarang juga!
        </p>
    </div>

    <div class="mt-3">
        <h3>New Product</h3>
    <div class="d-flex gap-3 grid-3">
        @foreach ($produk as $item)
        <div class="card" style="width:400px">
            <img class="card-img-top" height="450" src="{{ asset('storage/product/'.$item->image) }}"alt="Image produk">
            <div class="card-body">
              {{-- <h4 class="card-title">Rik Store</h4> --}}
              <h3 class="card-title">{{ $item->name }} | {{ $item->category->name }}</h3>
              <p class="card-text">Rp. {{ number_format($item->price, 0, ',', '.') }}</p>
              <a href="/cart/ {{ Crypt::encrypt($item->id) }}" class="btn btn-success">Buy</a>
            </div>
          </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
