<?php

namespace App\Http\Requests\Site;

use App\Enums\Accommodation;
use App\Enums\BudgetRange;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTripRequestRequest extends FormRequest
{
    use RedirectsToForm;

    protected string $formAnchor = 'plan';

    public const EXPERIENCES = ['temples', 'nile_cruise', 'desert', 'diving', 'beach', 'food', 'family', 'adventure', 'photography'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'phone' => preg_replace('/[^\d+ ]/', '', (string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'destinations' => ['required_without:other_destinations', 'array', 'max:8'],
            'destinations.*' => ['integer', Rule::exists('destinations', 'id')->where('is_published', true)->whereNull('deleted_at')],
            'other_destinations' => ['nullable', 'string', 'max:255'],
            'experiences' => ['nullable', 'array', 'max:9'],
            'experiences.*' => ['string', Rule::in(self::EXPERIENCES)],
            'arrival_date' => ['required', 'date', 'after:today', 'before:+2 years'],
            'departure_date' => ['required', 'date', 'after:arrival_date', 'before:+2 years'],
            'adults' => ['required', 'integer', 'min:1', 'max:50'],
            'children' => ['nullable', 'integer', 'min:0', 'max:30'],
            'budget_range' => ['required', Rule::enum(BudgetRange::class)],
            'accommodation' => ['nullable', Rule::enum(Accommodation::class)],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^\+[\d ]{7,20}$/'],
            'requirements' => ['nullable', 'string', 'max:3000'],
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
            'destinations.required_without' => __('site.validation.destinations'),
        ];
    }

    public function tripRequestData(): array
    {
        $data = $this->safe()->except('privacy');
        $data['children'] ??= 0;
        // Experiences are stored as readable labels so staff see them as written.
        $data['experiences'] = collect($data['experiences'] ?? [])->map(fn ($key) => __('site.plan.experiences.'.$key, [], 'en'))->all();

        return $data;
    }
}
