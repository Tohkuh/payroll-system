<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollRun extends Model {
    protected $fillable = [
        'title','period_month','period_year','total_amount',
        'status','created_by','approved_by','approved_at','rejection_reason'
    ];

    protected $casts = ['approved_at' => 'datetime'];

    public function items() { return $this->hasMany(PayrollItem::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
}