<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'members';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'total_paid', 'latest_payment_date', 'is_paid_today'];
    protected $casts = [
        'is_paid_today' => 'boolean',
    ];

    // Disable timestamps since your table doesn't have created_at/updated_at columns
    public $timestamps = false;
}