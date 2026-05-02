<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollItem extends Model {
    protected $fillable = [
        'payroll_run_id','employee_id','base_salary','housing_allowance',
        'transport_allowance','gross_pay','tax_deduction','pension_deduction',
        'net_pay','payment_status','campay_reference'
    ];

    public function employee() { return $this->belongsTo(Employee::class); }
    public function payrollRun() { return $this->belongsTo(PayrollRun::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}