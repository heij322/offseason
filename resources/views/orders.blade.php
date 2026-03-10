@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="mb-5">МОИ ЗАКАЗЫ</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($orders) > 0)
        @foreach($orders as $order)
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Заказ #{{ $order->id }}</h5>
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
                    <p class="text-muted mb-3">{{ date('d.m.Y H:i', strtotime($order->created_at)) }}</p>
                    
                    <div class="mb-3">
                        <strong>Адрес:</strong> {{ $order->customer_address }}<br>
                        <strong>Телефон:</strong> {{ $order->customer_phone }}
                    </div>

                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Размер</th>
                                <th>Кол-во</th>
                                <th>Цена</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>
                                        @if($item->size)
                                            <span class="badge bg-secondary">{{ $item->size }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->price, 0, ',', ' ') }} ₽</td>
                                    <td>{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Итого:</th>
                                <th>{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</th>
                            </tr>
                        </tfoot>
                </table>
                </div>
            </div>
        @endforeach
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <h5>У вас пока нет заказов</h5>
                <a href="{{ route('catalog') }}" class="btn btn-primary mt-3">Перейти в каталог</a>
            </div>
        </div>
    @endif
</div>
@endsection