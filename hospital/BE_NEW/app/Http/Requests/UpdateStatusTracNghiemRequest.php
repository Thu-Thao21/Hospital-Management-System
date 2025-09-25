<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusTracNghiemRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'  => 'required|exists:trac_nghiems,id',
            // 'status' => 'required|boolean',
        ];
    }
    public function messages()
    {
        return[
            'id.required' => 'Câu hỏi không được để trống',
            'id.exists'   => 'Câu hỏi không tồn tại trong hệ thống',
        ];
    }
}
