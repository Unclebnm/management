<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'start_date',
        'end_date',
        'days',
        'type',
        'status',
    ];

    protected $dates = [
        'start_date',
        'end_date',
    ];

    /**
     * Always eager load user and role to avoid null errors in Blade.
     */
    protected $with = ['user.role'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
