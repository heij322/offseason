@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="mb-4">КОРЗИНА</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(isset($products) && count($products) > 0)
        <div class="card mb-4">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Фото</th>
                            <th>Название</th>
                            <th>Цена</th>
                            <th>Размер</th>
                            <th>Кол-во</th>
                            <th>Сумма</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $p)
                            <tr>
                                <td><img src="{{ asset($p->image) }}" width="80"></td>
                                <td>{{ $p->name }}</td>
                                <td>{{ number_format($p->cost, 0, ',', ' ') }} ₽</td>
                                <td>
                                    @if($p->size)
                                        <span class="badge bg-secondary">{{ $p->size }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $p->quantity }}</td>
                                <td>{{ number_format($p->subtotal, 0, ',', ' ') }} ₽</td>
                                <td>
                                    <form action="{{ route('cart.remove', $p->product_id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="text-end">
                    <h4 class="mb-3">Итого: {{ number_format($total, 0, ',', ' ') }} ₽</h4>
                    @auth
                        <a href="{{ route('checkout') }}" class="btn btn-success btn-lg">ОФОРМИТЬ ЗАКАЗ</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Войдите для оформления</a>
                    @endauth
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <h5>Корзина пуста</h5>
                <a href="{{ route('catalog') }}" class="btn btn-primary mt-3">Перейти в каталог</a>
            </div>
        </div>
    @endif
</div>
@endsection