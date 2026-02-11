<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use Illuminate\Support\Facades\Redis;
use Illuminate\Http\JsonResponse;
use Exception;

class SemesterController extends Controller
{
    /**
     * Get list of semesters.
     * This data is highly static, therefore cached using Redis.
     */
    public function index(): JsonResponse
    {
        $cacheKey = 'univ:semesters';
        $cacheTTL = 60 * 60 * 24; // 1 day (optional)

        try {
            // Check if data exists in Redis
            if (Redis::exists($cacheKey)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Semesters retrieved successfully (from cache)',
                    'source'  => 'redis',
                    'data'    => json_decode(Redis::get($cacheKey), true),
                ], 200);
            }

            // Fetch data from database
            $semesters = Semester::select('id', 'name')
                ->orderBy('id')
                ->get();

            // Store data into Redis
            Redis::setex($cacheKey, $cacheTTL, json_encode($semesters));

            return response()->json([
                'success' => true,
                'message' => 'Semesters retrieved successfully',
                'source'  => 'mysql',
                'data'    => $semesters,
            ], 200);

        } catch (Exception $e) {
            // Handle any unexpected error
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve semester data',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
