<?php
namespace App\Services;

use App\Models\Employee;
use App\Models\PayrollItem;
use App\Models\PayrollRun;
use App\Models\Payment;

class PayrollService {
    public function generateItems(PayrollRun $run): void {
        $employees = Employee::where('status', '=', 'active', 'and')->get();
        $total = 0;

        foreach ($employees as $employee) {
            $gross = $employee->base_salary + $employee->housing_allowance + $employee->transport_allowance;
            $tax   = round($gross * ($employee->tax_rate / 100), 2);
            $pension = round($gross * ($employee->pension_rate / 100), 2);
            $net   = round($gross - $tax - $pension, 2);

            PayrollItem::create([
                'payroll_run_id'      => $run->id,
                'employee_id'         => $employee->id,
                'base_salary'         => $employee->base_salary,
                'housing_allowance'   => $employee->housing_allowance,
                'transport_allowance' => $employee->transport_allowance,
                'gross_pay'           => $gross,
                'tax_deduction'       => $tax,
                'pension_deduction'   => $pension,
                'net_pay'             => $net,
            ]);

            $total += $net;
        }

        $run->update(['total_amount' => $total]);
    }

    public function disburse(PayrollRun $run, CampayService $campay): array {
        $results = ['success' => 0, 'failed' => 0];

        foreach ($run->items()->with('employee')->get() as $item) {
            $employee = $item->employee;
            $number = $employee->payment_method === 'mobile_money'
                ? $employee->mobile_money_number
                : $employee->account_number;

            $ref = 'PAY-' . $run->id . '-' . $item->id . '-' . time();

            $response = $campay->disbursePayout(
                $number,
                $item->net_pay,
                "Salary payment - {$run->title}",
                $ref
            );

            $status = isset($response['reference']) ? 'successful' : 'failed';

            Payment::create([
                'payroll_item_id'  => $item->id,
                'campay_reference' => $response['reference'] ?? null,
                'amount'           => $item->net_pay,
                'currency'         => 'XAF',
                'recipient_number' => $number,
                'status'           => $status,
                'campay_response'  => $response,
            ]);

            $item->update([
                'payment_status'   => $status === 'successful' ? 'paid' : 'failed',
                'campay_reference' => $response['reference'] ?? null,
            ]);

            $status === 'successful' ? $results['success']++ : $results['failed']++;
        }

        $run->update(['status' => $results['failed'] === 0 ? 'paid' : 'approved']);
        return $results;
    }
}