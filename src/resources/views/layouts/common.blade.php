<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>S.H. Portfolio</title>
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">
  @yield('css')
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a href="{{ route('top') }}" class="site-logo">SH</a>
      <nav class="site-nav">
        <a href="{{ route('top') }}">Home</a>
        <a href="{{ route('profile') }}">Profile</a>
        <a href="{{ route('products') }}">Works</a>
        <a href="{{ route('contact') }}" class="nav-contact">Contact</a>
      </nav>
    </div>
  </header>

  <main class="main-content">
    @yield('content')
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <p>&copy; 2026 S.H. All Rights Reserved.</p>
    </div>
  </footer>

</body>
</html>