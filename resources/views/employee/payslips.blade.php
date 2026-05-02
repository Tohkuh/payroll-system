@extends('layouts.app')

@section('title', 'My Payslips')
@section('page-title', 'My Payslips')
@section('page-subtitle', 'Your salary history and payment status across payroll runs.')

@section('content')
<section class="rounded-md border border-line bg-panel">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-line text-sm">
            <thead class="text-left text-xs uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-3">Payroll Run</th>
                    <th class="px-5 py-3">Period</th>
                    <th class="px-5 py-3 text-right">Gross</th>
                    <th class="px-5 py-3 text-right">Deductions</th>
                    <th class="px-5 py-3 text-right">Net Pay</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($payslips as $item)
                    <tr class="hover:bg-white/[0.03]">
                        <td class="px-5 py-4 font-semibold text-ink">{{ $item->payrollRun?->title }}</td>
                        <td class="px-5 py-4 text-muted">{{ $item->payrollRun?->period_month }} {{ $item->payrollRun?->period_year }}</td>
                        <td class="px-5 py-4 text-right text-muted">{{ number_format($item->gross_pay, 0) }} XAF</td>
                        <td class="px-5 py-4 text-right text-red-200">{{ number_format($item->tax_deduction + $item->pension_deduction, 0) }} XAF</td>
                        <td class="px-5 py-4 text-right font-semibold text-ink">{{ number_format($item->net_pay, 0) }} XAF</td>
                        <td class="px-5 py-4 text-muted">{{ $item->payment_status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-muted">No payslips available yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($payslips instanceof \Illuminate\Contracts\Pagination\Paginator)
        <div class="border-t border-line px-5 py-4">{{ $payslips->links() }}</div>
    @endif
</section>
@endsection
