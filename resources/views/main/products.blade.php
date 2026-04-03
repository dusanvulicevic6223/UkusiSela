
@extends("layouts.layout")
@section("title") Svi Proizvodi @endsection
@section("description") This is products page of the shop @endsection
@section("keywords") shop,online,home,best,sellers @endsection
@section("header-title") Svi proizvodi @endsection
@section("header-text") Izaberite proizvode iz našeg širokog asortimana @endsection
@section("content")
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
                <div class="row">

                    <div class="col-md-3 my-4">
                        <h5 class="mb-3">Kategorije</h5>
                    <form method="GET" action="{{route('products')}}" autocomplete="off" id="filterForm">

                            @foreach($data['categories'] as $category)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox"
                                           name="categories[]"
                                           value="{{$category->id}}"
                                           id="{{$category->id}}"
                                           @if(is_array(request('categories')) && in_array($category->id, request('categories'))) checked @endif
                                            />
                                    <label class="form-check-label" for="{{$category->name}}">{{$category->name}}</label>
                                </div>
                            @endforeach

                            <h5 class="mt-4 mb-2">Cena</h5>
                            <input type="number" name="price_min" min="0" class="form-control mb-2" placeholder="Min"
                                   value="{{ request('price_min') }}">
                            <input type="number" name="price_max" min="0" class="form-control mb-3" placeholder="Max"
                                   value="{{ request('price_max') }}">

                            <button type="submit" class="btn btn-dark w-100 my-2">Filtriraj</button>
                                @if(request()->anyFilled(['categories', 'price_min', 'price_max', 'sort']))
                                    <a href="{{ route('products') }}" type="reset" class="btn btn-outline-danger w-100 mt-2">
                                        Poništi filtere ✕
                                    </a>
                                @endif
                    </form>
                    </div>
                    <div class="col-md-9">
                        <div class="d-flex justify-content-between align-items-center mb-4 gap-2">
                            <div class="input-group flex-grow-1">
                                <input type="text"
                                       name="search"
                                       id="searchInput"
                                       class="form-control"
                                       placeholder="Pretraži..."
                                       value="{{ request('search') }}"
                                       form="filterForm"
                                       autocomplete="off">

                                <button class="serach btn btn-outline-secondary" type="button" id="clearSearch">
                                    ✕
                                </button>

                                <button class="serach btn btn-dark" type="button" id="searchBtn">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>

                            <select id="sortSelect" name="sort" class="form-select w-auto" form="filterForm">
                                <option value="default" {{ request('sort') == 'default' ? 'selected' : '' }}>Podrazumevano</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Cena ↑</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Cena ↓</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Naziv A-Z</option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Naziv Z-A</option>
                            </select>
                        </div>

                        <div id="productsMenu" class="row row-cols-1 row-cols-md-3 g-4">
                            @include('partials.products_list', ['products' => $data['products']])
                        </div>
                    </div>
                </div>
            </div>
    </section>
    @include("cart.cart_add_item");
@endsection
