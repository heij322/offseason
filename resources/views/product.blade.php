@extends('layouts.app')
@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Главная</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}" class="text-decoration-none">Каталог</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-6">
            <div class="card">
                <img src="{{ asset($product->image) }}" class="card-img-top p-4" style="height: 500px; object-fit: contain;" alt="{{ $product->name }}">
            </div>
        </div>

        <div class="col-md-6">
            <h1 class="mb-3">{{ $product->name }}</h1>
            <p class="text-primary fw-bold fs-3 mb-4">{{ number_format($product->cost, 0, ',', ' ') }} ₽</p>

            @if(in_array($product->category_id, [2]))
                <div class="mb-4">
                    <label class="form-label fw-bold">Выберите размер:</label>
                    <div class="btn-group-size">
                        <input type="radio" class="btn-check" name="size" id="size-38" value="38" required>
                        <label class="btn btn-outline-dark" for="size-38">38</label>

                        <input type="radio" class="btn-check" name="size" id="size-39" value="39">
                        <label class="btn btn-outline-dark" for="size-39">39</label>

                        <input type="radio" class="btn-check" name="size" id="size-40" value="40">
                        <label class="btn btn-outline-dark" for="size-40">40</label>

                        <input type="radio" class="btn-check" name="size" id="size-41" value="41">
                        <label class="btn btn-outline-dark" for="size-41">41</label>

                        <input type="radio" class="btn-check" name="size" id="size-42" value="42">
                        <label class="btn btn-outline-dark" for="size-42">42</label>

                        <input type="radio" class="btn-check" name="size" id="size-43" value="43">
                        <label class="btn btn-outline-dark" for="size-43">43</label>

                        <input type="radio" class="btn-check" name="size" id="size-44" value="44">
                        <label class="btn btn-outline-dark" for="size-44">44</label>

                        <input type="radio" class="btn-check" name="size" id="size-45" value="45">
                        <label class="btn btn-outline-dark" for="size-45">45</label>
                    </div>
                    <p class="text-muted small mt-2">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#sizeModal">Таблица размеров</a>
                    </p>
                </div>
            @endif

            <form action="{{ route('cart.add', $product->id_products) }}" method="POST" id="addToCartForm">
                @csrf
                <input type="hidden" name="size" id="selectedSize" value="">
                
                @auth
                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                        Добавить в корзину
                    </button>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mb-3">
                        Войдите для покупки
                    </a>
                @endauth
            </form>

            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="card-title mb-3">ХАРАКТЕРИСТИКИ</h6>
                    <table class="table table-sm">
                        <tr>
                            <td class="text-muted">Артикул:</td>
                            <td><strong>{{ $product->id_products }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Категория:</td>
                            <td>
                                @php
                                    $category = DB::table('category')->where('category_id', $product->category_id)->first();
                                @endphp
                                {{ $category->name ?? 'Без категории' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Наличие:</td>
                            <td><span class="badge bg-success">В наличии</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if(count($related) > 0)
        <div class="mt-5">
            <h3 class="mb-4">ПОХОЖИЕ ТОВАРЫ</h3>
            <div class="row g-4">
                @foreach($related as $r)
                    <div class="col-md-3">
                        <div class="card h-100">
                            <a href="{{ route('product.show', $r->id_products) }}">
                                <img src="{{ asset($r->image) }}" class="card-img-top p-2" style="height: 200px; object-fit: contain;" alt="{{ $r->name }}">
                            </a>
                            <div class="card-body p-3 text-center">
                                <h6 class="card-title small mb-2">{{ Str::limit($r->name, 40) }}</h6>
                                <p class="card-text fw-bold text-primary mb-2">{{ number_format($r->cost, 0, ',', ' ') }} ₽</p>
                                <a href="{{ route('product.show', $r->id_products) }}" class="btn btn-outline-dark btn-sm w-100">Подробнее</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection