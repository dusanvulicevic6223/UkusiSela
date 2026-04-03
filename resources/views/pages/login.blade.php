@extends("layouts.layout")

@section("title") Prijava @endsection
@section("description") This is login page @endsection
@section("keywords") shop,online,home,best,sellers,login @endsection
@section("content")
    <section class="min-vh-100 py-5">
        <div class="container px-4 px-lg-5">
                <div class="container px-4 px-lg-5">
                    <div class="row justify-content-center">
                        <div class="col-md-6 col-lg-5">
                            <div class="card shadow-sm border-0">
                                <div class="card-body p-4">
                                    <h3 class="card-title text-center mb-4">Prijava</h3>

                                    <form method="POST" action="{{route('login')}}">
                                        @csrf

                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email adresa</label>
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required
                                                   placeholder="Unesite email">
                                        </div>

                                        <div class="mb-3">
                                            <label for="password" class="form-label">Lozinka</label>
                                            <input type="password" class="form-control" id="password" name="password" required
                                                   placeholder="Unesite lozinku">
                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-dark">Prijavi se</button>
                                        </div>
                                    </form>

                                    <div class="mt-3 text-center">
                                        <a href="{{route('registerPage')}}">Nemate nalog? Registrujte se</a>
                                    </div>
                                    @if ($errors->any())
                                        <div class="alert alert-danger shadow-sm border-0 rounded-4 px-4 mb-4">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                                <strong class="text-danger">Pojavile su se greške:</strong>
                                            </div>
                                            <ul class="mb-0 small">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    @if (session('error'))
                                        <div class="my-2 alert alert-danger">
                                            <p>{{session('error')}}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </section>

@endsection
