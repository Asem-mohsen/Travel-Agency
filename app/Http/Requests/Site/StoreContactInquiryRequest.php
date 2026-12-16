<?php

namespace App\Http\Requests\Site;

use App\Models\ContactInquiry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactInquiryRequest extends FormRequest
{
    use RedirectsToForm;

    protected string $formAnchor = 'form';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'regex:/^\+?[\d ]{7,20}$/'],
            'topic' => ['nullable', Rule::in(ContactInquiry::TOPICS)],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'privacy' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return __('site.attributes');
    }

    public function messages(): array
    {
        return ['phone.regex' => __('site.validation.phone')];
    }
}
