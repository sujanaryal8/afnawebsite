<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AFNA CMS Login</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;background:#f1f5f9;color:#0f172a;font:16px/1.5 system-ui,Segoe UI,Arial,sans-serif}
        main{width:min(100%,420px);padding:30px;background:#fff;border-radius:16px;box-shadow:0 12px 36px #0f172a18}
        h1{margin:0;color:#0B3B8C;font-size:25px}p{color:#64748b}label{display:block;margin:18px 0 5px;font-weight:600}
        input{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font:inherit}
        button{width:100%;margin-top:22px;padding:12px;border:0;border-radius:8px;background:#0B3B8C;color:#fff;font:inherit;font-weight:700;cursor:pointer}
        .error{padding:10px;border-radius:8px;background:#fee2e2;color:#991b1b}
    </style>
</head>
<body>
<main>
    <h1>AFNA Website CMS</h1>
    <p>Sign in to manage the website.</p>
    @if($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
    <form method="post" action="{{ route('admin.login.store') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <label><input name="remember" type="checkbox" value="1" style="width:auto"> Keep me signed in</label>
        <button type="submit">Sign in</button>
    </form>
</main>
</body>
</html>
