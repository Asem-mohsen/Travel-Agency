<?php

namespace App\Http\Controllers\Site;

use App\Enums\Accommodation;
use App\Enums\BudgetRange;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreTripRequestRequest;
use App\Models\Destination;
use App\Services\TripRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanTripController extends Controller
{
    public function create(Request $request): View
    {
        return view('site.plan', [
            'destinations' => Destination::published()->ordered()->with('media')->get(),
            'experiences' => StoreTripRequestRequest::EXPERIENCES,
            'budgets' => BudgetRange::cases(),
            'accommodations' => Accommodation::cases(),
            // Pre-select a destination when arriving from a destination page: ?destination=luxor
            'preselected' => Destination::published()->where('slug', (string) $request->query('destination'))->value('id'),
            'active' => 'plan',
        ]);
    }

    public function store(StoreTripRequestRequest $request, TripRequestService $requests): RedirectResponse
    {
        $tripRequest = $requests->submit($request->tripRequestData(), app()->getLocale(), $request->ip());

        return redirect()->to(lroute('plan.create').'#plan')->with('plan', [
            'reference' => $tripRequest->reference,
            'email' => $tripRequest->email,
        ]);
    }
}
