<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyAmount extends Model
{
    use HasFactory;

    protected $table = 'daily_amount';
    protected $primaryKey = 'id';
    protected $fillable = ['amount'];
}