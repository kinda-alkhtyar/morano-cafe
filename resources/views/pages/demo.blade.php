@php($fa = app()->getLocale() === 'fa')
<!doctype html>
<html lang="{{ $fa ? 'fa' : 'de' }}" dir="{{ $fa ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="theme-color" content="#092d1d">
    <title>MORANO+ · {{ $fa ? 'پیش‌نمایش خصوصی' : 'Private Vorschau' }}</title>
    @vite('resources/css/app.css')
    <style>
        body{min-height:100svh;display:grid;place-items:center;padding:24px;background:radial-gradient(ellipse at top,#174533,#061f15);color:#f8f1e5}
        .demo-card{width:min(100%,460px);padding:clamp(28px,6vw,52px);border:1px solid #d9a94d66;background:#092d1d;box-shadow:0 24px 80px #0003}
        .demo-brand{font:500 2.7rem var(--font-display);letter-spacing:.06em;margin-bottom:42px;direction:ltr}.demo-brand span{color:#d9a94d}
        h1{font:500 2rem/1.2 var(--font-display);margin:0 0 16px}p{line-height:1.7;color:#d4e0d6}label{display:block;margin:28px 0 10px;font-size:1rem}
        input,button{width:100%;padding:15px;font:inherit;border:1px solid #d9a94d;border-radius:0}input{background:#061f15;color:#fff}button{margin-top:16px;background:#d9a94d;color:#061f15;font-weight:700;cursor:pointer}button:hover{background:#f1cf82}
        nav{display:flex;gap:16px;margin-top:28px;font-size:.9rem}nav a[aria-current=true]{color:#f1cf82;text-decoration:underline}.demo-error{color:#ffd4c7}
    </style>
</head>
<body>
<main class="demo-card">
    <div class="demo-brand">MORANO<span>+</span></div>
    <h1>{{ $fa ? 'پیش‌نمایش خصوصی' : 'Private Vorschau' }}</h1>
    <p>{{ $fa ? 'خوش آمدید. برای مشاهدهٔ وب‌سایت، رمز عبور را وارد کنید.' : 'Herzlich willkommen. Geben Sie Ihr Passwort ein, um die Website zu entdecken.' }}</p>
    <form method="POST" action="{{ route('demo.unlock') }}">
        @csrf
        <label for="password">{{ $fa ? 'رمز عبور' : 'Passwort' }}</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required maxlength="1024" @if(isset($error)) aria-invalid="true" aria-describedby="demo-error" @endif>
        @isset($error)<p id="demo-error" class="demo-error" role="alert">{{ $error }}</p>@endisset
        <button type="submit">{{ $fa ? 'ورود به وب‌سایت' : 'Website betreten' }}</button>
    </form>
    <nav aria-label="{{ $fa ? 'زبان' : 'Sprache' }}"><a href="{{ route('demo.login', ['lang' => 'de']) }}" lang="de" aria-current="{{ $fa ? 'false' : 'true' }}">Deutsch</a><a href="{{ route('demo.login', ['lang' => 'fa']) }}" lang="fa" aria-current="{{ $fa ? 'true' : 'false' }}">فارسی</a></nav>
</main>
</body>
</html>
