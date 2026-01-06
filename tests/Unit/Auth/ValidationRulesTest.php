<?php

namespace Tests\Unit\Auth;

use Tests\TestCase;
use App\Rules\PhoneNumber;
use App\Rules\StrongPassword;
use PHPUnit\Framework\Attributes\Test;

class ValidationRulesTest extends TestCase
{
    #[Test]
    public function phone_number_rule_passes_valid_formats()
    {
        $rule = new PhoneNumber();
        
        $validNumbers = [
            '+1234567890',
            '+12345678901',  
            '+123456789012',
            '+1234567890123',
            '+12345678901234',
            '+123456789012345',
        ];

        foreach ($validNumbers as $number) {
            $failCalled = false;
            $rule->validate('phone', $number, function() use (&$failCalled) {
                $failCalled = true;
            });
            
            $this->assertFalse($failCalled, "Valid phone number {$number} should pass validation");
        }
    }

    #[Test] 
    public function strong_password_rule_passes_valid_passwords()
    {
        $rule = new StrongPassword();
        
        $validPasswords = [
            'Password123!@#',
            'SecurePass1$',
            'MyStr0ng!Pass',
            'C0mplex#Pass2024',
        ];

        foreach ($validPasswords as $password) {
            $failCalled = false;
            $rule->validate('password', $password, function() use (&$failCalled) {
                $failCalled = true;
            });
            
            $this->assertFalse($failCalled, "Valid password should pass validation");
        }
    }

    #[Test]
    public function phone_number_rule_fails_invalid_formats()
    {
        $rule = new PhoneNumber();
        
        $invalidNumbers = [
            'abc123',
            '+',
            '1234567890123456', // too long
            '', // empty
        ];

        foreach ($invalidNumbers as $number) {
            $failCalled = false;
            $rule->validate('phone', $number, function() use (&$failCalled) {
                $failCalled = true;
            });
            
            $this->assertTrue($failCalled, "Invalid phone number {$number} should fail validation");
        }
    }

    #[Test]
    public function strong_password_rule_fails_weak_passwords()
    {
        $rule = new StrongPassword();
        
        $weakPasswords = [
            '123456', // too short, no letters, no special chars
            'password', // no uppercase, no numbers, no special chars
            'PASSWORD123', // no lowercase, no special chars
            'Password!', // no numbers
        ];

        foreach ($weakPasswords as $password) {
            $failCalled = false;
            $rule->validate('password', $password, function() use (&$failCalled) {
                $failCalled = true;
            });
            
            $this->assertTrue($failCalled, "Weak password should fail validation");
        }
    }
}