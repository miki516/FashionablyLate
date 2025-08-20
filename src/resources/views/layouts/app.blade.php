<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FashionablyLate</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inika:wght@400;700&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">

  @yield('css')
</head>

<body class="site">
  <header class="site-header">
    <h1 class="site-header__logo">FashionablyLate</h1>
    <div class="site-header__actions">
      @yield('header-button')
    </div>
  </header>

    <main class="site-main">
      @yield('content')
    </main>

</body>
</html>
