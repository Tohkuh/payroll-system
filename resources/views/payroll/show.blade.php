@extends('layouts.app')

@section('title', $payrollRun->title)
@section('page-title', $payrollRun->title)
@section('page-subtitle', $payrollRun->period_month . ' ' . $payrollRun->period_year . ' · ' . number_format($payrollRun->total_amount, 0) . ' XAF')
@section('page-actions')
    <div class="flex flex-wrap gap-2">
        @if (auth()->user()->role === 'admin' && $payrollRun->status === 'draft')
            <form method="POST" action="{{ route('payroll.submit', $payrollRun) }}">
                @csrf
                <button class="rounded-md bg-gradient-to-r from-gold to-[#ffd56b] px-4 py-3 text-sm font-bold text-[#111827]">Submit</button>
            </form>
        @endif
        @if (auth()->user()->role === 'admin' && $payrollRun->status === 'approved')
            <form method="POST" action="{{ route('payroll.disburse', $payrollRun) }}">
                @csrf
                <button class="rounded-md bg-blue-500/90 px-4 py-3 text-sm font-bold text-white">Disburse</button>
            </form>
        @endif
        <a href="{{ route('payroll.index') }}" class="rounded-md border border-line px-4 py-3 text-sm font-semibold text-muted hover:border-gold/60 hover:text-gold">Back</a>
    </div>
@endsection

@section('content')
@php
    $badge = [
        'draft' => 'bg-zinc-500/15 text-zinc-300 border-zinc-500/30',
        'pending_approval' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'approved' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
        'rejected' => 'bg-red-500/15 text-red-300 border-red-500/30',
        'paid' => 'bg-blue-500/15 text-blue-300 border-blue-500/30',
    ];
@endphp

<div class="grid gap-6 lg:grid-cols-[1fr_1.4fr]">
    <section class="rounded-md border border-line bg-panel p-5">
        <div class="mb-5 flex items-center justify-between gap-4">
            <h2 class="text-lg font-semibold text-ink">Run Details</h2>
            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $badge[$payrollRun->status] ?? $badge['draft'] }}">{{ str_replace('_', ' ', $payrollRun->status) }}</span>
        </div>
        <dl class="space-y-4 text-sm">
            @foreach ([
                'Created By' => $payrollRun->creator?->name ?? '-',
                'Approved By' => $payrollRun->approver?->name ?? '-',
                'Approved At' => $payrollRun->approved_at?->format('M d, Y H:i') ?? '-',
                'Total Items' => $payrollRun->items->count(),
                'Total Amount' => number_format($payrollRun->total_amount, 0) . ' XAF',
            ] as $label => $value)
                <div class="flex justify-between gap-4 border-b border-line pb-3">
                    <dt class="text-muted">{{ $label }}</dt>
                    <dd class="text-right font-semibold text-ink">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        @if ($payrollRun->rejection_reason)
            <div class="mt-5 rounded-md border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200">
                {{ $payrollRun->rejection_reason }}
            </div>
        @endif

        @if (auth()->user()->role === 'finance' && $payrollRun->status === 'pending_approval')
            <div class="mt-5 grid gap-3">
                <form method="POST" action="{{ route('payroll.approve', $payrollRun) }}">
                    @csrf
                    <button class="w-full rounded-md bg-emerald-500/90 px-4 py-3 font-bold text-white">Approve Payroll</button>
                </form>
                <form method="POST" action="{{ route('payroll.reject', $payrollRun) }}" class="space-y-3">
                    @csrf
                    <textarea name="reason" required rows="3" placeholder="Rejection reason" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none focus:border-gold focus:ring-2 focus:ring-gold/30"></textarea>
                    <button class="w-full rounded-md bg-red-500/90 px-4 py-3 font-bold text-white">Reject Payroll</button>
                </form>
            </div>
        @endif
    </section>

    <section class="rounded-md border border-line bg-panel">
        <div class="border-b border-line px-5 py-4">
            <h2 class="text-lg font-semibold text-ink">Employee Breakdown</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-line text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3">Employee</th>
                        <th class="px-5 py-3 text-right">Gross</th>
                        <th class="px-5 py-3 text-right">Tax</th>
                        <th class="px-5 py-3 text-right">Pension</th>
                        <th class="px-5 py-3 text-right">Net</th>
                        <th class="px-5 py-3">Payment</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($payrollRun->items as $item)
                        <tr class="hover:bg-white/[0.03]">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink">{{ $item->employee?->name }}</p>
                                <p class="text-xs text-muted">{{ $item->employee?->employee_id }}</p>
                            </td>
                            <td class="px-5 py-4 text-right text-muted">{{ number_format($item->gross_pay, 0) }} XAF</td>
                            <td class="px-5 py-4 text-right text-red-200">{{ number_format($item->tax_deduction, 0) }} XAF</td>
                            <td class="px-5 py-4 text-right text-amber-200">{{ number_format($item->pension_deduction, 0) }} XAF</td>
                            <td class="px-5 py-4 text-right font-semibold text-ink">{{ number_format($item->net_pay, 0) }} XAF</td>
                            <td class="px-5 py-4 text-muted">{{ $item->payment_status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-muted">No payroll items generated.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
