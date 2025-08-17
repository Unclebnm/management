<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuggestionResponse extends Model
{
    protected $fillable = [
        'suggestion_id',
        'manager_id',
        'response',
    ];

    public function suggestion()
    {
        return $this->belongsTo(Suggestion::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
