@php $itemTotal = $item->product->price * $item->quantity; @endphp

<div class="row mb-4 d-flex align-items-center border-bottom pb-4 quantity-container"
     data-price="{{ $item->product->price }}"
     data-item="{{$item->product->id}}">

    <div class="col-4 col-md-2 mb-3 mb-md-0">
        <img src="{{ asset('/assets/img/products/' . $item->product->image) }}"
             class="img-fluid rounded-3 shadow-sm" alt="{{ $item->product->name }}">
    </div>

    <div class="col-8 col-md-4">
        <a class="text-decoration-none" href="{{ route('product', ['id' => $item->product->id]) }}">
            <h6 class="text-black mb-1 fw-bold">{{ $item->product->name }}</h6>
        </a>
        <p class="small text-muted mb-0">{{ number_format($item->product->price, 0, ',', '.') }} RSD</p>
    </div>

    <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mt-3 mt-md-0">
        <div class="input-group input-group-sm border rounded-pill overflow-hidden" style="max-width: 100px;">
            <button class="btn btn-light border-0 btn-minus">-</button>
            <input type="text" class="form-control border-0 text-center bg-white qty-input"
                   value="{{ $item->quantity }}" readonly>
            <button class="btn btn-light border-0 btn-plus">+</button>
        </div>
    </div>

    <div class="col-6 col-md-3 text-end mt-3 mt-md-0">
        <span class="fw-bold d-block item-total">{{ number_format($itemTotal, 0, ',', '.') }} RSD</span>
        <form action="{{ route('cart.delete', ['id' => $item->id]) }}" method="post" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm text-danger p-0 mt-1">Ukloni</button>
        </form>
    </div>
</div>
