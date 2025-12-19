<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'client_id',
        'invoice_date',
        'due_date',
        'total'
    ];

    public function items() {
        return $this->hasMany(InvoiceItem::class);
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }
    
}

