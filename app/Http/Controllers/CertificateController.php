<?php

namespace App\Http\Controllers;

use App\Http\Requests\CertificateRequest;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function store(CertificateRequest $request): JsonResponse
    {
        $clientId = $request->header('clientId');

        do {
            $certificateNumber = Str::random(6);
        } while (
            Certificate::where('client_id', $clientId)
                ->where('certificate_number', $certificateNumber)
                ->exists()
        );

        Certificate::create([
            'client_id' => $clientId,
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'certificate_number' => $certificateNumber,
        ]);

        return response()->json([
            'certificate_number' => $certificateNumber,
        ]);
    }

    public function check(Request $request): JsonResponse
    {
        $certificate = $request->certificate;
        $half = substr($certificate, 0, 6);
        Certificate::where('certificate_number', $half)->firstOrFail();

        if (strlen($certificate) === 12 && str_ends_with($certificate, '1')) {
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }
}
