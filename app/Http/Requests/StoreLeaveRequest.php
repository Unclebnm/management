<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequest extends FormRequest
{
    public function authorize()
    {
        // Only authenticated users can apply
        return auth()->check();
    }

    public function rules()
    {
        return [
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'type' => ['required', 'string', 'in:annual,sick,unpaid'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

