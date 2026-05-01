@extends('layouts.app')
@section('title','Billing Center')
@section('page-title','Billing Center')
@section('page-subtitle','Payment records and financial history')

@section('content')
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php $cards = [
        ['label'=>"Today's Revenue",  'value'=>'₱'.number_format($summary['total_today'],2),  'icon'=>'fa-sun',        'bg'=>'bg-emerald-50','ic'=>'text-emerald-600'],
        ['label'=>'Monthly Revenue',  'value'=>'₱'.number_format($summary['total_month'],2),  'icon'=>'fa-chart-line', 'bg'=>'bg-teal-50',   'ic'=>'text-teal-600'],
        ['label'=>'Unpaid Bills',     'value'=>$summary['unpaid_count'],                       'icon'=>'fa-clock',      'bg'=>'bg-amber-50',  'ic'=>'text-amber-600'],
        ['label'=>'Unpaid Amount',    'value'=>'₱'.number_format($summary['unpaid_total'],2),  'icon'=>'fa-exclamation','bg'=>'bg-red-50',    'ic'=>'text-red-600'],
    ]; @endphp
    @foreach($cards as $c)
    <div class="card p-5 flex items-center gap-4">
        <div class="w-10 h-10 {{ $c['bg'] }} rounded-xl flex items-center justify-center">
            <i class="fas {{ $c['icon'] }} {{ $c['ic'] }}"></i>
        </div>
        <div>
            <div class="font-bold text-xl text-slate-800">{{ $c['value'] }}</div>
            <div class="text-xs text-slate-400">{{ $c['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="flex items-center gap-3 mb-5">
    <form method="GET" class="flex items-center gap-3">
        <select name="status" class="form-input w-36">
            <option value="">All Statuses</option>
            @foreach(['Paid','Partial','Unpaid'] as $s)
                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ $s }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input w-36" placeholder="From">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input w-36" placeholder="To">
        <button type="submit" class="btn-primary"><i class="fas fa-filter"></i> Filter</button>
    </form>
</div>

<div class="card overflow-hidden">
    <table>
        <thead><tr><th>Receipt #</th><th>Patient</th><th>Doctor</th><th>Amount</th><th>Paid</th><th>Method</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @forelse($transactions as $tx)
            <tr>
                <td class="font-mono text-xs font-semibold text-slate-700">{{ $tx->receipt_number }}</td>
                <td>{{ $tx->patient->full_name }}</td>
                <td class="text-xs text-slate-500">{{ $tx->appointment->doctor->full_name }}</td>
                <td class="font-semibold">₱{{ number_format($tx->total_amount,2) }}</td>
                <td class="text-emerald-600 font-semibold">₱{{ number_format($tx->amount_paid,2) }}</td>
                <td class="text-xs">{{ $tx->payment_method }}</td>
                <td>
                    <span class="badge {{ $tx->payment_status==='Paid'?'status-completed':($tx->payment_status==='Partial'?'status-confirmed':'status-cancelled') }}">
                        {{ $tx->payment_status }}
                    </span>
                </td>
                <td><a href="{{ route('billing.show', $tx) }}" class="text-teal-600 text-xs hover:underline">View</a></td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-10 text-slate-400">No billing records found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3">{{ $transactions->withQueryString()->links() }}</div>
</div>
@endsection
