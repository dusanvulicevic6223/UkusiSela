@extends('layouts.layout')
@section("title") Korpa @endsection
@section("description") This is cart page of the shop @endsection
@section("keywords") shop,online,home,best,sellers,cart @endsection
@section("header-title") Ukusi Sela @endsection
@section("header-text") Prodavnica širokog asortimana domaćih proizvoda @endsection
@section('content')
    <div class="container d-flex flex-column justify-content-center align-items-center my-5" style="min-height: 80vh;">

        <div class="row g-5 w-100 justify-content-center">
            <div class="col-lg-7">
                <div class="text-center mb-5">
                    <h2 class="fw-bold display-5">Vaša korpa</h2>
                    <p class="text-muted">Pregledajte stavke pre završetka kupovine</p>
                </div>

                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4 p-md-5">
                        @if(isset($cart) && $cart->cartItems && $cart->cartItems->isNotEmpty())
                            @php $totalSum = 0; @endphp

                            @foreach($cart->cartItems as $item)
                                @php
                                    $itemTotal = $item->product->price * $item->quantity;
                                    $totalSum += $itemTotal;
                                @endphp
                                    @include('cart.cart_item',['item'=>$item])
                            @endforeach
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-cart-x text-muted display-1"></i>
                                <h3 class="mt-4 fw-bold">Vaša korpa je prazna</h3>
                                @if(!session()->has('user'))
                                <p>Morate biti prijavljeni da biste dodavali proizvode u korpu</p>
                                <a href="{{ route('login') }}" class="btn btn-dark rounded-pill px-5 mt-3">Ulogujte se</a>

                                @else
                                <a href="{{ route('products') }}" class="btn btn-dark rounded-pill px-5 mt-3">Pogledajte proizvode</a>
                                    @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if(isset($totalSum) && $totalSum > 0)
                @include("cart.cart_checkout");
            @endif
        </div>
    </div>
@endsection
