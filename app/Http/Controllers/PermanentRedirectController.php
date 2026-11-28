<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * 301 redirect for old/duplicate URLs. The target comes from the route's "to" default,
 * "{name}" placeholders are filled from the route parameters, and the query string
 * (utm_*, gclid, ...) is kept so ad and campaign tracking still works.
 *
 *   Route::get('/ac', PermanentRedirectController::class)->defaults('to', '/ac-service-repair-kochi');
 */
class PermanentRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $route = $request->route();
        $to = (string) $route->parameter('to');

        foreach ($route->parameters() as $name => $value) {
            if ($name !== 'to' && is_scalar($value)) {
                $to = str_replace('{' . $name . '}', rawurlencode((string) $value), $to);
            }
        }

        $query = $request->getQueryString();

        return redirect()->to($to . ($query ? '?' . $query : ''), 301);
    }
}
