@extends('layouts.market')
@section('title', 'cart')
@section('content')
<div class="block">
    <div class="card q">
        <h1 style="margin: 15px auto;">Корзина</h1>
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(count($cart) > 0)
        <ul>
            @foreach($cart as $item)
            <li>{{ $item['name'] }} x {{ $item['quantity'] }} = {{ $item['price'] * $item['quantity'] }} руб.</li>
            @endforeach
        </ul>
        <form action="{{ route('orders.store') }}" method="post">
            @csrf
            <button type="submit" class="butt">Оформить заказ</button>
        </form>
        @else
        <p>Корзина пуста.</p>
        @endif
    </div>
</div>
<div class="container_slider_css">
    <img class="photo_slider_css" src="{{ asset('css/img/2036756.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/90f9d9104dca751a0917ca8f4140a926.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/b8b28275f55084a7fbadf27a87305f86_cp.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/matterhorn-mountain-zermatt-switzerland-thumb.jpg') }}" alt="">
</div>
@endsection