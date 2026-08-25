<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HOME (トップページ)</title>
  <link rel="stylesheet" href="{{ asset('css/top.css') }}">
</head>
<body>
  <header class="hero-header" style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.45)), url('{{ asset('images/work_image.jpg') }}');">
    <div class="site-logo">
      <span class="logo-circle">SH</span>
    </div>

    <div class="hero-content">
      <h1 class="hero-title">
        Web Application<br>
        Developer <span class="divider">|</span> S. H.
      </h1>
      <p class="hero-description">
        実務レベルのプロダクト開発で、<br>
        あなたのビジネスを形にします。
      </p>
      
      <div class="hero-buttons">
        <a href="{{ route('profile') }}" class="btn btn-primary">自己紹介</a>
        <a href="{{ route('products') }}" class="btn btn-primary">開発プロダクト</a>
        <a href="{{ route('contact') }}" class="btn btn-outline">お問い合わせ</a>
      </div>
    </div>
  </header>
</body>
</html>