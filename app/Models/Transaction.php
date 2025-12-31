<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $guarded = [];

    // Define the relationship: A transaction belongs to a member
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}