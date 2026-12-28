<aside class="w-64 bg-gray-900 text-white flex flex-col">
    <div class="h-16 flex items-center justify-center border-b border-gray-700 font-bold text-xl text-blue-400">
        HR SaaS
    </div>
    <nav class="flex-1 px-4 py-4 space-y-2">
        @if(auth()->user()->isAdmin())
            <p class="text-xs text-gray-400 uppercase">Admin</p>
            <a href="{{ route('admin.calendar') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Lịch chấm công</a>
            <a href="{{ route('admin.reports') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Báo cáo Quỹ lương</a>
        @endif
        <p class="text-xs text-gray-400 uppercase mt-4">Nhân viên</p>
        <a href="{{ route('portal.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Cổng thông tin & Phiếu lương</a>
    </nav>
</aside>
