<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    public const TIMES = ['Morning', 'Afternoon', 'Evening (before 6 PM)'];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // allow request
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'mobile'  => 'required|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'page'    => 'nullable|string',
            'service' => 'nullable|string',
            'preferred_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:' . now('Asia/Kolkata')->toDateString()],
            'preferred_time' => ['nullable', Rule::in(self::TIMES)],
        ];
    }

    /** Validated data for the contacts table; the preferred visit time goes at the end of the message. */
    public function contactData(): array
    {
        $data = $this->validated();
        $preferred = implode(', ', array_filter([$data['preferred_date'] ?? null, $data['preferred_time'] ?? null]));
        unset($data['preferred_date'], $data['preferred_time']);

        if ($preferred !== '') {
            $data['message'] = trim(($data['message'] ?? '') . "\n\nPreferred visit: " . $preferred);
        }

        return $data;
    }
}
