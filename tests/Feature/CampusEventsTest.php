<?php

namespace Tests\Feature;

use App\Filament\Resources\Events\Pages\ManageEvents;
use App\Filament\Resources\Registrations\Pages\ManageRegistrations;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Resources\Venues\Pages\ManageVenues;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Models\Venue;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class CampusEventsTest extends TestCase
{
    use RefreshDatabase;

    public function test_resource_lists_require_login_and_render_with_their_columns(): void
    {
        $lists = [
            'users' => ['ID', 'Name', 'Email', 'Organized events', 'Joined', 'Last updated'],
            'venues' => ['Name', 'Building', 'Room', 'Capacity', 'Wheelchair accessible', 'Events'],
            'events' => ['Name', 'Venue', 'Organizer', 'Starts at', 'Format', 'Published', 'Registrations'],
            'registrations' => ['Attendee', 'Email', 'Event', 'Registered on', 'Checked in', 'Added at'],
        ];

        foreach ($lists as $resource => $columns) {
            $this->get("/admin/{$resource}")->assertRedirect('/admin/login');
        }

        $this->actingAs(User::factory()->create());

        foreach ($lists as $resource => $columns) {
            $response = $this->get("/admin/{$resource}")->assertOk();

            foreach ($columns as $label) {
                $response->assertSeeText($label);
            }
        }
    }

    public function test_staff_can_create_linked_records_and_manage_registrations(): void
    {
        $organizer = User::factory()->create();
        $this->actingAs($organizer);

        Livewire::test(ManageVenues::class)
            ->callAction('create', [
                'name' => 'Science Hall',
                'building' => 'Science Center',
                'room' => '101',
                'capacity' => 60,
                'is_accessible' => true,
            ])
            ->assertHasNoFormErrors();

        $venue = Venue::sole();

        Livewire::test(ManageEvents::class)
            ->callAction('create', [
                'name' => 'Science Fair',
                'venue_id' => $venue->id,
                'organizer_id' => $organizer->id,
                'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
                'format' => 'social',
                'is_published' => true,
                'description' => 'Campus exhibits',
            ])
            ->assertHasNoFormErrors();

        $event = Event::sole();
        $this->assertTrue($event->venue->is($venue));
        $this->assertTrue($event->organizer->is($organizer));

        $registrationData = [
            'event_id' => $event->id,
            'attendee_name' => 'Demo Attendee',
            'email' => 'attendee@example.test',
            'registered_on' => today()->toDateString(),
        ];

        Livewire::test(ManageRegistrations::class)
            ->callAction('create', $registrationData)
            ->assertHasNoFormErrors()
            ->callAction('create', $registrationData)
            ->assertHasFormErrors(['email' => 'unique']);

        $registration = $event->registrations()->sole();

        Livewire::test(ManageEvents::class)
            ->assertActionHidden(TestAction::make('delete')->table($event));

        Livewire::test(ManageRegistrations::class)
            ->callAction(TestAction::make('edit')->table($registration), ['checked_in' => true])
            ->assertHasNoFormErrors();

        $this->assertTrue($registration->refresh()->checked_in);

        Livewire::test(ManageRegistrations::class)
            ->callAction(TestAction::make('delete')->table($registration));

        $this->assertModelMissing($registration);
        $this->assertDatabaseCount(Registration::class, 0);
    }

    public function test_users_resource_hashes_passwords_and_preserves_them_on_blank_edit(): void
    {
        $staff = User::factory()->create();
        $this->actingAs($staff);
        $password = str()->random(24);

        Livewire::test(ManageUsers::class)
            ->assertActionHidden(TestAction::make('delete')->table($staff))
            ->callAction('create', [
                'name' => 'Demo Organizer',
                'email' => 'organizer@example.test',
                'password' => $password,
            ])
            ->assertHasNoFormErrors();

        $organizer = User::where('email', 'organizer@example.test')->sole();
        $hash = $organizer->password;
        $this->assertTrue(Hash::check($password, $hash));

        Livewire::test(ManageUsers::class)
            ->callAction(TestAction::make('edit')->table($organizer), ['name' => 'Updated Organizer'])
            ->assertHasNoFormErrors();

        $organizer->refresh();
        $this->assertSame('Updated Organizer', $organizer->name);
        $this->assertSame($hash, $organizer->password);
    }
}
