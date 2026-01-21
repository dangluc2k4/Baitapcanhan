<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Portfolio</title>
</head>
<body>

<header>
    <a href="{{ route('home') }}">Trang chủ</a> |
    <a href="{{ route('projects') }}">Dự án</a> |
    <a href="{{ route('contact') }}">Liên hệ</a>
</header>

<hr>

@yield('content')

<hr>
<footer>© 2026 Portfolio</footer>

</body>
</html>
