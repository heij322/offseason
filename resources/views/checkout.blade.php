@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="mb-5">ОФОРМЛЕНИЕ ЗАКАЗА</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <!-- Форма данных -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">ДАННЫЕ ПОКУПАТЕЛЯ</h5>
                    <form action="{{ route('checkout.place') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Имя *</label>
                            <input type="text" name="customer_name" class="form-control" value="{{ Auth::user()->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email *</label>
                            <input type="email" name="customer_email" class="form-control" value="{{ Auth::user()->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Телефон *</label>
                            <input type="tel" name="customer_phone" class="form-control" placeholder="+7 (___) ___-__-__" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Адрес доставки *</label>
                            <textarea name="customer_address" class="form-control" rows="3" placeholder="Город, улица, дом, квартира" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg">ОФОРМИТЬ ЗАКАЗ</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Состав заказа -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">ВАШ ЗАКАЗ</h5>
                    @foreach($products as $p)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <h6 class="mb-1">{{ $p->name }}</h6>
                                <small class="text-muted">{{ $p->quantity }} шт. × {{ number_format($p->cost, 0, ',', ' ') }} ₽</small>
                            </div>
                            <span class="fw-bold">{{ number_format($p->subtotal, 0, ',', ' ') }} ₽</span>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <h5 class="mb-0">Итого:</h5>
                        <h4 class="text-primary mb-0">{{ number_format($total, 0, ',', ' ') }} ₽</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection