<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model {
    protected $fillable = [
        'payroll_item_id','campay_reference','amount',
        'currency','recipient_number','status','campay_response'
    ];

    protected $casts = ['campay_response' => 'array'];
    public function payrollItem() { return $this->belongsTo(PayrollItem::class); }
}