<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\RolePermissionSeeder::class);
});

it('lists courses for admin users', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $courses = Course::factory()->count(3)->create();

    $response = actingAs($admin)->getJson('/api/courses');

    $response->assertSuccessful()
        ->assertJsonCount(3, 'data');
});

it('lists only published courses for students', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    Course::factory()->create(['status' => 'draft']);
    Course::factory()->create(['status' => 'published']);
    Course::factory()->create(['status' => 'archived']);

    $response = actingAs($student)->getJson('/api/courses');

    $response->assertSuccessful()
        ->assertJsonCount(1, 'data');
});

it('allows instructors to create courses', function () {
    $instructor = User::factory()->create();
    $instructor->assignRole('instructor');

    $courseData = [
        'title' => 'Test Course',
        'description' => 'Test Description',
        'status' => 'draft',
    ];

    $response = actingAs($instructor)->postJson('/api/courses', $courseData);

    $response->assertStatus(201)
        ->assertJsonFragment(['title' => 'Test Course']);

    assertDatabaseHas('courses', [
        'title' => 'Test Course',
        'created_by' => $instructor->id,
    ]);
});

it('prevents students from creating courses', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    $courseData = [
        'title' => 'Test Course',
        'description' => 'Test Description',
    ];

    $response = actingAs($student)->postJson('/api/courses', $courseData);

    $response->assertForbidden();
});

it('allows course creators to update their courses', function () {
    $instructor = User::factory()->create();
    $instructor->assignRole('instructor');

    $course = Course::factory()->create(['created_by' => $instructor->id]);

    $updateData = ['title' => 'Updated Course Title'];

    $response = actingAs($instructor)->putJson("/api/courses/{$course->id}", $updateData);

    $response->assertSuccessful()
        ->assertJsonFragment(['title' => 'Updated Course Title']);

    assertDatabaseHas('courses', [
        'id' => $course->id,
        'title' => 'Updated Course Title',
    ]);
});

it('prevents non-creators from updating courses', function () {
    $instructor1 = User::factory()->create();
    $instructor1->assignRole('instructor');

    $instructor2 = User::factory()->create();
    $instructor2->assignRole('instructor');

    $course = Course::factory()->create(['created_by' => $instructor1->id]);

    $response = actingAs($instructor2)->putJson("/api/courses/{$course->id}", [
        'title' => 'Hacked Title',
    ]);

    $response->assertForbidden();
});

it('allows course creators to delete their courses', function () {
    $instructor = User::factory()->create();
    $instructor->assignRole('instructor');

    $course = Course::factory()->create(['created_by' => $instructor->id]);

    $response = actingAs($instructor)->deleteJson("/api/courses/{$course->id}");

    $response->assertSuccessful();

    expect(Course::find($course->id))->toBeNull();
});

it('allows users to enroll in published courses', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    $course = Course::factory()->create(['status' => 'published']);

    $response = actingAs($student)->postJson("/api/courses/{$course->id}/enroll");

    $response->assertStatus(201);

    assertDatabaseHas('user_course_enrollments', [
        'user_id' => $student->id,
        'course_id' => $course->id,
        'status' => 'enrolled',
    ]);
});

it('prevents enrolling in draft courses', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    $course = Course::factory()->create(['status' => 'draft']);

    $response = actingAs($student)->postJson("/api/courses/{$course->id}/enroll");

    $response->assertStatus(400)
        ->assertJsonFragment(['error' => 'Course is not published']);
});

it('prevents duplicate enrollments', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    $course = Course::factory()->create(['status' => 'published']);

    // First enrollment
    $course->enrollments()->create([
        'user_id' => $student->id,
        'status' => 'enrolled',
    ]);

    // Attempt duplicate enrollment
    $response = actingAs($student)->postJson("/api/courses/{$course->id}/enroll");

    $response->assertStatus(400)
        ->assertJsonFragment(['error' => 'Already enrolled']);
});

it('shows enrolled courses for authenticated user', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    $course1 = Course::factory()->create(['status' => 'published']);
    $course2 = Course::factory()->create(['status' => 'published']);

    // Enroll in first course only
    $course1->enrollments()->create([
        'user_id' => $student->id,
        'status' => 'enrolled',
    ]);

    $response = actingAs($student)->getJson('/api/enrolled-courses');

    $response->assertSuccessful()
        ->assertJsonCount(1, 'data');
});

it('validates course creation data', function () {
    $instructor = User::factory()->create();
    $instructor->assignRole('instructor');

    $response = actingAs($instructor)->postJson('/api/courses', [
        'title' => '', // Invalid empty title
        'status' => 'invalid_status', // Invalid status
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'status']);
});

it('generates slug automatically from title', function () {
    $instructor = User::factory()->create();
    $instructor->assignRole('instructor');

    $response = actingAs($instructor)->postJson('/api/courses', [
        'title' => 'My Awesome Course',
        'description' => 'Test Description',
    ]);

    $response->assertStatus(201);

    assertDatabaseHas('courses', [
        'title' => 'My Awesome Course',
        'slug' => 'my-awesome-course',
    ]);
});
