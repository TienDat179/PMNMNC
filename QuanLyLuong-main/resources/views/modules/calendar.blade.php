@extends('layouts.app')
@section('title', 'Quản lý Chấm công (Admin)')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <table class="w-full text-left border-collapse text-sm">
        <thead><tr class="bg-gray-100"><th class="p-2">Nhân viên</th><th class="p-2">Ngày</th><th class="p-2">Vào - Ra</th><th class="p-2">Trạng thái</th><th class="p-2">Sửa thủ công</th></tr></thead>
        <tbody>
            @foreach($timesheets as $ts)
            <tr class="border-b">
                <td class="p-2 font-semibold">{{ $ts->employee->full_name }}</td>
                <td class="p-2">{{ $ts->date }}</td>
                <td class="p-2">{{ $ts->check_in ?? '--' }} - {{ $ts->check_out ?? '--' }}</td>
                <td class="p-2">{{ $ts->status }}</td>
                <td class="p-2">
                    <form method="POST" action="{{ route('admin.timesheets.update', $ts->id) }}" class="flex gap-2">
                        @csrf @method('PUT')
                        <input type="time" name="check_in" value="{{ substr($ts->check_in ?? '', 0, 5) }}" class="border rounded px-1">
                        <input type="time" name="check_out" value="{{ substr($ts->check_out ?? '', 0, 5) }}" class="border rounded px-1">
                        <select name="status" class="border rounded px-1">
                            @foreach(['present', 'late', 'absent'] as $st)
                                <option value="{{ $st }}" @selected($ts->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                        <button class="bg-yellow-500 text-white px-2 py-1 rounded text-xs">Lưu</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $timesheets->links() }}</div>
</div>
@endsection
