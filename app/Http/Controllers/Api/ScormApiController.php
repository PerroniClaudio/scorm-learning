<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ScormPackage;
use App\Models\ScormTracking;
use App\Models\UserCourseEnrollment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScormApiController extends Controller
{
    /**
     * Initialize SCORM session.
     */
    public function initialize(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'scorm_package_id' => 'required|exists:scorm_packages,id',
            'session_id' => 'required|string',
        ]);

        $scormPackage = ScormPackage::findOrFail($validated['scorm_package_id']);

        // Check if user is enrolled
        $enrollment = UserCourseEnrollment::where('user_id', $validated['user_id'])
            ->where('course_id', $scormPackage->course_id)
            ->first();

        if (! $enrollment) {
            return response()->json(['error' => 'Not enrolled'], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'SCORM session initialized',
            'session_id' => $validated['session_id'],
        ]);
    }

    /**
     * Get SCORM tracking value.
     */
    public function getValue(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'scorm_package_id' => 'required|exists:scorm_packages,id',
            'sco_identifier' => 'required|string',
            'element' => 'required|string',
        ]);

        $value = ScormTracking::getLatestValue(
            $validated['user_id'],
            $validated['scorm_package_id'],
            $validated['sco_identifier'],
            $validated['element']
        );

        return response()->json([
            'success' => true,
            'value' => $value,
        ]);
    }

    /**
     * Set SCORM tracking value.
     */
    public function setValue(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'scorm_package_id' => 'required|exists:scorm_packages,id',
            'sco_identifier' => 'required|string',
            'element' => 'required|string',
            'value' => 'nullable|string',
            'session_id' => 'sometimes|string',
        ]);

        ScormTracking::setValue(
            $validated['user_id'],
            $validated['scorm_package_id'],
            $validated['sco_identifier'],
            $validated['element'],
            $validated['value'] ?? null,
            $validated['session_id'] ?? null
        );

        // Update course progress based on lesson status
        if ($validated['element'] === 'cmi.core.lesson_status') {
            $this->updateCourseProgress($validated, $request);
        }

        return response()->json([
            'success' => true,
            'message' => 'Value set successfully',
        ]);
    }

    /**
     * Commit SCORM data.
     */
    public function commit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'scorm_package_id' => 'required|exists:scorm_packages,id',
            'session_id' => 'required|string',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data committed successfully',
        ]);
    }

    /**
     * Terminate SCORM session.
     */
    public function terminate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'scorm_package_id' => 'required|exists:scorm_packages,id',
            'session_id' => 'required|string',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Session terminated successfully',
        ]);
    }

    /**
     * Get last error information.
     */
    public function getLastError(): JsonResponse
    {
        return response()->json([
            'error_code' => '0',
            'error_string' => '',
            'diagnostic' => '',
        ]);
    }

    /**
     * Get error string for a given error code.
     */
    public function getErrorString(Request $request): JsonResponse
    {
        $errorCode = $request->input('error_code', '0');

        $errorStrings = [
            '0' => 'No Error',
            '101' => 'General Exception',
            '102' => 'General Initialization Failure',
            '103' => 'Already Initialized',
            '104' => 'Content Instance Terminated',
            '111' => 'General Termination Failure',
            '112' => 'Termination Before Initialization',
            '113' => 'Termination After Termination',
            '122' => 'Retrieve Data Before Initialization',
            '123' => 'Retrieve Data After Termination',
            '132' => 'Store Data Before Initialization',
            '133' => 'Store Data After Termination',
            '142' => 'Commit Before Initialization',
            '143' => 'Commit After Termination',
            '201' => 'General Argument Error',
            '301' => 'General Get Failure',
            '351' => 'General Set Failure',
            '391' => 'General Commit Failure',
            '401' => 'Undefined Data Model',
            '402' => 'Unimplemented Data Model Element',
            '403' => 'Data Model Element Value Not Initialized',
            '404' => 'Data Model Element Is Read Only',
            '405' => 'Data Model Element Is Write Only',
        ];

        return response()->json([
            'error_string' => $errorStrings[$errorCode] ?? 'Unknown Error',
        ]);
    }

    /**
     * Get diagnostic information for debugging.
     */
    public function getDiagnostic(Request $request): JsonResponse
    {
        return response()->json([
            'diagnostic' => 'SCORM API diagnostic information',
        ]);
    }

    /**
     * Update course progress based on SCORM data.
     */
    protected function updateCourseProgress(array $validated, Request $request): void
    {
        $enrollment = UserCourseEnrollment::where('user_id', $validated['user_id'])
            ->whereHas('course.scormPackages', function ($q) use ($validated) {
                $q->where('id', $validated['scorm_package_id']);
            })
            ->first();

        if (! $enrollment) {
            return;
        }

        $lessonStatus = $validated['value'];

        switch ($lessonStatus) {
            case 'completed':
            case 'passed':
                $enrollment->updateProgress(100);
                break;
            case 'incomplete':
            case 'browsed':
                $enrollment->updateProgress(50);
                break;
            case 'failed':
                $enrollment->update(['status' => 'failed']);
                break;
        }

        // Update time spent
        $timeSpent = ScormTracking::getLatestValue(
            $validated['user_id'],
            $validated['scorm_package_id'],
            $validated['sco_identifier'],
            'cmi.core.total_time'
        );

        if ($timeSpent) {
            // Convert SCORM time format to seconds
            $seconds = $this->convertScormTimeToSeconds($timeSpent);
            $enrollment->update(['time_spent' => $seconds]);
        }
    }

    /**
     * Convert SCORM time format to seconds.
     */
    protected function convertScormTimeToSeconds(string $scormTime): int
    {
        // SCORM time format: HHHH:MM:SS.SS
        if (preg_match('/^(\d{2,4}):(\d{2}):(\d{2})(?:\.(\d{2}))?$/', $scormTime, $matches)) {
            $hours = (int) $matches[1];
            $minutes = (int) $matches[2];
            $seconds = (int) $matches[3];
            $centiseconds = isset($matches[4]) ? (int) $matches[4] : 0;

            return ($hours * 3600) + ($minutes * 60) + $seconds + ($centiseconds / 100);
        }

        return 0;
    }
}
