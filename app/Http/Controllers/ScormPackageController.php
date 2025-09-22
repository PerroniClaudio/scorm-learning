<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\ScormPackage;
use App\Services\ScormService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ScormPackageController extends Controller
{
    public function __construct(protected ScormService $scormService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = ScormPackage::with(['course']);

        // Filter by user permissions
        if (! $user->hasRole('admin')) {
            $query->whereHas('course', function ($q) use ($user) {
                if ($user->hasRole('instructor')) {
                    $q->where('created_by', $user->id)
                        ->orWhere('status', 'published');
                } else {
                    $q->where('status', 'published');
                }
            });
        }

        $packages = $query->paginate(15);

        return response()->json($packages);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        // Check permissions
        if (! $user->can('upload scorm packages')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'scorm_file' => 'required|file|mimes:zip|max:51200', // 50MB max
        ]);

        $course = Course::findOrFail($validated['course_id']);

        // Check if user can upload to this course
        if (! $user->hasRole('admin') && $course->created_by !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $scormPackage = $this->scormService->processScormPackage(
                $request->file('scorm_file'),
                $course->id
            );

            return response()->json($scormPackage->load('course'), 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, ScormPackage $scormPackage): JsonResponse
    {
        $user = $request->user();

        // Check permissions
        if (! $this->canViewPackage($scormPackage, $user)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $scormPackage->load(['course', 'trackingData']);

        return response()->json($scormPackage);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ScormPackage $scormPackage): JsonResponse
    {
        $user = $request->user();

        // Check permissions
        if (! $this->canEditPackage($scormPackage, $user)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
        ]);

        $scormPackage->update($validated);

        return response()->json($scormPackage->load('course'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ScormPackage $scormPackage): JsonResponse
    {
        $user = $request->user();

        // Check permissions
        if (! $this->canDeletePackage($scormPackage, $user)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Delete files
        if ($scormPackage->file_path) {
            Storage::disk('public')->delete($scormPackage->file_path);
        }

        if ($scormPackage->extracted_path) {
            Storage::disk('public')->deleteDirectory($scormPackage->extracted_path);
        }

        $scormPackage->delete();

        return response()->json(['message' => 'SCORM package deleted successfully']);
    }

    /**
     * Launch a SCORM package for learning.
     */
    public function launch(Request $request, ScormPackage $scormPackage): JsonResponse
    {
        $user = $request->user();

        // Check if package is ready
        if (! $scormPackage->isReady()) {
            return response()->json(['error' => 'SCORM package is not ready'], 400);
        }

        // Check if user is enrolled in the course
        $enrollment = $scormPackage->course->enrollments()
            ->where('user_id', $user->id)
            ->first();

        if (! $enrollment) {
            return response()->json(['error' => 'Not enrolled in this course'], 403);
        }

        // Mark enrollment as started if not already
        if ($enrollment->status === 'enrolled') {
            $enrollment->markAsStarted();
        }

        try {
            $launchUrl = $this->scormService->getLaunchUrl($scormPackage, $user->id);

            return response()->json([
                'launch_url' => $launchUrl,
                'sco_data' => $scormPackage->sco_data,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Check if user can view a package.
     */
    protected function canViewPackage(ScormPackage $scormPackage, $user): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($scormPackage->course->created_by === $user->id) {
            return true;
        }

        if ($scormPackage->course->isPublished()) {
            return true;
        }

        return false;
    }

    /**
     * Check if user can edit a package.
     */
    protected function canEditPackage(ScormPackage $scormPackage, $user): bool
    {
        if (! $user->can('edit scorm packages')) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        return $scormPackage->course->created_by === $user->id;
    }

    /**
     * Check if user can delete a package.
     */
    protected function canDeletePackage(ScormPackage $scormPackage, $user): bool
    {
        if (! $user->can('delete scorm packages')) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        return $scormPackage->course->created_by === $user->id;
    }
}
