<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\JsonResponse;

class RegionController extends Controller
{
    /**
     * Menampilkan wilayah berdasarkan parent_id.
     * Tanpa parent_id, tampilkan provinsi.
     */
    public function index(?int $parent = null): JsonResponse
    {
        if ($parent === null) {
            $regions = Region::where('type', 'province')
                ->orderBy('name')
                ->get(['id', 'name', 'type', 'parent_id']);
        } else {
            $parentRegion = Region::findOrFail($parent);

            $regions = $parentRegion->children()
                ->orderBy('name')
                ->get(['id', 'name', 'type', 'parent_id']);
        }

        return response()->json([
            'data' => $regions,
        ]);
    }
}
