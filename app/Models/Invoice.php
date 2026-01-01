<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;
    protected $casts = ['items' => 'object'];
    
     public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormatDueDatesAttribute()
    {
        return Carbon::parse($this->due_dates)->isoFormat('D MMMM Y');
    }

    public function getFormatCreatedAtAttribute()
    {
        return Carbon::parse($this->created_at)->isoFormat('D MMMM Y');
    }

    public function getFormatAmountAttribute()
    {
        return 'Rp. '.number_format($this->amount, 0, ",", ".");
    }
}
