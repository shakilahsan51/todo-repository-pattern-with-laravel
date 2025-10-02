<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        
        return [
            'title'    => 'required|string|max:255',
            'datetime' => 'required|date',
            'status'   => 'required|in:active,inactive',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ];
    }
}
