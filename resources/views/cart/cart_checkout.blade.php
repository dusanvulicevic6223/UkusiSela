<div class="col-lg-4">
    <div class="card border-0 shadow-lg rounded-4 bg-white p-2 h-100">
        <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div>
                <h4 class="fw-bold mb-4">Plaćanje</h4>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Ukupno proizvodi:</span>
                    <span class=" total fw-medium">{{ number_format($totalSum, 0, ',', '.') }} RSD</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Dostava:</span>
                    <span class="text-success fw-medium">Besplatna</span>
                </div>
                <hr class="my-4">
                <div class="d-flex justify-content-between mb-4">
                    <span class="h5 fw-bold">Za uplatu:</span>
                    <span class=" total h5 fw-bold text-primary">{{ number_format($totalSum, 0, ',', '.') }} RSD</span>
                </div>
            </div>

            <div class="d-grid gap-3 mt-4">
                <form method="POST" action="{{route('order.checkout')}}" class="w-100">
                    @csrf
                    <button class="btn btn-primary w-100 rounded-pill shadow-lg border-0" style="padding: 1.25rem 2rem; font-size: 1.25rem">
                        PORUČI
                    </button>
                </form>

                <div class="text-center">
                    <a href="{{route('products')}}" class="btn btn-link btn-sm text-decoration-none text-muted hover-opacity">
                        <i class="bi bi-arrow-left small"></i> Nastavi kupovinu
                    </a>
                </div>
            </div>
        </div>
        <div class="container mt-3">
            {{-- Greška (Error) --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-pill px-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Uspeh (Success) --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-pill px-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    </div>
</div>
