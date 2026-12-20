<?php

namespace Tests\Feature;

use App\Filament\Resources\Courses\Pages as Courses;
use App\Filament\Resources\Students\Pages as Students;
use App\Filament\Resources\Subjects\Pages as Subjects;
use App\Filament\Resources\Users\Pages as Users;
use App\Models\Course;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_workflow(): void
    {
        // Filament allows the default User model in local mode only.
        config(['app.env' => 'local']);
        $this->get('/admin/login')->assertOk();
        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertOk();

        foreach (['courses', 'students', 'subjects', 'users'] as $resource) {
            $this->get("/admin/$resource")->assertOk();
        }

        Livewire::test(Courses\CreateCourse::class)
            ->fillForm([
                'course_code' => 'CS',
                'course_name' => 'Computer Science',
                'description' => 'Computing fundamentals',
                'status' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $course = Course::where('course_name', 'Computer Science')->firstOrFail();

        Livewire::test(Courses\ListCourses::class)
            ->assertCanSeeTableRecords([$course])
            ->mountTableAction('view', $course)
            ->assertTableActionDataSet(['course_name' => $course->course_name]);

        Livewire::test(Courses\EditCourse::class, ['record' => $course->id])
            ->fillForm(['course_name' => 'Updated Course'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Updated Course', $course->refresh()->course_name);

        Livewire::test(Students\CreateStudent::class)
            ->fillForm([
                'student_id_number' => '2026-01',
                'full_name' => 'Alex Cruz',
                'gender' => 'Male',
                'contact_number' => '09123456789',
                'year_level' => '1st Year',
                'course_id' => $course->id,
                'status' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $student = Student::where('full_name', 'Alex Cruz')->firstOrFail();
        $this->assertTrue($student->course->is($course));
        $this->assertTrue($course->students->contains($student));

        Livewire::test(Students\ListStudents::class)
            ->assertCanSeeTableRecords([$student])
            ->mountTableAction('view', $student)
            ->assertTableActionDataSet(['full_name' => $student->full_name]);

        Livewire::test(Students\EditStudent::class, ['record' => $student->id])
            ->fillForm(['full_name' => 'Updated Student'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Updated Student', $student->refresh()->full_name);

        Livewire::test(Subjects\CreateSubject::class)
            ->fillForm([
                'subject_code' => 'CS101',
                'subject_name' => 'Programming',
                'units' => 3,
                'course_id' => $course->id,
                'status' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $subject = Subject::where('subject_name', 'Programming')->firstOrFail();
        $this->assertTrue($subject->course->is($course));
        $this->assertTrue($course->subjects->contains($subject));

        Livewire::test(Subjects\ListSubjects::class)
            ->assertCanSeeTableRecords([$subject])
            ->mountTableAction('view', $subject)
            ->assertTableActionDataSet(['subject_name' => $subject->subject_name]);

        Livewire::test(Subjects\EditSubject::class, ['record' => $subject->id])
            ->fillForm(['subject_name' => 'Updated Subject'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Updated Subject', $subject->refresh()->subject_name);

        Livewire::test(Users\CreateUser::class)
            ->fillForm([
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'password' => 'ExamplePass123',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('name', 'Jane Doe')->firstOrFail();
        $this->assertTrue(Hash::check('ExamplePass123', $user->password));
        $hash = $user->password;

        Livewire::test(Users\ListUsers::class)
            ->assertCanSeeTableRecords([$user])
            ->mountTableAction('view', $user)
            ->assertTableActionDataSet(['name' => $user->name])
            ->assertDontSee($hash);

        Livewire::test(Users\EditUser::class, ['record' => $user->id])
            ->fillForm(['name' => 'Updated User', 'password' => ''])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Updated User', $user->refresh()->name);
        $this->assertSame($hash, $user->password);

        Livewire::test(Subjects\CreateSubject::class)
            ->fillForm(['units' => 0, 'subject_code' => 'CS101'])
            ->call('create')
            ->assertHasFormErrors(['units' => 'min', 'subject_code' => 'unique', 'course_id' => 'required']);

        Livewire::test(Users\CreateUser::class)
            ->fillForm(['email' => $user->email])
            ->call('create')
            ->assertHasFormErrors(['email' => 'unique', 'password' => 'required']);

        Livewire::test(Courses\EditCourse::class, ['record' => $course->id])
            ->assertActionDisabled('delete');

        Livewire::test(Students\EditStudent::class, ['record' => $student->id])
            ->callAction('delete');
        $this->assertModelMissing($student);
        Livewire::test(Subjects\EditSubject::class, ['record' => $subject->id])
            ->callAction('delete');
        $this->assertModelMissing($subject);
        Livewire::test(Courses\EditCourse::class, ['record' => $course->id])
            ->callAction('delete');
        $this->assertModelMissing($course);
        Livewire::test(Users\EditUser::class, ['record' => $user->id])
            ->callAction('delete');
        $this->assertModelMissing($user);
    }
}

