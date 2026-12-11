<?php

namespace App\Http\Controllers;

use App\Services\PengunjungWebsiteService;
use App\Services\StatistikPublikService;
use Illuminate\Http\JsonResponse;

class StatistikController extends Controller {
    public function index(
        StatistikPublikService $statistics,
        PengunjungWebsiteService $visitors
    )
    {
        $snapshot = $statistics->snapshot();
        $snapshot['visitorStats'] = $visitors->ringkas();

        return view('statistik', array_merge(
            ['title' => 'Statistik DTKS | SIDKES'],
            $snapshot
        ));
    }

    public function data(
        StatistikPublikService $statistics,
        PengunjungWebsiteService $visitors
    ): JsonResponse
    {
        return response()
            ->json(array_merge(
                $statistics->snapshot(),
                ['visitorStats' => $visitors->ringkas()]
            ))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
