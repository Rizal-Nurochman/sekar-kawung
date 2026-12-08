<?php

namespace App\Http\Controllers;

use App\Models\Scheme;
use Illuminate\Http\Response;

class HomeController extends Controller
{

    public function __invoke(): Response
    {
        $schemes = Scheme::with(['boundaries' => fn ($query) => $query->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        $cards = $schemes
            ->flatMap(fn (Scheme $scheme) => $scheme->boundaries)
            ->map(fn ($boundary, int $index) => [
                'title' => ($index + 1).'. '.($boundary->description),
                'body' => $boundary->about_summary,
            ])
            ->values()
            ->all();

        return response()
            ->view('landing', [
                'boundaryCards' => $cards,
            ])
            ->header('Cache-Control', 'public, max-age=0, s-maxage=3600, stale-while-revalidate=300');
    }
}
