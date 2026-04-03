@extends("layouts.layout")

@section("title") {{$product->name}} @endsection
@section("description") This is product page of the shop @endsection
@section("keywords") shop,online,home,best,sellers,{{$product->name}} @endsection
@section("header-title") Ukusi Sela @endsection
@section("header-text") Prodavnica širokog asortimana domaćih proizvoda @endsection
@section("content")
        <section class="py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="row gx-4 gx-lg-5 align-items-center">
                    <div class="col-md-6"><img class="card-img-top mb-5 mb-md-0 " style="height: 450px; width: 100%;" src="{{asset('/assets/img/products/' . $product->image) }}" alt="proizvod" /></div>
                    <div class="col-md-6">
                        <h1 class="display-5 fw-bolder">{{$product->name}}</h1>
                        <div class="fs-5 mb-5">
                            <span>{{$product->price}} RSD</span>
                            <p>Kategorija: {{ $category->name }}</p>
                        </div>
                        <p class="lead">{{$product->description}}</p>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <button id="{{$product->id}}" class="add-to-cart btn btn-outline-dark flex-shrink-0">
                                <i class="bi-cart-fill me-1"></i>
                                Dodaj u korpu
                            </button>
                        </div>
                    </div>
                </div>
                <div class="container px-4 px-lg-5 mt-5">
                    <h2 class="mb-4 text-center">Slični proizvodi</h2>
                    <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-2 row-cols-xl-4 justify-content-center mb-5">
                        @foreach($relatedProducts as $p)
                            @include('partials.product', ['p' => $p])
                        @endforeach
                    </div>
                </div>
        </section>
        @include("cart.cart_add_item");
@endsection
