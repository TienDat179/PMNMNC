<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8"><title>Đăng nhập - HR SaaS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <form method="POST" action="{{ route('login') }}" class="bg-white p-8 rounded-lg shadow-md w-96">
        @csrf
        <h2 class="text-2xl font-bold mb-6 text-center">Đăng nhập HR SaaS</h2>
        @error('email') <p class="text-red-500 text-sm mb-3">{{ $message }}</p> @enderror
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required class="w-full border p-2 rounded mb-4">
        <input type="password" name="password" placeholder="Mật khẩu" required class="w-full border p-2 rounded mb-6">
        <button class="w-full bg-blue-600 text-white py-2 rounded font-semibold hover:bg-blue-700">Đăng nhập</button>
    </form>
</body>
</html>
