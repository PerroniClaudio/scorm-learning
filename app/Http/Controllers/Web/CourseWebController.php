<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ScormPackage;
use App\Services\ScormService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CourseWebController extends Controller
{
    use AuthorizesRequests;

    public function __construct(protected ScormService $scormService) {}

    /**
     * Display a listing of courses.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Course::with(['creator', 'scormPackages']);

        // Filter by role
        if (! $user->hasRole('admin')) {
            if ($user->hasRole('instructor')) {
                $query->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhere('is_published', true);
                });
            } else {
                // Students see only published courses and their enrollments
                $query->where('is_published', true);
                $query->with(['enrollments' => function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                }]);
            }
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }

        // Sort
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'popular':
                $query->withCount('enrollments')->orderBy('enrollments_count', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $courses = $query->withCount(['scormPackages', 'enrollments'])
            ->paginate(12)
            ->withQueryString();

        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        $this->authorize('create', Course::class);

        return view('courses.create');
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Course::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:draft,published,archived',
        ]);

        $validated['created_by'] = $request->user()->id;

        $course = Course::create($validated);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Corso creato con successo!');
    }

    /**
     * Display the specified course.
     */
    public function show(Request $request, Course $course)
    {
        $user = $request->user();

        // Check if user can view this course
        if (! $this->canViewCourse($course, $user)) {
            abort(403, 'Non autorizzato a visualizzare questo corso.');
        }

        $course->load(['creator', 'scormPackages', 'enrollments.user']);

        // Get all enrollments for statistics
        $enrollments = $course->enrollments()->with('user')->latest()->get();

        // Count completed enrollments
        $completedEnrollments = $enrollments->where('completed_at', '!=', null)->count();

        // Check if current user is enrolled
        $userEnrollment = $course->enrollments()
            ->where('user_id', $user->id)
            ->first();

        return view('courses.show', compact(
            'course',
            'userEnrollment',
            'enrollments',
            'completedEnrollments'
        ));
    }

    /**
     * Show the form for editing the course.
     */
    public function edit(Course $course)
    {
        $this->authorize('update', $course);

        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified course.
     */
    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:draft,published,archived',
        ]);

        $course->update($validated);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Corso aggiornato con successo!');
    }

    /**
     * Remove the specified course.
     */
    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Corso eliminato con successo!');
    }

    /**
     * Enroll user in course.
     */
    public function enroll(Request $request, Course $course)
    {
        $user = $request->user();

        if (! $course->isPublished()) {
            return back()->with('error', 'Il corso non è pubblicato.');
        }

        // Check if already enrolled
        $existingEnrollment = $course->enrollments()
            ->where('user_id', $user->id)
            ->first();

        if ($existingEnrollment) {
            return back()->with('error', 'Sei già iscritto a questo corso.');
        }

        $course->enrollments()->create([
            'user_id' => $user->id,
            'status' => 'enrolled',
        ]);

        return back()->with('success', 'Iscrizione al corso completata!');
    }

    /**
     * Launch SCORM package.
     */
    public function launchScorm(Request $request, Course $course, ScormPackage $scormPackage)
    {
        $user = $request->user();

        // Check if package is ready
        if (! $scormPackage->isReady()) {
            return back()->with('error', 'Il pacchetto SCORM non è pronto.');
        }

        // Admin and course creators can always launch SCORM
        $canLaunch = $user->hasRole('admin') || 
                     $course->created_by === $user->id ||
                     $user->hasRole('instructor');

        if (!$canLaunch) {
            // Check if user is enrolled (only for students)
            $enrollment = $course->enrollments()
                ->where('user_id', $user->id)
                ->first();

            if (! $enrollment) {
                return back()->with('error', 'Devi essere iscritto al corso per accedere al contenuto.');
            }

            // Mark enrollment as started if not already
            if ($enrollment->status === 'enrolled') {
                $enrollment->markAsStarted();
            }
        }

        try {
            // Redirect to the player instead of using ScormService::getLaunchUrl()
            return redirect()->route('courses.scorm.player', [
                'course' => $course->id,
                'scormPackage' => $scormPackage->id
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Errore nel lancio del contenuto: '.$e->getMessage());
        }
    }

    /**
     * Upload SCORM package to course.
     */
    public function uploadScorm(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        Log::info('SCORM Upload Started', [
            'course_id' => $course->id,
            'file_original_name' => $request->file('scorm_file')?->getClientOriginalName()
        ]);

        $validated = $request->validate([
            'scorm_file' => 'required|file|mimes:zip|max:51200', // 50MB max
            'title' => 'nullable|string|max:255',
        ]);

        Log::info('SCORM Upload Validation Passed', $validated);

        try {
            $scormPackage = $this->scormService->processScormPackage(
                $request->file('scorm_file'),
                $course->id
            );

            Log::info('SCORM Package Created', ['package_id' => $scormPackage->id]);

            // Update title if provided
            if ($validated['title']) {
                $scormPackage->update(['title' => $validated['title']]);
            }

            return back()->with('success', 'Pacchetto SCORM caricato con successo!');
        } catch (\Exception $e) {
            Log::error('SCORM Upload Failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Errore nel caricamento: '.$e->getMessage());
        }
    }

    /**
     * Show SCORM player for testing.
     */
    public function playerScorm(Request $request, Course $course, ScormPackage $scormPackage)
    {
        $user = $request->user();

        // Same authorization as launchScorm
        $canLaunch = $user->hasRole('admin') || 
                     $course->created_by === $user->id ||
                     $user->hasRole('instructor');

        if (!$canLaunch) {
            $enrollment = $course->enrollments()
                ->where('user_id', $user->id)
                ->first();

            if (! $enrollment) {
                return back()->with('error', 'Devi essere iscritto al corso per accedere al contenuto.');
            }
        }

        // Check if package is ready
        if (! $scormPackage->isReady()) {
            return back()->with('error', 'Il pacchetto SCORM non è pronto.');
        }

        // Get the direct URL to the entry point
        $baseUrl = url('storage/'.$scormPackage->extracted_path);
        $entryPoint = $scormPackage->entry_point;
        
        // Build the full content URL without additional parameters
        // The user info will be passed through the SCORM API instead
        $parsedUrl = parse_url($entryPoint);
        $path = $parsedUrl['path'] ?? $entryPoint;
        $query = $parsedUrl['query'] ?? '';
        
        $fullPath = $baseUrl.'/'.$path;
        
        if ($query) {
            $launchUrl = $fullPath.'?'.$query;
        } else {
            $launchUrl = $fullPath;
        }

        return view('scorm.player', compact('scormPackage', 'launchUrl', 'course'));
    }

    /**
     * Delete SCORM package.
     */
    public function destroyScorm(Course $course, ScormPackage $scormPackage)
    {
        $this->authorize('manageScorm', $course);

        // Ensure the SCORM package belongs to this course
        if ($scormPackage->course_id !== $course->id) {
            abort(404);
        }

        try {
            // Delete extracted files
            if ($scormPackage->extracted_path) {
                Storage::disk('public')->deleteDirectory($scormPackage->extracted_path);
            }

            // Delete ZIP file
            if ($scormPackage->file_path) {
                Storage::disk('public')->delete($scormPackage->file_path);
            }

            // Delete database record
            $scormPackage->delete();

            return back()->with('success', 'Pacchetto SCORM eliminato con successo.');
        } catch (\Exception $e) {
            Log::error('SCORM Delete Failed', [
                'package_id' => $scormPackage->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Errore nell\'eliminazione: ' . $e->getMessage());
        }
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
}
