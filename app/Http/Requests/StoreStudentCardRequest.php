<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validate student card creation
 */
class StoreStudentCardRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'card_number' => 'required|string|unique:student_cards,card_number',
            'issue_date'  => 'required|date',
        ];
    }
}
