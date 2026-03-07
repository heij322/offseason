@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="mb-5">ПРОФИЛЬ</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <!-- Левая колонка - Информация о пользователе -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center p-4">
                    <h4 class="mb-1">{{ Auth::user()->name }}</h4>
                    <p class="text-muted mb-2">{{ Auth::user()->email }}</p>
                    <span class="badge bg-success">Активен</span>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <h6 class="card-title mb-4">СТАТИСТИКА</h6>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Заказов:</span>
                        <span class="fw-bold">{{ DB::table('orders')->where('user_id', Auth::id())->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Всего потрачено:</span>
                        <span class="fw-bold text-primary">{{ number_format(DB::table('orders')->where('user_id', Auth::id())->sum('total_amount'), 0, ',', ' ') }} ₽</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Дата регистрации:</span>
                        <span class="fw-bold">{{ date('d.m.Y', strtotime(Auth::user()->created_at)) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Правая колонка - Формы -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">ЛИЧНАЯ ИНФОРМАЦИЯ</h5>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Имя</label>
                                <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">СМЕНА ПАРОЛЯ</h5>
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Текущий пароль</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Новый пароль</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Подтвердите пароль</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Изменить пароль</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">ПОСЛЕДНИЕ ЗАКАЗЫ</h5>
                        <a href="{{ route('orders') }}" class="btn btn-outline-primary btn-sm">Все заказы</a>
                    </div>
                    @php
                        $recentOrders = DB::table('orders')
                            ->where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->limit(3)
                            ->get();
                    @endphp
                    @if(count($recentOrders) > 0)
                        @foreach($recentOrders as $order)
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0">Заказ #{{ $order->id }}</h6>
                                    <span class="badge 
                                        @if($order->status == 'pending') bg-warning
                                        @elseif($order->status == 'confirmed') bg-success
                                        @elseif($order->status == 'shipped') bg-info
                                        @else bg-secondary
                                        @endif">
                                        @if($order->status == 'pending') В обработке
                                        @elseif($order->status == 'confirmed') Подтвержден
                                        @elseif($order->status == 'shipped') Отправлен
                                        @else Отменен
                                        @endif
                                    </span>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <small class="text-muted">Дата: {{ date('d.m.Y', strtotime($order->created_at)) }}</small>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Сумма: <span class="fw-bold">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</span></small>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Товаров: {{ DB::table('order_items')->where('order_id', $order->id)->sum('quantity') }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center mb-0">У вас пока нет заказов</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection