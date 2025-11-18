<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate student card update
 */
class UpdateStudentCardRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $cardId = $this->route('student_card')->id ?? null;

        return [
            'card_number' => ['required', 'string', Rule::unique('student_cards', 'card_number')->ignore($cardId)],
            'issue_date'  => 'required|date',
        ];
    }
}
