@extends("layouts.layout")

@section("title")Kontakt @endsection
@section("description") This is contant page @endsection
@section("keywords") shop,online,home,best,sellers,contact @endsection
@section("header-title") Kontakt @endsection
@section("header-text") Saznajte više o nama ili nas kontaktirajte @endsection

@section("content")
    <section class="py-5 bg-light">
        <div class="container px-4 px-lg-5">
            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-3">O nama</h2>
                    <p>
                        Dobrodošli u <strong>UkusiSela</strong> – vašu online prodavnicu domaćih proizvoda iz srca Srbije.
                        Naša misija je da vam približimo autentične ukuse sela, ručno pripremljene proizvode i prirodne delicije.
                        Od meda i džemova, preko ajvara i turšija, do tradicionalnih rakija i sireva – sve što nudimo je
                        pažljivo odabrano i proizvedeno bez aditiva.
                    </p>
                    <p>
                        Verujemo u kvalitet, tradiciju i podršku lokalnim proizvođačima. Svaki naš proizvod ima svoju priču,
                        a cilj nam je da sa vama delimo iskustvo pravih domaćih ukusa, bilo da tražite poklon paket ili
                        želite da uživate u svakodnevnim obrocima.
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="{{asset('assets/img/proizvod.jpg')}}" class="img-fluid rounded shadow" alt="Domaći med">
                        </div>
                        <div class="col-6">
                            <img src="{{asset('assets/img/products/ajvar_blagi.jpg')}}" class="img-fluid rounded shadow" alt="Domaći ajvar">
                        </div>
                    </div>
                </div>
            </div>
            <h2 class="my-5 text-center">Kontaktirajte nas</h2>
            <form action="{{route('contact.store')}}" method="POST">
                @csrf
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm border-0 rounded-pill px-4 mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="row justify-content-center mt-5">
                    <div class="col-md-8 col-lg-6">
                            <div class="row g-3">
                                <div class="col-12">
                                    <input type="text" name="name" class="form-control" placeholder="Ime" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="lastname" class="form-control" placeholder="Prezime" required>
                                </div>
                                <div class="col-12">
                                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                                </div>
                                <div class="col-12">
                                    <textarea name="message" rows="5" class="form-control" placeholder="Vaša poruka" required></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button class="btn btn-primary px-4">Pošalji</button>
                                </div>
                            </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
