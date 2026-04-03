@extends('layouts.layout')
@section("title") Profil @endsection
@section("description") This is profile page of the shop @endsection
@section("keywords") shop,online,home,best,sellers,profile @endsection
@section("header-title") Ukusi Sela @endsection
@section("header-text") Prodavnica širokog asortimana domaćih proizvoda @endsection
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-secondary text-white py-3">
                        <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Moj Profil</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">Ime</label>
                                    <input type="text" class="form-control bg-light" value="{{$user->name}}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">Prezime</label>
                                    <input type="text" class="form-control bg-light" value="{{$user->lastname}}" readonly>
                                </div>

                                <div class="col-12">
                                    <label class="form-label text-muted small">Email adresa</label>
                                    <input type="email" class="form-control bg-light" value="{{$user->email}}" readonly>
                                    <div class="form-text">Email adresa se ne može menjati.</div>
                                </div>

                                <hr class="my-4">
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label fw-bold">Broj telefona</label>
                                        <input type="text" class="form-control" id="phone" name="phone" value="{{$user->phone}}">
                                    </div>

                                    <div class="col-12">
                                        <label for="address" class="form-label fw-bold">Adresa stanovanja</label>
                                        <input type="text" class="form-control" id="address" name="address" value="{{$user->address}}">
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-success px-4">
                                            <i class="bi bi-check2-circle me-1"></i> Sačuvaj izmene
                                        </button>
                                    </div>
                            </div>
                        </form>
                    </div>
                </div>
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card border-danger mt-5 bg-light">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-danger mb-1 fw-bold">Obriši nalog</h6>
                            <p class="small text-muted mb-0">Jednom obrisan nalog se ne može vratiti. Svi podaci će biti trajno uklonjeni.</p>
                        </div>
                        <form method="POST" action="{{route('profile.delete')}}">
                            @csrf
                            @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" >
                                    Obriši profil
                                </button>
                        </form>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteProfileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Da li ste sigurni?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="bi bi-exclamation-triangle text-danger display-4"></i>
                    <p class="mt-3">Ova akcija je nepovratna. Vaš profil i sve porudžbine će biti obrisani.</p>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Odustani</button>
                    <form action="/profile/delete" method="POST">
                        <button type="submit" class="btn btn-danger px-4">Potvrdi brisanje</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
