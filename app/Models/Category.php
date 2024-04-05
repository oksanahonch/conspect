<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'active',
        'user_id',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function conspects()
    {
        return $this->belongsTo(Conspect::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
