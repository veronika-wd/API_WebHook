<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CertificateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer'],
            'course_id' => ['required', 'integer'],
        ];
    }
}
