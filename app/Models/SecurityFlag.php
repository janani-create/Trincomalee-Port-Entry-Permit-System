<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityFlag extends Model
{
    use HasFactory;

    protected $fillable = [
        'permit_id',
        'reason',
        'reported_by',
        'status',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
