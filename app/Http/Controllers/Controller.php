<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * The search keyword (?q=) as a LIKE pattern, or null when it is empty.
     */
    protected function searchPattern(Request $request): ?string
    {
        // The filters are single values. A URL such as ?q[]=x did not come from the search form.
        abort_if(array_filter($request->query(), is_array(...)) !== [], 404);

        $keyword = trim((string) $request->query('q'));

        return $keyword === '' ? null : "%$keyword%";
    }
}
