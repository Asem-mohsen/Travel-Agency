<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReviewRequest extends FormRequest
{
    use RedirectsToForm;

    protected string $formAnchor = 'write';

    protected $errorBag = 'review';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $published = fn (string $table) => Rule::exists($table, 'id')->where('status', 'published')->whereNull('deleted_at');

        return [
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'country' => ['nullable', 'string', 'max:80'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'trip_id' => ['nullable', 'integer', $published('trips')],
            'activity_id' => ['nullable', 'integer', 'prohibits:trip_id', $published('activities')],
            'title' => ['nullable', 'string', 'max:120'],
            'body' => ['required', 'string', 'min:30', 'max:3000'],
            'travelled_on' => ['nullable', 'date_format:Y-m', 'before_or_equal:'.now()->format('Y-m')],
            'privacy' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return __('site.attributes');
    }

    public function reviewData(): array
    {
        $data = $this->safe()->except('privacy');
        if (! empty($data['travelled_on'])) {
            $data['travelled_on'] = $data['travelled_on'].'-01';
        }

        return $data;
    }
}
