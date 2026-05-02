<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model {
    protected $fillable = [
        'user_id','employee_id','name','email','phone','department',
        'position','base_salary','housing_allowance','transport_allowance',
        'tax_rate','pension_rate','bank_name','account_number',
        'mobile_money_number','payment_method','status'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function payrollItems() { return $this->hasMany(PayrollItem::class); }
}