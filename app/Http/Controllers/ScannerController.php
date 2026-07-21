<?php

namespace App\Http\Controllers;

use App\Models\CropScan;
use App\Services\CropAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ScannerController extends Controller
{
    protected CropAnalysisService $ai;

    public function __construct(CropAnalysisService $ai)
    {
        $this->middleware('auth');

        $this->ai = $ai;
    }

    /**
     * Scanner Page
     */
    public function index()
    {
        return view('scanner.index');
    }

    /**
     * Analyze Crop
     */
    public function analyze(Request $request)
    {
        \Log::info('Scanner analyze reached');
        $request->validate([
            'image' => ['required', 'string'],
        ]);

        try {

            $imageData = $request->image;

            if (!preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid image format.',
                ], 422);
            }

            $imageData = substr($imageData, strpos($imageData, ',') + 1);
            $extension = strtolower($type[1]);

            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {

                return response()->json([
                    'success' => false,
                    'message' => 'Unsupported image type.',
                ], 422);
            }

            $decoded = base64_decode($imageData);

            if ($decoded === false) {

                return response()->json([
                    'success' => false,
                    'message' => 'Unable to decode image.',
                ], 422);
            }

            $filename = 'crop-scans/' . Str::uuid() . '.' . $extension;

            Storage::disk('public')->put($filename, $decoded);

            $publicUrl = asset('storage/' . $filename);

            /*
            |--------------------------------------------------------------------------
            | AI Analysis
            |--------------------------------------------------------------------------
            */

            $response = $this->ai->analyze($request->image);

            if (!$response['success']) {

                return response()->json($response, 500);

            }

            $analysis = $response['analysis'];

            /*
            |--------------------------------------------------------------------------
            | Save Scan History
            |--------------------------------------------------------------------------
            */

            $scan = CropScan::create([

                'user_id' => Auth::id(),

                'farm_id' => null,

                'crop_name' => $analysis['crop_name'] ?? 'Unknown',

                'crop_type' => $analysis['crop_type'] ?? null,

                'healthy' => $analysis['healthy'] ?? true,

                'disease' => $analysis['disease'] ?? null,

                'confidence' => $analysis['confidence'] ?? 0,

                'severity' => $analysis['severity'] ?? 'Low',

                'treatment' => isset($analysis['treatment'])
                    ? json_encode($analysis['treatment'])
                    : null,

                'prevention' => isset($analysis['prevention'])
                    ? json_encode($analysis['prevention'])
                    : null,

                'weather' => null,

                'temperature' => null,

                'humidity' => null,

                'ai_model' => 'gpt-4.1',

                'tokens_used' => null,

                'response_time' => null,

                'image_path' => $filename,

                'country' => Auth::user()->country,

                'state' => Auth::user()->state,

            ]);

            return response()->json([

                'success' => true,

                'scan_id' => $scan->id,

                'analysis' => $analysis,

            ]);

        } catch (\Throwable $e) {

            report($e);

            return response()->json([

                'success' => false,

                'message' => $e->getMessage(),

            ], 500);

        }
    }

    /**
     * Scan History
     */
    public function history()
    {
        $history = CropScan::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('scanner.history', compact('history'));
    }
}