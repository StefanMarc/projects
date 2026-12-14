<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBidRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $highestBid = $this->ad->bids()->max('amount');
        $minimum = $highestBid ?? 0;
        $price = $this->ad->price;

        return [
            'amount' => [
                'required',
                'numeric',
                'gt:' . $highestBid,
                'lte:' . $price
            ],
        ];
    }
}
