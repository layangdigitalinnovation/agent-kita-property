<?php

namespace App\Support;

use Illuminate\Http\Request;

/** 301s for area/type landing URLs whose slugs were cleaned up in Dec 2026. */
class LegacySlugs
{
    private const AREAS = [
        'tangerang-selatan-JSo1' => 'serpong',
        'serpong-bOfs' => 'gunung-sindur',
        'tangerang-selatan-G4GB' => 'pamulang',
        'depok-2FVE' => 'sawangan',
        'tangerang-selatan-qKJe' => 'ciputat',
        'jakarta-CMB9' => 'parung',
        'aryawangsa-d915' => 'aryawangsa',
    ];

    private const TYPES = [
        'rumah-type-9260' => 'rumah',
        'canella-type-3360' => 'gudang',
        'cordelia-type-3360' => 'tanah',
        'type-6672' => 'kavling',
        'aryasatya-type-6855' => 'ruko',
    ];

    public static function redirect(Request $request)
    {
        $area = $request->segment(2);
        $type = $request->segment(3);
        $newArea = self::AREAS[$area] ?? $area;
        $newType = $type === null ? null : (self::TYPES[$type] ?? $type);

        abort_if($newArea === $area && $newType === $type, 404);

        $query = $request->getQueryString();

        return redirect('/properti/' . $newArea . ($newType ? '/' . $newType : '') . ($query ? '?' . $query : ''), 301);
    }
}
