@extends("layouts.layout")
@section("title") Registracija @endsection
@section("description") This is register page @endsection
@section("keywords") shop,online,home,best,sellers,register @endsection
@section("content")
    <section class="py-5">
        <div class="container px-4 px-lg-5">
            <div class="container px-4 px-lg-5">
                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-5">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <h3 class="card-title text-center mb-4">Registracija</h3>

                                <form method="POST" action="{{route('register')}}">
                                    @csrf

                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Ime</label>
                                        <input type="text" class="form-control" id="name" name="name" required placeholder="Unesite ime">
                                    </div>


                                    <div class="mb-3">
                                        <label for="lastname" class="form-label">Prezime</label>
                                        <input type="text" class="form-control" id="lastname" name="lastname" required placeholder="Unesite prezime">
                                    </div>

                                    <div class="mb-3">
                                        <label for="lastname" class="form-label">Adresa</label>
                                        <input type="text" class="form-control" id="address" name="address" required placeholder="Unesite adresu">
                                    </div>


                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Broj telefona</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required placeholder="Unesite broj telefona">
                                    </div>


                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email adresa</label>
                                        <input type="email" class="form-control" id="email" name="email" required placeholder="Unesite email">
                                    </div>


                                    <div class="mb-3">
                                        <label for="password" class="form-label">Lozinka</label>
                                        <input type="password" class="form-control" id="password" name="password" required placeholder="Unesite lozinku">
                                    </div>


                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label">Potvrda lozinke</label>
                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Potvrdite lozinku">
                                    </div>


                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-dark">Registrujte se</button>
                                    </div>
                                </form>

                                <div class="mt-3 text-center">
                                    <a href="{{route('loginPage')}}">Vec imate nalog? Ulogujte se</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
