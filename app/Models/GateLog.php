<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GateLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'permit_id',
        'action',
        'user_id',
        'notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
