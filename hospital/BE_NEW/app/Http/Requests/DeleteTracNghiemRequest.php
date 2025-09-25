<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteTracNghiemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    
    public function rules(): array
    {
        return [
            'id' => 'required|exists:trac_nghiems,id',
        ];
    }
    public function messages()
    {
        return [
            'id.required' => 'Trắc nghiệm không được để trống',
            'id.exists'   => 'Trắc nghiệm không tồn tại trong hệ thống',
        ];
    }
}
