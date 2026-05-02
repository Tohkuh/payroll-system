<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PayrollRun;
use App\Services\AuditService;
use App\Services\CampayService;
use App\Services\PayrollService;
use Illuminate\Http\Request;

class PayrollController extends Controller {
    public function __construct(
        private PayrollService $payrollService,
        private CampayService $campay
    ) {}

    public function index() {
        $payrollRuns = PayrollRun::with(['creator', 'approver'])->latest()->paginate(10);
        return view('payroll.index', compact('payrollRuns'));
    }

    public function create() {
        return view('payroll.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title'        => 'required|string',
            'period_month' => 'required|string',
            'period_year'  => 'required|integer',
        ]);

        $run = PayrollRun::create(array_merge($data, [
            'created_by' => $request->user()->id,
            'status'     => 'draft',
        ]));

        $this->payrollService->generateItems($run);
        AuditService::log('payroll_created', 'PayrollRun', $run->id, ['title' => $run->title]);

        return redirect()->route('payroll.show', $run)->with('success', 'Payroll run created and employee items generated.');
    }

    public function show(PayrollRun $payrollRun) {
        $payrollRun->load(['items.employee', 'creator', 'approver']);
        return view('payroll.show', compact('payrollRun'));
    }

    public function submit(PayrollRun $payrollRun) {
        if ($payrollRun->status !== 'draft') {
            return back()->with('error', 'Only draft payrolls can be submitted.');
        }

        $payrollRun->update(['status' => 'pending_approval']);
        AuditService::log('payroll_submitted', 'PayrollRun', $payrollRun->id);
        return back()->with('success', 'Payroll submitted for finance approval.');
    }

    public function approve(Request $request, PayrollRun $payrollRun) {
        if ($payrollRun->status !== 'pending_approval') {
            return back()->with('error', 'Payroll is not pending approval.');
        }

        $payrollRun->update([
            'status'      => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);
        AuditService::log('payroll_approved', 'PayrollRun', $payrollRun->id);
        return back()->with('success', 'Payroll approved.');
    }

    public function reject(Request $request, PayrollRun $payrollRun) {
        $request->validate(['reason' => 'required|string']);

        if ($payrollRun->status !== 'pending_approval') {
            return back()->with('error', 'Payroll is not pending approval.');
        }

        $payrollRun->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->reason,
        ]);
        AuditService::log('payroll_rejected', 'PayrollRun', $payrollRun->id, ['reason' => $request->reason]);
        return back()->with('success', 'Payroll rejected.');
    }

    public function disburse(PayrollRun $payrollRun) {
        if ($payrollRun->status !== 'approved') {
            return back()->with('error', 'Payroll must be approved before disbursement.');
        }

        $results = $this->payrollService->disburse($payrollRun, $this->campay);
        AuditService::log('payroll_disbursed', 'PayrollRun', $payrollRun->id, $results);
        return back()->with('success', "Disbursement complete: {$results['success']} successful, {$results['failed']} failed.");
    }

    public function myPayslips(Request $request) {
        $employee = $request->user()->employee;
        $payslips = $employee
            ? $employee->payrollItems()->with('payrollRun')->latest()->paginate(12)
            : collect();

        return view('employee.payslips', compact('employee', 'payslips'));
    }
}
