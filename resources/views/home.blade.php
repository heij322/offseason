@extends('layouts.app')

@section('content')
<div class="container">


<div id="carouselExampleDark" class="carousel carousel-dark slide col-5 m-auto">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="3" aria-label="Slide 4"></button>
  </div>

    <div class="container">
        <div id="carouselExampleDark" class="carousel carousel-dark slide"> 
            <div class="carousel-inner">
                @foreach($array ?? []   as $a)
                    @if($loop->index==0)
                        <div  class="carousel-item active" data-bs-interval="10000">
                            <img src="../{{$a->image}}" class="d-block w-100" alt="...">
                            <div class="carousel-caption d-none d-md-block"></div>
                        </div>
                    @else
                        <div class="carousel-item" data-bs-interval="2000">
                            <img src="../{{$a->image}}" class="d-block w-100" alt="...">
                            <div class="carousel-caption d-none d-md-block"></div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
        
     <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<div id="abouts" class="container my-5 ">
    <div class="card-shadow p-3 mb-5 bg-white rounded ">
        <div class="card-header text-center fs-4 fw-bold">
            О нас
        </div>
<h1>OFF SEASON</h1>

<p><strong>OFF SEASON</strong> - Баскетбольный магазин для тех, кто играет круглый год.</p>
<p>Кроссовки для зала, удобная форма, мячи, носки, банданы - всё, что нужно для тренировок даже когда сезон закончился. <p>Заказывай онлайн - доставим за 1–3 дня по всей России.</p> Если не подошло - обмен или возврат без лишних вопросов.
Фильтруй по категории или цене - найдёшь за пару кликов. Играй когда хочешь.</p> 
<p><i>OFF SEASON работает 24/7.</i></p>
    </div>
</div>
</div>


@endsection
