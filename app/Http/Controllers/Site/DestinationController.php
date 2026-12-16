<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function show(Destination $destination): View
    {
        abort_unless($destination->is_published, 404);

        $destination->load('media');

        return view('site.destinations.show', [
            'destination' => $destination,
            'trips' => $destination->trips()->published()->with(['destinations', 'categories', 'media'])->orderBy('sort_order')->get(),
            'activities' => $destination->activities()->published()->with(['destination', 'category', 'media'])->orderBy('sort_order')->get(),
            'others' => Destination::published()->ordered()->whereKeyNot($destination->id)->with('media')->limit(4)->get(),
        ]);
    }
}
