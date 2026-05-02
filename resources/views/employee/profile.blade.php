@extends('layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Your employment, salary, deduction, and payment profile.')

@section('content')
<div class="grid gap-6 lg:grid-cols-[0.9fr_1.2fr]">
    <section class="rounded-md border border-line bg-panel p-5">
        <h2 class="mb-5 text-lg font-semibold text-ink">{{ $employee->name }}</h2>
        <dl class="space-y-4 text-sm">
            @foreach ([
                'Employee ID' => $employee->employee_id,
                'Email' => $employee->email,
                'Phone' => $employee->phone,
                'Department' => $employee->department,
                'Position' => $employee->position,
                'Status' => $employee->status,
            ] as $label => $value)
                <div class="flex justify-between gap-4 border-b border-line pb-3">
                    <dt class="text-muted">{{ $label }}</dt>
                    <dd class="text-right font-semibold text-ink">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="rounded-md border border-line bg-panel p-5">
        <h2 class="mb-5 text-lg font-semibold text-ink">Compensation</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ([
                'Base Salary' => number_format($employee->base_salary, 0) . ' XAF',
                'Housing Allowance' => number_format($employee->housing_allowance, 0) . ' XAF',
                'Transport Allowance' => number_format($employee->transport_allowance, 0) . ' XAF',
                'Tax Rate' => $employee->tax_rate . '%',
                'Pension Rate' => $employee->pension_rate . '%',
                'Payment Method' => str_replace('_', ' ', $employee->payment_method),
            ] as $label => $value)
                <div class="rounded-md border border-line bg-shell p-4">
                    <p class="text-sm text-muted">{{ $label }}</p>
                    <p class="mt-2 text-xl font-bold capitalize text-ink">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
