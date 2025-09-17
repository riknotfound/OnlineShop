@extends('template')
@section('title')
     Produk Detail
@endsection
@section('content')
<div class="container p-5">
    <div class="container row mt-10 border">
        <div class="cool-md-5 d-flex justify-content-end border">
            <img src="{{ asset('storage/product/'.$product->image) }}" style="width: 400px;height: 400px" alt="">
            <div class="col-md-7">
                <h3>{{ $product->name }}</h3>
                <h2>Rp.{{ number_format($product->price, 0, ',', '.') }}</h2>
                <ul class="nav nav-tabs mt-4">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#detail">Detail</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#spesifikasi">Spesifikasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#info">Info Penting</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane container active" id="detail">{{ $product->description }}</div>
                    <div class="tab-pane container fade" id="spesifikasi">{{ $product->description }}</div>
                    <div class="tab-pane container fade" id="info">{{ $product->description }}</div>
                  </div>

                {{-- <div class="tab-content">
                    <div class="tab-pane container active" id="detail">
                        Style: JS0A4QUE <br></br>
                        Fabric: Made In China
                        PRINTS/SOLIDS: 100% Recycled 600 Denier Polyester Main Body Fabric
                        SUPERBREAK PLUS: A Variety of Fabrics
                        Weight: 14 oz / 0.4 kg
                        Dimensions: 16.5" x 12.5" x 5.5" / 42 x 32 x 13 cm
                        Laptop Dimensions: 16" x 12.5" / 40 x 32 cm
                        Capacity: 1587 cu in / 26 L
                    </div>
                    <div class="tab-pane container fade" id="spesifikasi">...</div>
                    <div class="tab-pane container fade" id="info">...</div> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
