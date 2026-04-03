@extends("layouts.layout")

@section("title") Početna @endsection
@section("description") This is main page of the shop @endsection
@section("keywords") shop,online,home,best,sellers @endsection
@section("header-title") Ukusi Sela @endsection
@section("header-text") Prodavnica širokog asortimana domaćih proizvoda @endsection
@section("content")
<section class="py-5">
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-pill px-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div class="fw-bold">
                        {{ session('success') }}
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
    <div class="container px-4 px-lg-5 mt-5">
        <h2 class="mb-4 text-center">Novo u ponudi</h2>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-2 row-cols-xl-4 justify-content-center mb-5 g-4">
            @foreach($data['newArrivals'] as $p)
                @include('partials.product', ['p' => $p])
            @endforeach
        </div>

        <h2 class="mb-4 text-center">Preporuceni proizvodi</h2>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-2 row-cols-xl-4 justify-content-center mb-5 g-4">
            @foreach($data['RecommendedProducts'] as $p)
                @include('partials.product', ['p' => $p])
            @endforeach
        </div>

        <h2 class="mb-4 text-center">Najkvalitetniji med</h2>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-2 row-cols-xl-4 justify-content-center mb-5 g-4">
            @foreach($data['Honey'] as $p)
                @include('partials.product', ['p' => $p])
            @endforeach
        </div>

        <div class="d-flex justify-content-center my-3">
            <a href="{{route('products')}}" class="btn btn-lg btn-dark">Pogledaj sve proizvode</a>
        </div>
    </div>
</section>
@include("cart.cart_add_item");
@endsection
