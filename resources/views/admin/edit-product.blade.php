@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h4 class="mb-0">Редактировать товар</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.product.update', $product->id_products) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Название</label>
                            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Цена</label>
                            <input type="number" name="cost" class="form-control" value="{{ $product->cost }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Категория</label>
                            <select name="category_id" class="form-select">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->category_id }}" {{ $product->category_id == $cat->category_id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Текущее фото</label><br>
                            <img src="{{ asset($product->image) }}" width="150" class="mb-2">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Новое фото (оставьте пустым, если не меняете)</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-lg me-2"></i>Обновить
                        </button>
                        <a href="{{ route('admin') }}" class="btn btn-secondary">
                            <i class="bi bi-x-lg me-2"></i>Отмена
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection