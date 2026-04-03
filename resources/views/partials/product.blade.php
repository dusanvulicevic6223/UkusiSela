<div class="card h-100 d-flex flex-column shadow-sm position-relative p-1">

    <a href="{{ route('product', ['id' => $p->id]) }}" class="text-decoration-none text-dark flex-grow-1">
        <img class="card-img-top" style="height: 250px; object-fit: cover;" src="{{ asset('/assets/img/products/' . $p->image) }}" alt="{{ $p->name }}" />


        <div class="card-body p-4 d-flex flex-column">
            <div class="text-center">
                <h5 class="fw-bolder">{{ $p->name }}</h5>
                <p class="text-muted small">{{ $p->price }} RSD</p>
            </div>
            <p class="card-text text-secondary small mb-auto text-truncate" style="max-width: 100%;">
                {{ $p->description }}
            </p>
        </div>
    </a>

    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
        <div class="text-center">
            <button id="{{$p->id}}" class="add-to-cart btn btn-primary w-100 rounded-pill py-2">
                Dodaj u korpu
            </button>
        </div>
    </div>
</div>
