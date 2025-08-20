@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
@endsection

@section('content')
<div class="thanks-wrapper">
  <div class="thanks-background">Thank you</div>
  
  <div class="thanks-content">
    <h2>お問い合わせありがとうございました</h2>

    <div class="thanks-button">
      <a href="/" class="home-button">HOME</a>
    </div>
  </div>
</div>
@endsection