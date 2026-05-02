@extends('layouts.app')

@section('title', $employee->name)
@section('page-title', $employee->name)
@section('page-subtitle', $employee->employee_id . ' · ' . $employee->department . ' · ' . $employee->position)

@section('content')
<div class="grid gap-6 lg:grid-cols-[0.9fr_1.4fr]">
    <section class="rounded-md border border-line bg-panel p-5">
        <h2 class="mb-5 text-lg font-semibold text-ink">Profile</h2>
        <dl class="space-y-4 text-sm">
            @foreach ([
                'Email' => $employee->email,
                'Phone' => $employee->phone,
                'Payment Method' => str_replace('_', ' ', $employee->payment_method),
                'Mobile Money' => $employee->mobile_money_number ?: '-',
                'Bank' => $employee->bank_name ?: '-',
                'Account' => $employee->account_number ?: '-',
                'Status' => $employee->status,
            ] as $label => $value)
                <div class="flex justify-between gap-4 border-b border-line pb-3">
                    <dt class="text-muted">{{ $label }}</dt>
                    <dd class="text-right font-semibold capitalize text-ink">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="rounded-md border border-line bg-panel">
        <div class="border-b border-line px-5 py-4">
            <h2 class="text-lg font-semibold text-ink">Payroll History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-line text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3">Run</th>
                        <th class="px-5 py-3 text-right">Gross</th>
                        <th class="px-5 py-3 text-right">Net</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($employee->payrollItems as $item)
                        <tr class="hover:bg-white/[0.03]">
                            <td class="px-5 py-4 font-semibold text-ink">{{ $item->payrollRun?->title }}</td>
                            <td class="px-5 py-4 text-right text-muted">{{ number_format($item->gross_pay, 0) }} XAF</td>
                            <td class="px-5 py-4 text-right text-ink">{{ number_format($item->net_pay, 0) }} XAF</td>
                            <td class="px-5 py-4 text-muted">{{ $item->payment_status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-muted">No payroll history yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
