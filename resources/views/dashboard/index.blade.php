@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'A live view of workforce, payroll approvals, disbursements, and audit activity.')

@section('content')
@php
    $cards = [
        ['label' => 'Total Employees', 'value' => number_format($total_employees), 'icon' => 'users', 'tone' => 'bg-sky-500/15 text-sky-300'],
        ['label' => 'Payroll Runs', 'value' => number_format($total_payroll_runs), 'icon' => 'wallet-cards', 'tone' => 'bg-violet-500/15 text-violet-300'],
        ['label' => 'Pending Approvals', 'value' => number_format($pending_approvals), 'icon' => 'hourglass', 'tone' => 'bg-amber-500/15 text-amber-300'],
        ['label' => 'Total Disbursed', 'value' => number_format($total_disbursed, 0) . ' XAF', 'icon' => 'send', 'tone' => 'bg-emerald-500/15 text-emerald-300'],
    ];
    $badge = [
        'draft' => 'bg-zinc-500/15 text-zinc-300 border-zinc-500/30',
        'pending_approval' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'approved' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
        'rejected' => 'bg-red-500/15 text-red-300 border-red-500/30',
        'paid' => 'bg-blue-500/15 text-blue-300 border-blue-500/30',
    ];
@endphp

<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    @foreach ($cards as $card)
        <div class="rounded-md border border-line bg-gradient-to-br from-panel to-[#10151d] p-5 transition hover:-translate-y-1 hover:border-gold/50">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-muted">{{ $card['label'] }}</p>
                    <p class="mt-3 text-3xl font-bold text-ink">{{ $card['value'] }}</p>
                </div>
                <span class="grid h-12 w-12 place-items-center rounded-full {{ $card['tone'] }}">
                    <i data-lucide="{{ $card['icon'] }}" class="h-6 w-6"></i>
                </span>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-8 grid gap-6 xl:grid-cols-[1.35fr_1fr]">
    <section class="rounded-md border border-line bg-panel">
        <div class="flex items-center justify-between border-b border-line px-5 py-4">
            <h2 class="text-lg font-semibold text-ink">Recent Payroll Runs</h2>
            @if (auth()->user()->role !== 'employee')
                <a href="{{ route('payroll.index') }}" class="text-sm font-semibold text-gold hover:text-[#ffd56b]">View all</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-line text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3">Run</th>
                        <th class="px-5 py-3">Period</th>
                        <th class="px-5 py-3 text-right">Amount</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($recent_runs as $run)
                        <tr class="hover:bg-white/[0.03]">
                            <td class="px-5 py-4 font-semibold text-ink">{{ $run->title }}</td>
                            <td class="px-5 py-4 text-muted">{{ $run->period_month }} {{ $run->period_year }}</td>
                            <td class="px-5 py-4 text-right text-ink">{{ number_format($run->total_amount, 0) }} XAF</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $badge[$run->status] ?? $badge['draft'] }}">{{ str_replace('_', ' ', $run->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-muted">No payroll runs yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-md border border-line bg-panel">
        <div class="border-b border-line px-5 py-4">
            <h2 class="text-lg font-semibold text-ink">Recent Audit Logs</h2>
        </div>
        <div class="divide-y divide-line">
            @forelse ($recent_audit_logs as $log)
                <div class="px-5 py-4">
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-semibold text-ink">{{ str_replace('_', ' ', $log->action) }}</p>
                        <span class="text-xs text-muted">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mt-1 text-sm text-muted">{{ $log->user?->name ?? 'System' }} on {{ class_basename($log->model_type) ?: 'record' }} #{{ $log->model_id ?: '-' }}</p>
                </div>
            @empty
                <p class="px-5 py-8 text-center text-muted">Audit activity will appear here.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
