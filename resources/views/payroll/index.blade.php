@extends('layouts.app')

@section('title', 'Payroll')
@section('page-title', 'Payroll Runs')
@section('page-subtitle', 'Create, submit, approve, reject, and disburse payroll runs through the finance workflow.')
@section('page-actions')
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('payroll.create') }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-gradient-to-r from-gold to-[#ffd56b] px-4 py-3 text-sm font-bold text-[#111827] transition hover:-translate-y-0.5">
            <i data-lucide="plus" class="h-4 w-4"></i>
            New Payroll
        </a>
    @endif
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

<section class="rounded-md border border-line bg-panel">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-line text-sm">
            <thead class="text-left text-xs uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-3">Run</th>
                    <th class="px-5 py-3">Period</th>
                    <th class="px-5 py-3">Created By</th>
                    <th class="px-5 py-3 text-right">Amount</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($payrollRuns as $run)
                    <tr class="align-top hover:bg-white/[0.03]">
                        <td class="px-5 py-4">
                            <a href="{{ route('payroll.show', $run) }}" class="font-semibold text-ink hover:text-gold">{{ $run->title }}</a>
                            <p class="text-xs text-muted">{{ $run->created_at->format('M d, Y') }}</p>
                        </td>
                        <td class="px-5 py-4 text-muted">{{ $run->period_month }} {{ $run->period_year }}</td>
                        <td class="px-5 py-4 text-muted">{{ $run->creator?->name ?? '-' }}</td>
                        <td class="px-5 py-4 text-right text-ink">{{ number_format($run->total_amount, 0) }} XAF</td>
                        <td class="px-5 py-4">
                            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $badge[$run->status] ?? $badge['draft'] }}">{{ str_replace('_', ' ', $run->status) }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap justify-end gap-2">
                                <a href="{{ route('payroll.show', $run) }}" class="rounded-md border border-line px-3 py-2 text-xs font-semibold text-muted hover:border-gold/60 hover:text-gold">View</a>
                                @if (auth()->user()->role === 'admin' && $run->status === 'draft')
                                    <form method="POST" action="{{ route('payroll.submit', $run) }}">
                                        @csrf
                                        <button class="rounded-md bg-gradient-to-r from-gold to-[#ffd56b] px-3 py-2 text-xs font-bold text-[#111827]">Submit</button>
                                    </form>
                                @endif
                                @if (auth()->user()->role === 'finance' && $run->status === 'pending_approval')
                                    <form method="POST" action="{{ route('payroll.approve', $run) }}">
                                        @csrf
                                        <button class="rounded-md bg-emerald-500/90 px-3 py-2 text-xs font-bold text-white">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('payroll.reject', $run) }}" class="flex gap-2">
                                        @csrf
                                        <input name="reason" required placeholder="Reason" class="w-32 rounded-md border border-line bg-shell px-2 py-2 text-xs text-ink outline-none focus:border-gold">
                                        <button class="rounded-md bg-red-500/90 px-3 py-2 text-xs font-bold text-white">Reject</button>
                                    </form>
                                @endif
                                @if (auth()->user()->role === 'admin' && $run->status === 'approved')
                                    <form method="POST" action="{{ route('payroll.disburse', $run) }}">
                                        @csrf
                                        <button class="rounded-md bg-blue-500/90 px-3 py-2 text-xs font-bold text-white">Disburse</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-muted">No payroll runs yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-line px-5 py-4">{{ $payrollRuns->links() }}</div>
</section>
@endsection
