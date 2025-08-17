<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeaveStatusRequest extends FormRequest
{
    public function authorize()
    {
        // Only managers or admins can approve/reject
        return auth()->user()->role->name === 'Manager' || auth()->user()->role->name === 'Admin';
    }

    public function rules()
    {
        return [
            'status' => ['required', 'string', 'in:approved,rejected'],
        ];
    }
}

