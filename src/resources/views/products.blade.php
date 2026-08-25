@extends('layouts.common')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<div class="works-container">

  <h1 class="section-title">WORKS（作品紹介）</h1>

  <div class="works-list">
    <article class="work-card">
      <div class="screenshots-scroll-container">
        <div class="screenshots-track">
          <div class="screenshot-item">
            <img src="{{ asset('images/screen1.png') }}" alt="従業員打刻画面">
            <span class="caption">従業員打刻画面</span>
          </div>
          <div class="screenshot-item">
            <img src="{{ asset('images/screen2.png') }}" alt="QRコード打刻画面">
            <span class="caption">QRコード打刻画面</span>
          </div>
          <div class="screenshot-item">
            <img src="{{ asset('images/screen3.png') }}" alt="打刻完了画面">
            <span class="caption">打刻完了画面</span>
          </div>
          <div class="screenshot-item large">
            <img src="{{ asset('images/screen4.png') }}" alt="管理者集計画面">
            <span class="caption">管理者集計画面</span>
          </div>
          <div class="screenshot-item">
            <img src="{{ asset('images/screen5.png') }}" alt="管理カレンダー">
            <span class="caption">管理カレンダー</span>
          </div>
        </div>
      </div>

      <div class="work-info">
        <h2 class="work-title">勤怠管理システム</h2>
        <p class="work-catchphrase">中小店舗向け、QRコード打刻・パッケージ化対応。</p>
        <p class="work-description">
          従業員の勤怠情報を管理するためのウェブアプリケーションです。<br>
          特徴：QRコード連携、権限別画面、デモデータ自動リセット運用
        </p>

        <div class="work-buttons">
          <a href="#" class="btn btn-primary" target="_blank" rel="noopener">デモ環境を試す（管理者）</a>
          <a href="#" class="btn btn-outline" target="_blank" rel="noopener">デモ環境を試す（従業員）</a>
        </div>
      </div>
    </article>
  </div>

  <div class="back-link">
    <a href="{{ route('top') }}">← トップページへ戻る</a>
  </div>

</div>
@endsection