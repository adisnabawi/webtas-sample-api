<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds a "Back to home" link to the API docs page (/docs/api) rendered by Scramble.
 */
class AddHomeLinkToDocs
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $isHtml = str_contains((string) $response->headers->get('Content-Type'), 'text/html');
        $content = $response->getContent();

        if (! $isHtml || ! is_string($content) || ! str_contains($content, '</body>')) {
            return $response;
        }

        $link = view('partials.docs-home-link', ['homeUrl' => route('home')])->render();
        $response->setContent(str_replace('</body>', $link . '</body>', $content));

        return $response;
    }
}
