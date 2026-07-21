<?php

namespace App\Http\Controllers;

use App\Models\CropScan;
use App\Services\ScannerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CropScannerController extends Controller
{
    protected ScannerService $scanner;

    public function __construct(ScannerService $scanner)
    {
        $this->scanner = $scanner;
    }

    /**
     * Scanner page
     */
    public function index()
    {
        return view('scanner.index');
    }

    /**
     * Analyze scanned crop
     */
    public function analyze(Request $request)
    {
        $request->validate([
            'image' => ['required', 'string'],
        ]);

        // Remove data:image/jpeg;base64,
        $image = preg_replace(
            '/^data:image\/\w+;base64,/',
            '',
            $request->image
        );

        $result = $this->scanner->analyze($image);

        if (!$result['success']) {

    return response()->json([
        'success' => false,
        'message' => $result['message'],
        'debug' => $result['raw'] ?? null,
    ],500);

}

        $data = $result['data'];

        $severity = $data['severity'] ?? 'Unknown';

$allowedSeverity = [
    'Unknown',
    'Low',
    'Medium',
    'High',
    'Critical'
];

if (!in_array($severity, $allowedSeverity)) {
    $severity = 'Unknown';
}

        $scan = CropScan::create([

            'user_id' => Auth::id(),

            'image_path' => null,

            'crop_name' => $data['crop_name'] ?? null,

            'disease' => $data['disease'] ?? null,

            'confidence' => $data['confidence'] ?? 0,

            'severity' => $severity,

            'symptoms' => isset($data['symptoms'])
                ? json_encode($data['symptoms'])
                : null,

            'treatment' => isset($data['treatment'])
                ? json_encode($data['treatment'])
                : null,

            'prevention' => isset($data['prevention'])
                ? json_encode($data['prevention'])
                : null,

            'fertilizer' => isset($data['fertilizer'])
                ? json_encode($data['fertilizer'])
                : null,

            'notes' => $data['notes'] ?? null,

            'raw_response' => json_encode($data),

        ]);

        return response()->json([

            'success' => true,

            'scan' => $scan,

            'analysis' => $data,

        ]);
    }

    /**
     * Scan history
     */
    public function history()
    {
        $scans = CropScan::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('scanner.history', compact('scans'));
    }
}