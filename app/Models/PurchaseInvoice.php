<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class   PurchaseInvoice extends Model
{
    use HasFactory;
    protected $table = 'purchase_invoices';
    protected $fillable = [
        'supplier_name',
        'invoice_number',
        'invoice_image',
        'invoice_amount',
        'invoice_cost',
        'invoice_status',
    ];
    protected $casts = [
        'invoice_amount' => 'decimal:2',
        'invoice_cost' => 'decimal:2',
    ];

    public function getInvoiceStatusAttribute($value)
    {
        return ucfirst($value);
    }

    public function getInvoiceAmountAttribute($value)
    {
        return number_format($value, 2);
    }

    public function getInvoiceCostAttribute($value)
    {
        return number_format($value, 2);
    }

}
