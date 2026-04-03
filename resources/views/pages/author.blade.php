@extends("layouts.layout")

@section("title")Autor @endsection
@section("description") This is author page @endsection
@section("keywords") shop,online,home,best,sellers,author @endsection
@section("header-title") Autor @endsectionphp
@section("header-text") Autor @endsection

@section("content")
    <section class="min-vh-100 py-5">
        <div class="container px-4 px-lg-5">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 text-center">
                            <h2 class="card-title mb-4">Autor</h2>

                            <img alt="author" src="{{asset("assets/img/autor.JPG")}}" class="img-fluid w-75 rounded shadow-sm mb-4">

                            <div class="mt-2">
                                <h3 class="display-6 fw-bold mb-1">Dušan Vulićević</h3>
                                <p class="fs-4 text-secondary">Indeks: 62/23</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
