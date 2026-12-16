<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

/** Booking request for a trip or an activity. The bag name keeps its errors apart from other forms on the page. */
class StoreBookingRequest extends FormRequest
{
    use RedirectsToForm;

    protected string $formAnchor = 'book';

    protected $errorBag = 'booking';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_name' => trim((string) $this->input('customer_name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'phone' => preg_replace('/[^\d+ ]/', '', (string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^\+[\d ]{7,20}$/'],
            'country' => ['nullable', 'string', 'max:80'],
            'adults' => ['required', 'integer', 'min:1', 'max:30'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'trip_departure_id' => ['nullable', 'integer'],
            'preferred_date' => ['nullable', 'required_without:trip_departure_id', 'date', 'after:today', 'before:+2 years'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'privacy' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return __('site.attributes');
    }

    public function messages(): array
    {
        return [
            'phone.regex' => __('site.validation.phone'),
            'preferred_date.required_without' => __('site.validation.preferred_date'),
        ];
    }

    /** Fields the booking service stores. */
    public function bookingData(): array
    {
        return $this->safe()->except('privacy');
    }
}
