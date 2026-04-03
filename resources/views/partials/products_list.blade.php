@if(count($data['products'])>0)
@foreach ($data['products'] as $p)
    @include('partials.product', ['p' => $p])
@endforeach
@else
    <div class="col-12 text-center my-5">
        <h3 class="text-muted">Nema proizvoda</h3>
    </div>
@endif
