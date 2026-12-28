<header class="h-16 bg-white shadow flex items-center justify-between px-6">
    <h2 class="text-xl font-semibold text-gray-800">@yield('title')</h2>
    <div class="flex items-center gap-4">
        <span class="text-sm text-gray-600">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-red-600 hover:underline text-sm">Đăng xuất</button>
        </form>
    </div>
</header>
