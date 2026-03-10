@extends('layouts.app')
@section('content')
<div class="container mb-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-primary text-white py-2 text-center">
                    <h3 class="mb-0 fs-5 fw-bold">Фильтр</h3>
                </div>
                
                <div class="card-body py-3 px-3">
                    <form method="get" action="{{ route('catalog') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="filtr" class="form-label fw-bold small">Упорядочить</label>
                            <select class="form-select form-select-sm" id="filtr" name="filtr">
                                <option value="nameFiltr">По наименованию</option>
                                <option value="costFiltr">По цене</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="category_id" class="form-label fw-bold small">Категории</label>
                            <select class="form-select form-select-sm" id="category_id" name="category_id">
                                <option value="all">Все категории</option>
                                @foreach($categories as $a)
                                    <option value="{{ $a->category_id }}">{{ $a->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-filter me-2"></i>Применить
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center g-4">
        @foreach($array as $a)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset($a->image) }}" class="card-img-top p-2" style="height: 200px; object-fit: contain;" alt="{{ $a->name }}">
                    <div class="card-body p-3 text-center">
                        <h6 class="card-title small mb-2">{{ $a->name }}</h6>
                        <p class="card-text fw-bold text-primary mb-2">{{ $a->cost }} ₽</p>
                        
                        <form action="{{ route('cart.add', $a->id_products) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100">В корзину</button>
                        </form>
                        
                        <a href="{{ route('product.show', $a->id_products) }}" class="btn btn-outline-dark w-100">Подробнее</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection