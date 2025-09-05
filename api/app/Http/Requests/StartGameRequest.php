<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StartGameRequest extends FormRequest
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
            'activity_id' => 'required|integer|exists:woo_flipping_reward,id',
            'pattern' => 'required|in:one,more',
            'order_id' => 'required|integer|exists:woo_order,id',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'activity_id.required' => '活动ID不能为空',
            'activity_id.exists' => '活动不存在',
            'pattern.required' => '游戏模式不能为空',
            'pattern.in' => '游戏模式无效',
            'order_id.required' => '订单ID不能为空',
            'order_id.exists' => '订单不存在',
        ];
    }
}