<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CoursePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Tutti gli utenti autenticati possono vedere la lista dei corsi
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Course $course): bool
    {
        // Admin può vedere tutti i corsi
        if ($user->hasRole('admin')) {
            return true;
        }

        // Instructor può vedere solo i propri corsi
        if ($user->hasRole('instructor')) {
            return $course->created_by === $user->id;
        }

        // Student può vedere solo corsi pubblicati o a cui è iscritto
        if ($user->hasRole('student')) {
            return $course->is_published || $course->enrollments()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Solo admin e instructor possono creare corsi
        return $user->hasRole('admin') || $user->hasRole('instructor');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Course $course): bool
    {
        // Admin può modificare tutti i corsi
        if ($user->hasRole('admin')) {
            return true;
        }

        // Instructor può modificare solo i propri corsi
        if ($user->hasRole('instructor')) {
            return $course->created_by === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Course $course): bool
    {
        // Admin può eliminare tutti i corsi
        if ($user->hasRole('admin')) {
            return true;
        }

        // Instructor può eliminare solo i propri corsi se non hanno iscrizioni attive
        if ($user->hasRole('instructor') && $course->created_by === $user->id) {
            return $course->enrollments()->where('status', '!=', 'completed')->count() === 0;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Course $course): bool
    {
        // Solo admin può ripristinare corsi eliminati
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Course $course): bool
    {
        // Solo admin può eliminare permanentemente
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can enroll in the course.
     */
    public function enroll(User $user, Course $course): bool
    {
        // Solo studenti possono iscriversi
        if (!$user->hasRole('student')) {
            return false;
        }

        // Il corso deve essere pubblicato
        if (!$course->is_published) {
            return false;
        }

        // L'utente non deve essere già iscritto
        return !$course->enrollments()->where('user_id', $user->id)->exists();
    }

    /**
     * Determine whether the user can manage SCORM packages for the course.
     */
    public function manageScorm(User $user, Course $course): bool
    {
        // Admin può gestire SCORM per tutti i corsi
        if ($user->hasRole('admin')) {
            return true;
        }

        // Instructor può gestire SCORM solo per i propri corsi
        if ($user->hasRole('instructor')) {
            return $course->created_by === $user->id;
        }

        return false;
    }
}
