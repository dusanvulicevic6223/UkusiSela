@php
    $navItems = [
        ['name' => 'Početna', 'route' => 'home'],
        ['name' => 'Proizvodi', 'route' => 'products'],
        ['name' => 'Kontakt', 'route' => 'contact'],
        ['name' => 'Autor', 'route' => 'author'],
    ];
@endphp
<nav id="top" class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container px-4 px-lg-5 position-relative d-flex align-items-center">
        <div class="collapse navbar-collapse px-4 px-lg-5" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                @foreach($navItems as $item)
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is($item['route']) ? 'active fw-bold' : '' }}"
                           href="{{ route($item['route']) }}">
                            {{ $item['name'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <button class="navbar-toggler me-2" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand position-absolute start-50 translate-middle-x m-0 d-none d-md-block"
           href="{{route('home')}}">UkusiSela</a>
        <div class="ms-auto d-flex gap-3 align-items-center">
            @if(session()->has('user'))
                <a href="{{route('profile')}}" class="d-inline-flex align-items-center text-decoration-none text-dark">
                    <i class="bi bi-person-circle" style="font-size: 2rem;"></i>
                </a>
            <form method="POST" action="{{route('logout')}}">
                @csrf
                <button type="submit" class="btn btn-danger" href="{{route('logout')}}">Odjava</button>
            </form>
            @else
                <a class="btn btn-dark" href="{{route('loginPage')}}">Prijava</a>
            @endif
                <a href="{{ route('cart') }}" class="btn btn-outline-primary">
                    <i class="bi-cart-fill me-1"></i>
                    Korpa
                </a>
        </div>
    </div>
</nav>
