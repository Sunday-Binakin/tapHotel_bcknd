<?php

namespace App\Console\Commands;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmailCommand extends Command
{
    protected $signature = 'email:test {email?}';
    protected $description = 'Test email sending';

    public function handle(): int
    {
        $email = $this->argument('email') ?? 'sundaydev4@gmail.com';

        try {
            $this->info('Sending test email to: ' . $email);

            Mail::raw('Gmail SMTP is working correctly! This is a test email from TapHotel.', function ($message) use ($email) {
                $message->to($email)
                    ->subject('Test Email - TapHotel');
            });

            $this->info('Email sent successfully! Check your inbox.');
            
            // Try sending with a user if exists
            $user = User::first();
            if ($user) {
                $this->info('Sending welcome email to first user...');
                Mail::to($user->email)->send(new WelcomeMail($user));
                $this->info('Welcome email sent to: ' . $user->email);
            }
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error sending email: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return Command::FAILURE;
        }
    }
}
