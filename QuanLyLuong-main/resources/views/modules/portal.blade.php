@extends('layouts.app')
@section('title', 'Cổng Nhân Viên - Phiếu Lương')

@section('content')
@if($payslip)
<div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6 mb-6">
    <div class="flex justify-between items-center border-b pb-4 mb-4">
        <div>
            <h3 class="text-xl font-bold">Phiếu lương tháng {{ $payslip->period->month }}/{{ $payslip->period->year }}</h3>
            <p class="text-sm text-gray-500">{{ $employee->employee_code }} - {{ $employee->full_name }}</p>
        </div>
        <a href="{{ route('portal.payslip.pdf') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm">Xuất PDF</a>
    </div>
    <div class="grid grid-cols-3 gap-4 text-center">
        <div class="p-4 bg-gray-50 rounded"><p class="text-xs text-gray-500">Tổng Gross</p><p class="font-bold text-lg">{{ number_format($payslip->total_gross) }} đ</p></div>
        <div class="p-4 bg-red-50 rounded"><p class="text-xs text-gray-500">Thuế + Bảo hiểm</p><p class="font-bold text-lg text-red-600">-{{ number_format($payslip->total_tax + $payslip->total_insurance) }} đ</p></div>
        <div class="p-4 bg-blue-50 rounded"><p class="text-xs text-gray-500">Thực lĩnh (Net)</p><p class="font-bold text-lg text-blue-700">{{ number_format($payslip->net_pay) }} đ</p></div>
    </div>
</div>
@else
    <div class="p-4 bg-yellow-50 text-yellow-800 rounded mb-6">Chưa có phiếu lương nào được chốt.</div>
@endif

<div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6">
    <h3 class="font-bold mb-4">Lịch sử chấm công gần đây</h3>
    <table class="w-full text-left border-collapse text-sm">
        <thead><tr class="bg-gray-100"><th class="p-2">Ngày</th><th class="p-2">Vào</th><th class="p-2">Ra</th><th class="p-2">Số giờ</th><th class="p-2">Trạng thái</th></tr></thead>
        <tbody>
            @foreach($timesheets as $ts)
            <tr class="border-b">
                <td class="p-2">{{ $ts->date }}</td>
                <td class="p-2">{{ $ts->check_in ?? '-' }}</td>
                <td class="p-2">{{ $ts->check_out ?? '-' }}</td>
                <td class="p-2">{{ $ts->actual_work_hours }}h</td>
                <td class="p-2">{{ strtoupper($ts->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
