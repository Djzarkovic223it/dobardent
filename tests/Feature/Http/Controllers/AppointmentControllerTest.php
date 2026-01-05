<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\AppointmentController
 */
final class AppointmentControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $appointments = Appointment::factory()->count(3)->create();

        $response = $this->get(route('appointments.index'));

        $response->assertOk();
        $response->assertViewIs('appointment.index');
        $response->assertViewHas('appointments', $appointments);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('appointments.create'));

        $response->assertOk();
        $response->assertViewIs('appointment.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\AppointmentController::class,
            'store',
            \App\Http\Requests\AppointmentStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $scheduled_at = Carbon::parse(fake()->dateTime());
        $status = fake()->randomElement(/** enum_attributes **/);
        $patient = Patient::factory()->create();
        $dentist = Dentist::factory()->create();

        $response = $this->post(route('appointments.store'), [
            'scheduled_at' => $scheduled_at->toDateTimeString(),
            'status' => $status,
            'patient_id' => $patient->id,
            'dentist_id' => $dentist->id,
        ]);

        $appointments = Appointment::query()
            ->where('scheduled_at', $scheduled_at)
            ->where('status', $status)
            ->where('patient_id', $patient->id)
            ->where('dentist_id', $dentist->id)
            ->get();
        $this->assertCount(1, $appointments);
        $appointment = $appointments->first();

        $response->assertRedirect(route('appointments.index'));
        $response->assertSessionHas('appointment.id', $appointment->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $appointment = Appointment::factory()->create();

        $response = $this->get(route('appointments.show', $appointment));

        $response->assertOk();
        $response->assertViewIs('appointment.show');
        $response->assertViewHas('appointment', $appointment);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $appointment = Appointment::factory()->create();

        $response = $this->get(route('appointments.edit', $appointment));

        $response->assertOk();
        $response->assertViewIs('appointment.edit');
        $response->assertViewHas('appointment', $appointment);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\AppointmentController::class,
            'update',
            \App\Http\Requests\AppointmentUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $appointment = Appointment::factory()->create();
        $scheduled_at = Carbon::parse(fake()->dateTime());
        $status = fake()->randomElement(/** enum_attributes **/);
        $patient = Patient::factory()->create();
        $dentist = Dentist::factory()->create();

        $response = $this->put(route('appointments.update', $appointment), [
            'scheduled_at' => $scheduled_at->toDateTimeString(),
            'status' => $status,
            'patient_id' => $patient->id,
            'dentist_id' => $dentist->id,
        ]);

        $appointment->refresh();

        $response->assertRedirect(route('appointments.index'));
        $response->assertSessionHas('appointment.id', $appointment->id);

        $this->assertEquals($scheduled_at, $appointment->scheduled_at);
        $this->assertEquals($status, $appointment->status);
        $this->assertEquals($patient->id, $appointment->patient_id);
        $this->assertEquals($dentist->id, $appointment->dentist_id);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $appointment = Appointment::factory()->create();

        $response = $this->delete(route('appointments.destroy', $appointment));

        $response->assertRedirect(route('appointments.index'));

        $this->assertModelMissing($appointment);
    }
}
