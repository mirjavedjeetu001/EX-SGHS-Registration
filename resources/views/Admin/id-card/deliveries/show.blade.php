@extends('Admin.master')
@section('title', 'Manage ID Card Delivery')

@section('content')
@php
    $statusLabels = ['pending' => 'Pending', 'in_process' => 'In process', 'printed' => 'Printed', 'ready' => 'Ready', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered', 'returned' => 'Returned'];
    $statusColors = ['pending' => 'bg-amber-100 text-amber-800', 'in_process' => 'bg-blue-100 text-blue-800', 'printed' => 'bg-violet-100 text-violet-800', 'ready' => 'bg-cyan-100 text-cyan-800', 'out_for_delivery' => 'bg-orange-100 text-orange-800', 'delivered' => 'bg-emerald-100 text-emerald-800', 'returned' => 'bg-rose-100 text-rose-800'];
@endphp
<div class="page-header flex flex-wrap items-end justify-between gap-4"><div><a href="{{ route('admin.idcard_deliveries.index') }}" class="text-sm font-semibold text-indigo-700 hover:underline">← ID card deliveries</a><h1 class="page-title mt-2">{{ $delivery->title }}</h1><p class="page-subtitle">Scheduled for {{ $delivery->delivery_date->format('d M Y') }} · {{ $delivery->items()->count() }} cards</p></div><a href="{{ route('admin.idcard_deliveries.print', $delivery) }}" target="_blank" class="btn-primary">Print delivery sheet</a></div>

@if(session('success'))<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">{{ session('error') }}</div>@endif
@if($errors->any())<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

<div class="mb-6 grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-7">
    @foreach($statusLabels as $key => $label)<div class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm"><div class="text-xs font-semibold text-slate-500">{{ $label }}</div><div class="mt-1 text-xl font-bold text-slate-900">{{ $counts[$key] ?? 0 }}</div></div>@endforeach
</div>

<form id="delivery-filter" method="GET" action="{{ route('admin.idcard_deliveries.show', $delivery) }}" class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-slate-200 bg-white p-4">
    <input name="search" value="{{ request('search') }}" placeholder="Search member, phone, ID, batch" class="min-w-[230px] flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="">All statuses</option>@foreach($statusLabels as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select>
    <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold">Filter</button>
    <a href="{{ route('admin.idcard_deliveries.show', $delivery) }}" class="text-sm font-semibold text-slate-500">Reset</a>
</form>

<form method="POST" action="{{ route('admin.idcard_deliveries.update', $delivery) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    @csrf
    <div class="flex flex-wrap items-end gap-3 border-b border-slate-100 bg-slate-50 p-4">
        <div><label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Batch delivery date</label><input type="date" name="delivery_date" value="{{ old('delivery_date', $delivery->delivery_date->toDateString()) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"></div>
        <div><label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Set selected cards to</label><select required name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">@foreach($statusLabels as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></div>
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Update selected</button>
        <span class="text-xs text-slate-500">Moving cards to “Out for delivery” sends each member an SMS through the configured SMS gateway.</span>
    </div>

    <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left text-sm"><thead class="bg-white text-xs uppercase tracking-wide text-slate-500"><tr><th class="w-12 p-4"><input id="select-all-delivery" type="checkbox" class="rounded border-slate-300"></th><th class="p-4">Member</th><th class="p-4">Member ID</th><th class="p-4">Batch</th><th class="p-4">Phone</th><th class="p-4">Status</th><th class="p-4">Print / dispatch</th><th class="p-4">SMS</th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse($items as $item)<tr class="hover:bg-slate-50"><td class="p-4"><input type="checkbox" name="item_ids[]" value="{{ $item->id }}" class="delivery-item-check rounded border-slate-300"></td><td class="p-4 font-semibold text-slate-900">{{ $item->student?->FullName ?? 'Member record removed' }}</td><td class="p-4 font-mono text-xs text-slate-600">{{ $item->student?->UserId }}</td><td class="p-4">{{ $item->student?->Batch }}</td><td class="p-4">{{ $item->student?->PhoneNumber }}</td><td class="p-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColors[$item->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $statusLabels[$item->status] ?? str_replace('_', ' ', $item->status) }}</span></td><td class="p-4 text-xs text-slate-600">@if($item->printed_at)Printed {{ $item->printed_at->format('d M y') }}<br>@endif @if($item->dispatched_at)Sent {{ $item->dispatched_at->format('d M y') }}<br>@endif @if($item->delivered_at)Delivered {{ $item->delivered_at->format('d M y') }}@endif</td><td class="p-4 text-xs">@if($item->sms_sent_at)<span class="font-semibold text-emerald-700">Sent {{ $item->sms_sent_at->format('d M H:i') }}</span>@elseif($item->sms_result)<span class="text-rose-700">{{ $item->sms_result }}</span>@else<span class="text-slate-400">—</span>@endif</td></tr>@empty<tr><td colspan="8" class="p-10 text-center text-slate-500">No cards match this filter.</td></tr>@endforelse
    </tbody></table></div>
    @if($items->hasPages())<div class="border-t border-slate-100 p-4">{{ $items->links() }}</div>@endif
</form>

@push('footer')<script>document.getElementById('select-all-delivery')?.addEventListener('change', function () { document.querySelectorAll('.delivery-item-check').forEach((checkbox) => checkbox.checked = this.checked); });</script>@endpush
@endsection
