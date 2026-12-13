<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $properties = $request->user()
            ->favoriteProperties()
            ->with(['images', 'regionRecord', 'cityRecord'])
            ->where('status', 'available')
            ->latest('properties.created_at')
            ->paginate(12);

        return view('properties.favorites', compact('properties'));
    }

    public function toggle(Request $request, Property $property): RedirectResponse
    {
        abort_unless($property->status === 'available', 404);

        $favorites = $request->user()->favoriteProperties();
        $isFavorite = $favorites->where('properties.id', $property->getKey())->exists();

        if ($isFavorite) {
            $favorites->detach($property->getKey());
        } else {
            $favorites->attach($property->getKey());
        }

        return back()->with('success', $isFavorite
            ? 'Annonce retirée de vos coups de cœur.'
            : 'Annonce ajoutée à vos coups de cœur.');
    }
}
