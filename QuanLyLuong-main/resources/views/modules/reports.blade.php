@extends('layouts.app')
@section('title', 'Báo cáo Quỹ lương')

@section('content')
<div class="grid grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-5 rounded shadow border-l-4 border-blue-500">
        <p class="text-xs text-gray-500 uppercase">Tổng Quỹ Gross</p>
        <p class="text-2xl font-bold">{{ number_format($summary['total_gross']) }} đ</p>
    </div>
    <div class="bg-white p-5 rounded shadow border-l-4 border-red-500">
        <p class="text-xs text-gray-500 uppercase">Tổng Khấu trừ</p>
        <p class="text-2xl font-bold text-red-600">{{ number_format($summary['total_deduction']) }} đ</p>
    </div>
    <div class="bg-white p-5 rounded shadow flex justify-between items-center">
        <div>
            <p class="text-xs text-gray-500 uppercase">Tổng Thực lĩnh</p>
            <p class="text-2xl font-bold text-green-700">{{ number_format($summary['total_net']) }} đ</p>
        </div>
        <a href="{{ route('admin.reports.excel') }}" class="bg-green-600 text-white px-3 py-2 rounded text-sm">Xuất Excel</a>
    </div>
</div>
@endsection
