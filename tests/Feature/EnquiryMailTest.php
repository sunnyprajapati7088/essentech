<?php

namespace Tests\Feature;

use App\Mail\ContactAdminMail;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnquiryMailTest extends TestCase
{
    use RefreshDatabase;

    private array $form = ['name' => 'A', 'email' => 'a@example.com', 'mobile' => '9000000000', 'message' => 'LG AC'];

    public function test_enquiries_go_to_the_gmail_inbox(): void
    {
        Mail::fake();
        $this->post('/contact/store', $this->form)->assertRedirect('/contact/success');
        Mail::assertSent(ContactAdminMail::class, fn ($mail) => $mail->hasTo('infoessentechs@gmail.com'));
    }

    public function test_a_mail_failure_does_not_show_the_customer_an_error(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('535 Authentication Failed'));
        $this->post('/contact/store', $this->form)->assertRedirect('/contact/success');
        $this->assertSame(1, Contact::count());
    }
}
