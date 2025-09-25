<?php

namespace App\Http\Requests\PhongKham;

use Illuminate\Foundation\Http\FormRequest;

class ChangeStatusPhongKhamRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'id' => 'required|exists:phong_khams,id'
        ];
    }
    public function messages()
    {
        return [
            'id.required' => 'ID phòng khám không được để trống.',
            'id.exists' => 'ID phòng khám không tồn tại.',
        ];
    }
}
