@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="mb-4">Админ панель</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Добавление товара -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Добавить товар</h5>
            <form method="post" action="{{ route('admin.product.add') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Название товара" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <input type="number" name="cost" class="form-control" placeholder="Цена" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category_id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary w-100">Добавить</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Товары -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Все товары</h5>
            <div class="row">
                @foreach($products as $p)
                <div class="col-md-3 mb-3">
                    <div class="card">
                        <img src="{{ asset($p->image) }}" class="card-img-top" style="height: 180px; object-fit: contain; padding: 15px;">
                        <div class="card-body">
                            <h6 class="card-title small mb-2">{{ Str::limit($p->name, 35) }}</h6>
                            <p class="card-text fw-bold text-primary mb-2">{{ number_format($p->cost, 0, ',', ' ') }} ₽</p>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.product.edit', $p->id_products) }}" class="btn btn-warning btn-sm flex-fill">РЕД</a>
                                <form action="{{ route('admin.product.delete', $p->id_products) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm w-100" onclick="return confirm('Удалить?')">УДЛ</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Категории -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title mb-3">Добавить категорию</h6>
                    <form method="post" action="{{ route('addCategory') }}">
                        @csrf
                        <input type="text" name="nameCategory" class="form-control mb-2" placeholder="Название" required>
                        <button type="submit" class="btn btn-success w-100">Добавить</button>
                    </form>
                    @if(session('messageAddCategory'))
                        <p class="text-success mt-2 mb-0 small">{{ session('messageAddCategory') }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title mb-3">Удалить категорию</h6>
                    <form method="post" action="{{ route('dellCategory') }}">
                        @csrf
                        @method('DELETE')
                        <select name="category_id" class="form-select mb-2">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category_id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Удалить?')">Удалить</button>
                    </form>
                    @if(session('messageDellCategory'))
                        <p class="text-warning mt-2 mb-0 small">{{ session('messageDellCategory') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Список категорий -->
    <div class="card">
        <div class="card-body">
            <h6 class="card-title mb-3">Категории</h6>
            <div class="row">
                @foreach($categories as $cat)
                <div class="col-md-4 mb-2">
                    <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                        <span>{{ $cat->name }}</span>
                        <small class="text-muted">{{ DB::table('catalog')->where('category_id', $cat->category_id)->count() }} тов.</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection