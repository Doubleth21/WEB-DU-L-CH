<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký - {{ config('app.name', 'Travel') }}</title>
    <link href="https://unpkg.com/tailwindcss@^3/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
      body{font-family:'Poppins', Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;background:linear-gradient(180deg,#f8fafc 0%,#eef2ff 100%)}
      .form-input{border:1px solid #e6e9ef; padding:.6rem .75rem; border-radius:.5rem; width:100%}
      .form-label{font-size:.9rem; color:#0f172a}
    </style>
  </head>
  <body class="min-h-screen flex items-center justify-center">
    <div class="max-w-4xl w-full mx-4 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
      <div class="hidden md:block">
        <div class="rounded-xl overflow-hidden shadow-lg">
          <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1200&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" alt="travel" class="w-full h-full object-cover">
        </div>
        <div class="mt-6 text-center">
          <h2 class="text-2xl font-bold text-slate-900">Bắt đầu hành trình của bạn</h2>
          <p class="text-sm text-slate-600 mt-2">Tạo tài khoản để quản lý booking, nhận ưu đãi và nhiều hơn nữa.</p>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="flex items-center justify-between mb-6">
          <h1 class="text-2xl font-semibold">Tạo tài khoản</h1>
          <a href="/" class="text-sm text-slate-500">Quay về</a>
        </div>

        @if ($errors->any())
          <div class="mb-4 text-sm text-red-600">
            <ul class="list-disc pl-5">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ url('/register') }}" class="space-y-4">
          @csrf
          <div>
            <label class="form-label">Họ và tên</label>
            <input name="name" value="{{ old('name') }}" class="form-input mt-1" required />
          </div>

          <div>
            <label class="form-label">Email</label>
            <input name="email" type="email" value="{{ old('email') }}" class="form-input mt-1" required />
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="form-label">Mật khẩu</label>
              <input name="password" type="password" class="form-input mt-1" required />
            </div>
            <div>
              <label class="form-label">Xác nhận mật khẩu</label>
              <input name="password_confirmation" type="password" class="form-input mt-1" required />
            </div>
          </div>

          <div class="flex items-center justify-between">
            <button class="bg-gradient-to-r from-rose-500 to-rose-600 text-white px-5 py-2 rounded-md shadow">Đăng ký</button>
            <a href="/login" class="text-sm text-slate-600">Đã có tài khoản? Đăng nhập</a>
          </div>

          <p class="text-xs text-slate-500">Bằng việc đăng ký, bạn đồng ý với <a href="#" class="underline">Điều khoản & Chính sách</a>.</p>
        </form>
      </div>
    </div>
  </body>
</html>

