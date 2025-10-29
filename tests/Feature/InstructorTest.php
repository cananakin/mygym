<?php

namespace Tests\Feature;

use App\Models\ClassType;
use App\Models\ScheduledClass;
use App\Models\User;
use Database\Seeders\ClassTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InstructorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_instructor_is_redirected_to_instructor_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'instructor'
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirectToRoute('instructor.dashboard');

        //$this->followingRedirects($response)- (' Hey Instructor');
    }

    public function test_instructor_can_schelude_a_class() {
        $user = User::factory()->create([
            'role' => 'instructor'
        ]);
        $this->seed(ClassTypeSeeder::class);

        $response = $this->actingAs($user)->post('instructor/schedule', [
            'class_type_id' => 1,
            'date' => '2025-10-29',
            'time' => '16:00:00'
        ]);

        $this->assertDatabaseHas('scheduled_classes', [
            'class_type_id' => ClassType::first()->id,
            'date_time' => '2025-10-29 16:00:00'
        ]);

        $response->assertRedirectToRoute('schedule.index');
        
    }

    public function test_instructor_can_cancel_class() {
        // Given
        $user = User::factory()->create([
            'role' => 'instructor'
        ]);
        $this->seed(ClassTypeSeeder::class);
        $scheduledClass = ScheduledClass::create([
            'instructor_id' => $user->id,
            'class_type_id' => ClassType::first()->id,
            'date_time' => '2025-10-29 16:00:00'
        ]);

        //When
        $response = $this->actingAs($user)
            ->delete('/instructor/schedule/'.$scheduledClass->id);

        // Then
        $this->assertDatabaseMissing('scheduled_classes', [
            'id' => $scheduledClass->id
        ]);

    }

    public function test_instructor_cannot_cancel_class_least_than_2_hours() {
        // Given
        $user = User::factory()->create([
            'role' => 'instructor'
        ]);
        $this->seed(ClassTypeSeeder::class);
        $scheduledClass = ScheduledClass::create([
            'instructor_id' => $user->id,
            'class_type_id' => ClassType::first()->id,
            'date_time' => now()->addHours(1)->minutes(0)->second(0)
        ]);
        
        $response = $this->actingAs($user)
            ->get('instructor/schedule');

        $response->assertDontSeeText('Cancel');

        //When
        $response = $this->actingAs($user)
            ->delete('/instructor/schedule/'.$scheduledClass->id);


        // Then
        $this->assertDatabaseHas('scheduled_classes', [
            'id' => $scheduledClass->id
        ]);

    }
}
