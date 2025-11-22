<!DOCTYPE html>
<html>
<head>
    <title>Blog System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('posts.index') }}">My Blog</a>

    <div class="d-flex">
      @auth
        <span class="text-white me-3">{{ auth()->user()->name }}</span>
        <form action="/logout" method="POST">@csrf<button class="btn btn-danger btn-sm">Logout</button></form>
      @else
        <a href="/login" class="btn btn-light btn-sm me-2">Login</a>
        <a href="/register" class="btn btn-primary btn-sm">Register</a>
      @endauth
    </div>

  </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>