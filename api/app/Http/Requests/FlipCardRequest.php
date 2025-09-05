<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FlipCardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'session_id' => 'required|string',
            'card_serial_number' => 'required|integer|min:1',
            'round_number' => 'required|integer|min:1',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'session_id.required' => '游戏会话ID不能为空',
            'card_serial_number.required' => '卡牌序号不能为空',
            'card_serial_number.min' => '卡牌序号必须大于0',
            'round_number.required' => '轮次编号不能为空',
            'round_number.min' => '轮次编号必须大于0',
        ];
    }
}