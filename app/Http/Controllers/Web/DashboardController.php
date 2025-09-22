<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ScormPackage;
use App\Models\User;
use App\Models\UserCourseEnrollment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the main dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        } elseif ($user->hasRole('instructor')) {
            return $this->instructorDashboard($user);
        } else {
            return $this->studentDashboard($user);
        }
    }

    /**
     * Admin dashboard with system overview.
     */
    protected function adminDashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_courses' => Course::count(),
            'scorm_packages' => ScormPackage::count(),
            'enrollments' => UserCourseEnrollment::count(),
            'published_courses' => Course::where('status', 'published')->count(),
            'active_students' => UserCourseEnrollment::where('status', 'in_progress')->distinct('user_id')->count(),
        ];

        // Corsi più popolari
        $popularCourses = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();

        // Statistiche mensili per gli ultimi 6 mesi usando Eloquent
        $monthlyEnrollments = UserCourseEnrollment::where('enrolled_at', '>=', now()->subMonths(6))
            ->get()
            ->groupBy(function ($enrollment) {
                return $enrollment->enrolled_at->format('Y-m');
            })
            ->map(function ($group) {
                return $group->count();
            })
            ->sortKeys();

        // Distribuzione degli stati dei corsi usando Eloquent
        $coursesByStatus = Course::all()->groupBy('status')->map(function ($group) {
            return $group->count();
        });

        return view('dashboard', compact(
            'stats',
            'popularCourses',
            'monthlyEnrollments',
            'coursesByStatus'
        ));
    }

    /**
     * Instructor dashboard with course management.
     */
    protected function instructorDashboard(User $user)
    {
        $myCourses = Course::where('created_by', $user->id)
            ->withCount(['enrollments', 'scormPackages'])
            ->get();

        // Statistiche dei miei corsi per la vista generale
        $stats = [
            'total_users' => User::count(),
            'total_courses' => $myCourses->count(),
            'scorm_packages' => $myCourses->sum('scorm_packages_count'),
            'enrollments' => $myCourses->sum('enrollments_count'),
            'published_courses' => $myCourses->where('status', 'published')->count(),
            'active_students' => UserCourseEnrollment::whereHas('course', function ($query) use ($user) {
                $query->where('created_by', $user->id);
            })->distinct('user_id')->count(),
        ];

        // Progressi degli studenti nei miei corsi
        $studentProgress = UserCourseEnrollment::whereHas('course', function ($query) use ($user) {
            $query->where('created_by', $user->id);
        })
            ->with(['user', 'course'])
            ->orderBy('enrolled_at', 'desc')
            ->take(10)
            ->get();

        // Corsi con più iscrizioni
        $topPerformingCourses = $myCourses->sortByDesc('enrollments_count')->take(5);

        return view('dashboard', compact(
            'stats',
            'myCourses',
            'studentProgress',
            'topPerformingCourses'
        ));
    }

    /**
     * Student dashboard with enrolled courses.
     */
    protected function studentDashboard(User $user)
    {
        $enrollments = UserCourseEnrollment::where('user_id', $user->id)
            ->with(['course.scormPackages'])
            ->orderBy('enrolled_at', 'desc')
            ->get();

        // Statistiche dello studente per la vista generale
        $stats = [
            'total_users' => User::count(),
            'total_courses' => Course::where('status', 'published')->count(),
            'scorm_packages' => $enrollments->sum(function ($enrollment) {
                return $enrollment->course->scormPackages->count();
            }),
            'enrollments' => $enrollments->where('status', 'completed')->count(), // Completati per studenti
            'published_courses' => Course::where('status', 'published')->count(),
            'active_students' => $enrollments->where('status', 'in_progress')->count(),
        ];

        // Corsi disponibili per l'iscrizione
        $availableCourses = Course::where('status', 'published')
            ->whereNotIn('id', $enrollments->pluck('course_id'))
            ->withCount('enrollments')
            ->take(6)
            ->get();

        // Progressi recenti
        $recentProgress = $enrollments->where('status', 'in_progress')
            ->sortByDesc('updated_at')
            ->take(5);

        return view('dashboard', compact(
            'stats',
            'enrollments',
            'availableCourses',
            'recentProgress'
        ));
    }

    /**
     * Get analytics data for charts.
     */
    public function analytics(Request $request)
    {
        $user = $request->user();
        $timeframe = $request->input('timeframe', '30'); // giorni

        if ($user->hasRole('admin')) {
            return $this->getAdminAnalytics($timeframe);
        } elseif ($user->hasRole('instructor')) {
            return $this->getInstructorAnalytics($user, $timeframe);
        } else {
            return $this->getStudentAnalytics($user, $timeframe);
        }
    }

    /**
     * Get admin analytics data.
     */
    protected function getAdminAnalytics($timeframe)
    {
        // Implementazione analytics admin
        return response()->json([
            'enrollments_over_time' => [],
            'course_completion_rates' => [],
            'user_activity' => [],
        ]);
    }

    /**
     * Get instructor analytics data.
     */
    protected function getInstructorAnalytics($user, $timeframe)
    {
        // Implementazione analytics istruttore
        return response()->json([
            'course_performance' => [],
            'student_progress' => [],
            'engagement_metrics' => [],
        ]);
    }

    /**
     * Get student analytics data.
     */
    protected function getStudentAnalytics($user, $timeframe)
    {
        // Implementazione analytics studente
        return response()->json([
            'learning_progress' => [],
            'time_spent' => [],
            'achievements' => [],
        ]);
    }
}
