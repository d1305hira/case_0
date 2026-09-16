@extends('layouts.common')

@section('css')
  @vite(['resources/css/contactComp.css'])
@endsection

@section('content')
<div class="page-content">
  <div class="complete-card">
    <div class="check-icon">✓</div>
    <h1>お問い合わせ完了</h1>
    <p>お問い合わせいただき、誠にありがとうございます。<br>送信いただいた内容を確認のうえ、改めてご連絡いたします。</p>
    <div class="home-btn-wrapper">
      <a href="{{ route('top') }}" class="home-btn">トップページへ戻る</a>
    </div>
  </div>
</div>
@endsection