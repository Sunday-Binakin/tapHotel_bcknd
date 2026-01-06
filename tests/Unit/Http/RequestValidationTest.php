<?php

namespace Tests\Unit\Http;

use Tests\TestCase;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\Test;

class RequestValidationTest extends TestCase
{
    #[Test]
    public function register_request_validation_fails_with_invalid_data()
    {
        $data = [
            'first_name' => '',
            'last_name' => '',
            'email' => 'invalid-email',
            'phone' => 'invalid-phone',
            'password' => '123',
            'password_confirmation' => '456',
        ];

        $request = new RegisterRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('first_name', $validator->errors()->toArray());
        $this->assertArrayHasKey('last_name', $validator->errors()->toArray());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
        $this->assertArrayHasKey('password', $validator->errors()->toArray());
    }

    #[Test]
    public function login_request_validation_passes_with_valid_data()
    {
        $data = [
            'email' => 'john@example.com',
            'password' => 'SecurePass123!',
        ];

        $request = new LoginRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->passes());
    }

    #[Test]
    public function login_request_validation_fails_with_invalid_data()
    {
        $data = [
            'email' => 'invalid-email',
            'password' => '',
        ];

        $request = new LoginRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
        $this->assertArrayHasKey('password', $validator->errors()->toArray());
    }
}