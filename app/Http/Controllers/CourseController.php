<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Course::with(['creator', 'scormPackages']);

        // Filter by status if not admin
        if (! $user->hasRole('admin')) {
            if ($user->hasRole('instructor')) {
                // Instructors see their own courses and published courses
                $query->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhere('status', 'published');
                });
            } else {
                // Students see only published courses
                $query->where('status', 'published');
            }
        }

        $courses = $query->paginate(15);

        return response()->json($courses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        // Check permissions
        if (! $user->can('create courses')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:draft,published,archived',
        ]);

        $validated['created_by'] = $user->id;

        $course = Course::create($validated);

        return response()->json($course->load('creator'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();

        // Check if user can view this course
        if (! $this->canViewCourse($course, $user)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $course->load(['creator', 'scormPackages', 'enrollments.user']);

        return response()->json($course);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();

        // Check permissions
        if (! $this->canEditCourse($course, $user)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:draft,published,archived',
        ]);

        $course->update($validated);

        return response()->json($course->load('creator'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();

        // Check permissions
        if (! $user->can('delete courses') && $course->created_by !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $course->delete();

        return response()->json(['message' => 'Course deleted successfully']);
    }

    /**
     * Enroll a user in a course.
     */
    public function enroll(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();

        if (! $course->isPublished()) {
            return response()->json(['error' => 'Course is not published'], 400);
        }

        // Check if already enrolled
        $existingEnrollment = $course->enrollments()
            ->where('user_id', $user->id)
            ->first();

        if ($existingEnrollment) {
            return response()->json(['error' => 'Already enrolled'], 400);
        }

        $enrollment = $course->enrollments()->create([
            'user_id' => $user->id,
            'status' => 'enrolled',
        ]);

        return response()->json($enrollment, 201);
    }

    /**
     * Get enrolled courses for the authenticated user.
     */
    public function enrolled(Request $request): JsonResponse
    {
        $user = $request->user();

        $enrollments = $user->courseEnrollments()
            ->with(['course.scormPackages'])
            ->orderBy('enrolled_at', 'desc')
            ->paginate(15);

        return response()->json($enrollments);
    }

    /**
     * Check if user can view a course.
     */
    protected function canViewCourse(Course $course, $user): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($course->created_by === $user->id) {
            return true;
        }

        if ($course->isPublished()) {
            return true;
        }

        return false;
    }

    /**
     * Check if user can edit a course.
     */
    protected function canEditCourse(Course $course, $user): bool
    {
        if (! $user->can('edit courses')) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        return $course->created_by === $user->id;
    }
}
