<?php

namespace App\Http\Controllers;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

class HomeController extends Controller
{
    /**
     * Endpoints listed on the landing page. The interactive docs at /docs/api hold the full schemas.
     */
    private const ENDPOINTS = [
        ['POST', '/login', 'Sign in. Returns the token in data.token'],
        ['POST', '/timein/{token}', 'Clock in, or clock out if a record is open today'],
        ['GET', '/history/{token}', 'Your records, newest first'],
        ['POST', '/upload/image', 'Attach a photo to one of your records'],
        ['GET', '/report/download/{token}', 'Last 50 records as a PDF'],
        ['GET', '/profile/{token}', 'Your profile'],
        ['GET', '/logout/{token}', 'Revoke the token'],
    ];

    public function __invoke(): View
    {
        $appUrl = url('/mobile/index.html');

        return view('home', [
            'appUrl' => $appUrl,
            'appQrSvg' => $this->qrSvg($appUrl),
            'apiBaseUrl' => url('/api'),
            'endpoints' => self::ENDPOINTS,
            'docsAvailable' => app()->environment('local') || Gate::allows('viewApiDocs'),
            'version' => config('scramble.info.version'),
        ]);
    }

    /**
     * Render a QR code for the given URL as an inline SVG element.
     */
    private function qrSvg(string $url): string
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle(160, 1), new SvgImageBackEnd()));

        return preg_replace('/^<\?xml[^>]*\?>\s*/', '', $writer->writeString($url));
    }
}
