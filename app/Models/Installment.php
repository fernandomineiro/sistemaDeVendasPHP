<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Installment extends Model
{
    use HasFactory;

    protected $fillable = ['sale_id', 'amount', 'due_date', 'status'];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}