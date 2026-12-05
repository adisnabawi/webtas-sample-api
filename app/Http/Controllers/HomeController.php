<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

class HomeController extends Controller
{
    /**
     * Endpoints listed on the landing page. The interactive docs at /docs/api hold the full schemas.
     */
    private const ENDPOINTS = [
        ['POST', '/login', 'Sign in and receive an API token'],
        ['POST', '/timein/{token}', 'Record time in, or time out if a record is open'],
        ['GET', '/history/{token}', 'Attendance history with photos'],
        ['POST', '/upload/image', 'Attach a photo to your own record'],
        ['GET', '/report/download/{token}', 'Download the last 50 records as a PDF'],
        ['GET', '/profile/{token}', 'The signed-in user'],
        ['GET', '/logout/{token}', 'Revoke the token'],
    ];

    public function __invoke(): View
    {
        return view('home', [
            'endpoints' => self::ENDPOINTS,
            'apiBaseUrl' => url('/api'),
            'docsAvailable' => app()->environment('local') || Gate::allows('viewApiDocs'),
        ]);
    }
}
