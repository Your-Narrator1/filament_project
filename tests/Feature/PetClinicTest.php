<?php

namespace Tests\Feature;

use App\Filament\Resources\Owners\Pages as Owners;
use App\Filament\Resources\Pets\Pages as Pets;
use App\Filament\Resources\Appointments\Pages as Appointments;
use App\Filament\Resources\Users\Pages as Users;
use App\Models\Owner;
use App\Models\Pet;
use App\Filament\Widgets\ClinicStats;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class PetClinicTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_workflow(): void
    {
        // Filament allows the default User model in local mode only.
        config(['app.env' => 'local']);
        $this->get('/admin/login')->assertOk();
        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertOk()->assertSee('PawCare')->assertSee('Clinic Management')->assertSee('Administration');

        Livewire::test(Appointments\ListAppointments::class)
            ->assertSee('No appointments found');

        foreach (['owners', 'pets', 'appointments', 'users'] as $resource) {
            $this->get("/admin/$resource")->assertOk();
        }

        Livewire::test(Owners\CreateOwner::class)
            ->fillForm([
                'name' => 'Alex Cruz',
                'contact_number' => '09123456789',
                'address' => 'Main Street',
                'active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $owner = Owner::where('name', 'Alex Cruz')->firstOrFail();

        Livewire::test(Owners\ListOwners::class)
            ->assertCanSeeTableRecords([$owner])
            ->mountTableAction('view', $owner)
            ->assertTableActionDataSet(['name' => $owner->name]);

        Livewire::test(Owners\EditOwner::class, ['record' => $owner->id])
            ->fillForm(['name' => 'Updated Owner'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Updated Owner', $owner->refresh()->name);

        Livewire::test(Pets\CreatePet::class)
            ->fillForm([
                'name' => 'Milo',
                'species' => 'Dog',
                'breed' => 'Beagle',
                'age' => 3,
                'owner_id' => $owner->id,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $pet = Pet::where('name', 'Milo')->firstOrFail();
        $this->assertTrue($pet->owner->is($owner));
        $this->assertTrue($owner->pets->contains($pet));

        Livewire::test(Pets\ListPets::class)
            ->assertCanSeeTableRecords([$pet])
            ->mountTableAction('view', $pet)
            ->assertTableActionDataSet(['name' => $pet->name]);

        Livewire::test(Pets\EditPet::class, ['record' => $pet->id])
            ->fillForm(['name' => 'Updated Pet'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Updated Pet', $pet->refresh()->name);

        Livewire::test(Appointments\CreateAppointment::class)
            ->fillForm([
                'pet_id' => $pet->id,
                'appointment_at' => today('Asia/Singapore')->setTime(10, 30)->toDateTimeString(),
                'reason' => 'Checkup',
                'status' => 'Scheduled',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $appointment = Appointment::where('reason', 'Checkup')->firstOrFail();
        $this->assertTrue($appointment->pet->is($pet));
        $this->assertTrue($pet->appointments->contains($appointment));

        Livewire::test(ClinicStats::class)
            ->assertSee('Total pets')
            ->assertSee('Total owners')
            ->assertSee('Scheduled today')
            ->assertSee('Completed visits')
            ->assertSeeTextInOrder(['Total pets', '1', 'Total owners', '1', 'Scheduled today', '1', 'Completed visits', '0']);

        Livewire::test(Appointments\ListAppointments::class)
            ->filterTable('status', 'Completed')
            ->assertCanNotSeeTableRecords([$appointment])
            ->filterTable('status', 'Scheduled')
            ->assertCanSeeTableRecords([$appointment])
            ->mountTableAction('view', $appointment)
            ->assertTableActionDataSet(['reason' => $appointment->reason]);

        Livewire::test(Appointments\EditAppointment::class, ['record' => $appointment->id])
            ->fillForm(['reason' => 'Updated Appointment', 'status' => 'Completed'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Updated Appointment', $appointment->refresh()->reason);

        Livewire::test(ClinicStats::class)
            ->assertSeeTextInOrder(['Scheduled today', '0', 'Completed visits', '1']);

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

        Livewire::test(Appointments\CreateAppointment::class)
            ->fillForm([])
            ->call('create')
            ->assertHasFormErrors(['pet_id' => 'required', 'reason' => 'required', 'appointment_at' => 'required']);

        Livewire::test(Users\CreateUser::class)
            ->fillForm(['email' => $user->email])
            ->call('create')
            ->assertHasFormErrors(['email' => 'unique', 'password' => 'required']);

        Livewire::test(Owners\EditOwner::class, ['record' => $owner->id])
            ->assertActionDisabled('delete');

        Livewire::test(Pets\EditPet::class, ['record' => $pet->id])
            ->assertActionDisabled('delete');

        Livewire::test(Appointments\EditAppointment::class, ['record' => $appointment->id])
            ->callAction('delete');
        $this->assertModelMissing($appointment);
        Livewire::test(Pets\EditPet::class, ['record' => $pet->id])
            ->callAction('delete');
        $this->assertModelMissing($pet);
        Livewire::test(Owners\EditOwner::class, ['record' => $owner->id])
            ->callAction('delete');
        $this->assertModelMissing($owner);
        Livewire::test(Users\EditUser::class, ['record' => $user->id])
            ->callAction('delete');
        $this->assertModelMissing($user);
    }
}
