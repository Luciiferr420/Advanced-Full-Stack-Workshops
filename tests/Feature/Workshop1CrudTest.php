<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop1CrudTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        if (config('database.default') !== 'sqlite' ||
            config('database.connections.sqlite.database') !== ':memory:') {
            throw new \RuntimeException('Run this test with DB_CONNECTION=sqlite DB_DATABASE=:memory:.');
        }
    }

    public function test_student_can_be_created_viewed_updated_and_deleted(): void
    {
        $this->get('/students')->assertOk()->assertSee('No students found.');
        $this->get('/students/create')->assertOk()->assertSee('Create Student');

        $data = [
            'name' => 'Sample Student',
            'email' => 'student@example.test',
            'phone' => '9800000000',
            'address' => 'Sample address',
            'date_of_birth' => '2003-01-01',
        ];
        $this->post('/students', $data)->assertRedirect('/students');
        $student = Student::firstOrFail();
        $this->get('/students/'.$student->id)->assertOk()->assertSee('Sample Student');
        $this->get('/students/'.$student->id.'/edit')->assertOk()->assertSee($data['email']);
        $this->post('/students', $data)->assertSessionHasErrors('email');

        $data['name'] = 'Updated Student';
        $this->put('/students/'.$student->id, $data)->assertRedirect('/students/'.$student->id);
        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Updated Student']);

        $this->delete('/students/'.$student->id)->assertRedirect('/students');
        $this->assertModelMissing($student);
        $this->get('/students/'.$student->id)->assertNotFound();
    }

    public function test_course_can_be_created_viewed_updated_and_deleted(): void
    {
        $this->get('/courses')->assertOk()->assertSee('No courses found.');
        $this->get('/courses/create')->assertOk()->assertSee('Create Course');
        $data = [
            'name' => 'Sample Course',
            'description' => 'Web development basics',
            'duration' => 6,
            'fee' => '1500.00',
            'difficulty' => 'Medium',
            'is_active' => '1',
        ];
        $this->post('/courses', $data)->assertRedirect('/courses');
        $course = Course::firstOrFail();
        $this->get('/courses/'.$course->id)->assertOk()->assertSee('Sample Course');
        $this->get('/courses/'.$course->id.'/edit')->assertOk()->assertSee('Sample Course');

        $data['name'] = 'Updated Course';
        $data['is_active'] = '0';
        $this->put('/courses/'.$course->id, $data)->assertRedirect('/courses/'.$course->id);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Updated Course', 'is_active' => 0]);

        $this->delete('/courses/'.$course->id)->assertRedirect('/courses');
        $this->assertModelMissing($course);
        $this->get('/courses/'.$course->id)->assertNotFound();
    }

    public function test_required_values_and_course_constraints_are_validated(): void
    {
        $this->from('/students/create')->post('/students', [])
            ->assertRedirect('/students/create')->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->from('/courses/create')->post('/courses', [
            'name' => '',
            'duration' => 0,
            'fee' => -10,
            'difficulty' => 'Unknown',
            'is_active' => '1',
        ])->assertRedirect('/courses/create')
          ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

        $this->assertDatabaseCount('students', 0);
        $this->assertDatabaseCount('courses', 0);
    }
}
