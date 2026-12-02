@extends('Admin.master')
@section('title', 'ID Card Delivery')

@section('content')
@php
    $statusLabels = ['pending' => 'Pending', 'in_process' => 'In process', 'printed' => 'Printed', 'ready' => 'Ready', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered', 'returned' => 'Returned'];
@endphp
<div class="page-header flex flex-wrap items-end justify-between gap-4">
    <div><h1 class="page-title">ID Card Delivery</h1><p class="page-subtitle">Create date-wise delivery batches and track cards from printing to delivery.</p></div>
    <a href="{{ route('idcard.report') }}" class="btn-secondary">Generation report</a>
</div>

@if(session('success'))<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">{{ session('error') }}</div>@endif
@if($errors->any())<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

<div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
    @foreach([['Available cards', $studentsList->total(), 'text-indigo-700'], ['Planned deliveries', $deliveries->total(), 'text-blue-700'], ['Selected date', now()->format('d M Y'), 'text-emerald-700'], ['SMS notices', 'On dispatch', 'text-amber-700']] as [$label, $value, $color])
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><div class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</div><div class="mt-2 text-2xl font-bold {{ $color }}">{{ $value }}</div></div>
    @endforeach
</div>

<form method="POST" action="{{ route('admin.idcard_deliveries.store') }}" class="mb-7 rounded-2xl border border-slate-200 bg-white shadow-sm">
    @csrf
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="text-lg font-bold text-slate-900">Start a delivery batch</h2><p class="mt-1 text-sm text-slate-500">Choose generated ID cards, name the delivery, and set its date.</p></div>
    <div class="grid gap-4 p-5 md:grid-cols-3">
        <div><label class="mb-1 block text-sm font-semibold text-slate-700">Delivery name</label><input name="title" required maxlength="120" value="{{ old('title') }}" placeholder="Example: December member cards" class="w-full rounded-xl border border-slate-300 px-3 py-2"></div>
        <div><label class="mb-1 block text-sm font-semibold text-slate-700">Delivery date</label><input type="date" name="delivery_date" required value="{{ old('delivery_date', now()->toDateString()) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2"></div>
        <div><label class="mb-1 block text-sm font-semibold text-slate-700">Batch note (optional)</label><input name="notes" maxlength="2000" value="{{ old('notes') }}" placeholder="Courier, pickup point, or note" class="w-full rounded-xl border border-slate-300 px-3 py-2"></div>
    </div>

    <div class="flex flex-wrap items-center gap-3 border-y border-slate-100 bg-slate-50 px-5 py-3">
        <input name="search" value="{{ request('search') }}" placeholder="Search name, member ID, phone" class="min-w-[220px] flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="batch" class="rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="">All batches</option>@foreach($batches as $batch)<option value="{{ $batch }}" @selected((string)request('batch') === (string)$batch)>{{ $batch }}</option>@endforeach</select>
        <button formaction="{{ route('admin.idcard_deliveries.index') }}" formmethod="GET" formnovalidate class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold">Filter</button>
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Create batch with selected cards</button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[850px] text-left text-sm">
            <thead class="bg-white text-xs uppercase tracking-wide text-slate-500"><tr><th class="w-12 p-4"><input id="select-all-cards" type="checkbox" class="rounded border-slate-300"></th><th class="p-4">Member</th><th class="p-4">Member ID</th><th class="p-4">Batch</th><th class="p-4">Phone</th><th class="p-4">Generated card</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($studentsList as $student)
                    <tr class="hover:bg-slate-50"><td class="p-4"><input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="delivery-card-check rounded border-slate-300"></td><td class="p-4 font-semibold text-slate-900">{{ $student->FullName }}</td><td class="p-4 font-mono text-xs text-slate-600">{{ $student->UserId }}</td><td class="p-4">{{ $student->Batch }}</td><td class="p-4">{{ $student->PhoneNumber }}</td><td class="p-4"><a class="font-semibold text-indigo-700 hover:underline" target="_blank" href="{{ asset(str_replace('\\', '/', $student->delivery_card_path)) }}">View card</a></td></tr>
                @empty<tr><td colspan="6" class="p-10 text-center text-slate-500">No unassigned generated ID cards match this filter.</td></tr>@endforelse
            </tbody>
        </table>
    </div>
    @if($studentsList->hasPages())<div class="border-t border-slate-100 p-4">{{ $studentsList->links() }}</div>@endif
</form>

<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="text-lg font-bold text-slate-900">Delivery batches</h2><p class="mt-1 text-sm text-slate-500">Open a batch to update card status in bulk, review progress, or print its list.</p></div>
    <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="p-4">Delivery</th><th class="p-4">Date</th><th class="p-4">Cards</th><th class="p-4">Delivered</th><th class="p-4">In progress</th><th class="p-4">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse($deliveries as $delivery)<tr><td class="p-4 font-semibold text-slate-900">{{ $delivery->title }}</td><td class="p-4">{{ $delivery->delivery_date->format('d M Y') }}</td><td class="p-4">{{ $delivery->items_count }}</td><td class="p-4 text-emerald-700 font-semibold">{{ $delivery->delivered_count }}</td><td class="p-4">{{ $delivery->active_count }}</td><td class="p-4"><a href="{{ route('admin.idcard_deliveries.show', $delivery) }}" class="mr-3 font-semibold text-indigo-700 hover:underline">Manage</a><a href="{{ route('admin.idcard_deliveries.print', $delivery) }}" target="_blank" class="font-semibold text-slate-600 hover:underline">Print</a></td></tr>@empty<tr><td colspan="6" class="p-8 text-center text-slate-500">No delivery batches yet.</td></tr>@endforelse
    </tbody></table></div>
    @if($deliveries->hasPages())<div class="border-t border-slate-100 p-4">{{ $deliveries->links() }}</div>@endif
</section>
@endsection

@push('footer')<script>document.getElementById('select-all-cards')?.addEventListener('change', function () { document.querySelectorAll('.delivery-card-check').forEach((checkbox) => checkbox.checked = this.checked); });</script>@endpush
