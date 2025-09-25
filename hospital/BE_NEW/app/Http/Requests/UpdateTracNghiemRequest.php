<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTracNghiemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        return [
            'id' => 'required|exists:trac_nghiems,id',
            'ten_cau_hoi' => 'required|string',
            'dap_an_1'    => 'required|string',
            'dap_an_2'    => 'required|string',
            'dap_an_3'    => 'required|string',
            'dap_an_4'    => 'required|string',
            'dap_an_dung' => 'required|integer',
            'is_view'     => 'required|integer',
        ];

    }

    public function messages()
    {
        return[
            'ten_cau_hoi.required' => 'Tên câu hỏi không được để trống',
            'ten_cau_hoi.string' => 'Tên câu hỏi phải là chuỗi ký tự',
            'dap_an_1.required' => 'Đáp án 1 không được để trống',
            'dap_an_1.string' => 'Đáp án 1 phải là chuỗi ký tự',
            'dap_an_2.required' => 'Đáp án 2 không được để trống',
            'dap_an_2.string' => 'Đáp án 2 phải là chuỗi ký tự',
            'dap_an_3.required' => 'Đáp án 3 không được để trống',
            'dap_an_3.string' => 'Đáp án 3 phải là chuỗi ký tự',
            'dap_an_4.required' => 'Đáp án 4 không được để trống',
            'dap_an_4.string' => 'Đáp án 4 phải là chuỗi ký tự',
            'dap_an_dung.required' => 'Đáp án đúng không được để trống',
            'dap_an_dung.string' => 'Đáp án đúng phải là chuỗi ký tự',
            'id.required' => 'Trắc nghiệm không được để trống',
            'id.exists'   => 'Trắc nghiệm không tồn tại trong hệ thống',
        ];
    }

    
}
