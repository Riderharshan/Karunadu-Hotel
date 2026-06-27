<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that submitting the contact form sends an email and saves the record.
     */
    public function test_contact_form_submission_sends_email()
    {
        Mail::fake();

        $response = $this->post(route('contact.submit'), [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'phone' => '1234567890',
            'subject' => 'Room Booking Inquiry',
            'message' => 'Hello, I want to book a luxury room.',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'subject' => 'Room Booking Inquiry',
            'message' => 'Hello, I want to book a luxury room.',
        ]);

        Mail::assertSent(ContactMessageMail::class, function ($mail) {
            return $mail->hasTo('harshan.tn46@gmail.com') &&
                   $mail->contactMessage->name === 'John Doe' &&
                   $mail->contactMessage->email === 'johndoe@example.com' &&
                   $mail->contactMessage->subject === 'Room Booking Inquiry';
        });
    }
}
