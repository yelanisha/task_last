@extends('layouts.market')
@section('title', 'Catalog')
@section('content')
@if (auth()->check())
@if (auth()->user()->role_id == '0')
@foreach ($products as $product)
<div class="block">
    <div class="card q">
        <div class="img">
            <img src="{{ asset('/storage/' . $product->image) }}" alt="" width="300px" height="300px">
        </div>
        <h1 style="margin: 15px auto;">{{$product->name}}</h1>
        <h1 style="margin: 15px auto;" class="more">{{$product->description}}</h1>
        <h1 style="margin: 15px auto;">{{$product->price}} руб.</h1>
        <form action="{{ route('cart.update') }}" class="form_margin" method="POST">
            @csrf
            @method('PUT')
            <input hidden value="{{ $product->id }}" name="product_id">
            <button type="submit" class="butt">Add to cart</button>
        </form>
    </div>
</div>
@endforeach
@else
@foreach ($products as $product)
<div class="block">
    <div class="card q">
        <div class="img">
            <img src="{{ asset('/storage/' . $product->image) }}" alt="" width="300px" height="300px">
        </div>
        <h1 style="margin: 15px auto;">{{$product->name}}</h1>
        <h1 style="margin: 15px auto;" class="more">{{$product->description}}</h1>
        <h1 style="margin: 15px auto;">{{$product->price}} руб.</h1>
        <form action="{{ route('cart.update') }}" class="form_margin" method="POST">
            @csrf
            @method('PUT')
            <input hidden value="{{ $product->id }}" name="product_id">
            <button type="submit" class="butt">Add to cart</button>
        </form>
    </div>
</div>
@endforeach
@endif
@else
@foreach ($products as $product)
<div class="block">
    <div class="card q">
        <div class="img">
            <img src="{{ asset('/storage/' . $product->image) }}" alt="" width="300px" height="300px">
        </div>
        <h1 style="margin: 15px auto;">{{$product->name}}</h1>
        <h1 style="margin: 15px auto;" class="more">{{$product->description}}</h1>
        <h1 style="margin: 15px auto;">{{$product->price}} руб.</h1>
        <h1 style="margin: 15px auto;">Зарегистрируйтесь, чтобы оформить заказ!</h1>
    </div>
</div>
@endforeach
@endif
<div class="container_slider_css">
    <img class="photo_slider_css" src="{{ asset('css/img/2036756.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/90f9d9104dca751a0917ca8f4140a926.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/b8b28275f55084a7fbadf27a87305f86_cp.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/matterhorn-mountain-zermatt-switzerland-thumb.jpg') }}" alt="">
</div>
@endsection