@extends('layouts.common')

@section('css')
  @vite(['resources/css/products.css'])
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
            <img src="{{ asset('images/screen2.png') }}" alt="申請画面">
            <span class="caption">申請画面</span>
          </div>
          <div class="screenshot-item">
            <img src="{{ asset('images/screen3.png') }}" alt="管理者集計画面">
            <span class="caption">管理者集計画面</span>
          </div>
          <div class="screenshot-item">
            <img src="{{ asset('images/screen4.png') }}" alt="管理カレンダー">
            <span class="caption">勤務計画編集画面</span>
          </div>
        </div>
        <dialog id="imageModal" class="image-modal" onclick="this.close()">
          <img id="modalImage" src="" alt="拡大画像">
          <p class="modal-close-hint">クリックまたはタップで閉じる</p>
        </dialog>
        <script>
          document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            const screenshots = document.querySelectorAll('.screenshot-item img');

            screenshots.forEach(img => {
              img.style.cursor = 'pointer';
              img.addEventListener('click', () => {
                modalImg.src = img.src;
                modal.showModal();
              });
            });
          });
        </script>

      </div>

      <div class="work-info">
        <h2 class="work-title">勤怠管理システム</h2>
        <p class="work-catchphrase">中小店舗向け、シンプル運用・パッケージ化対応。</p>
        <p class="work-description">
          従業員の勤怠情報を管理するためのウェブアプリケーションです。<br>
          特徴：権限別画面、リアルタイム集計、デモデータ自動リセット運用
        </p>

        <div class="work-buttons">
          <a href="{{ config('app.demo_case2_admin_url', 'http://localhost:8001/admin/login') }}" class="btn btn-primary" target="_blank" rel="noopener">デモ環境を試す（管理者）</a>
          <a href="{{ config('app.demo_case2_user_url', 'http://localhost:8001/login') }}" class="btn btn-outline" target="_blank" rel="noopener">デモ環境を試す（従業員）</a>
        </div>
      </div>
    </article>
  </div>

  <div class="back-link">
    <a href="{{ route('top') }}">← トップページへ戻る</a>
  </div>

</div>
@endsection