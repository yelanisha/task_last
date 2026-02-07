@extends('layouts.market')
@section('title', 'create')
@section('content')
<form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data" class="addpost">
    @csrf
    <input hidden value="{{ auth()->user()->id }}" name="user_id">
    <input type="file" name="image">
    <input type="text" name="name" placeholder="name" class="inp"> 
    <input type="text"name="description" placeholder="description" class="inp">
    <input type="number" name="price" placeholder="price" class="inp">
    <button type="submit" class="butt">create</button>
</form>

<div class="container_slider_css">
    <img class="photo_slider_css" src="{{ asset('css/img/2036756.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/90f9d9104dca751a0917ca8f4140a926.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/b8b28275f55084a7fbadf27a87305f86_cp.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/matterhorn-mountain-zermatt-switzerland-thumb.jpg') }}" alt="">
</div>
@endsection