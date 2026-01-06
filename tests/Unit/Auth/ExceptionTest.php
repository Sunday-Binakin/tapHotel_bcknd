<?php

namespace Tests\Unit\Auth;

use Tests\TestCase;
use App\Exceptions\Auth\InvalidCredentialsException;
use App\Exceptions\Auth\InvalidTokenException;
use App\Exceptions\Auth\TokenExpiredException;
use App\Exceptions\Auth\UnauthorizedException;
use App\Exceptions\Auth\AccountDeactivatedException;
use App\Enums\HttpStatus;
use PHPUnit\Framework\Attributes\Test;

class ExceptionTest extends TestCase
{
    #[Test]
    public function invalid_credentials_exception_has_correct_properties()
    {
        $exception = new InvalidCredentialsException();
        
        $this->assertEquals('Invalid credentials provided', $exception->getMessage());
        $this->assertEquals(HttpStatus::UNAUTHORIZED->value, $exception->getStatusCode());
    }

    #[Test]
    public function invalid_token_exception_has_correct_properties()
    {
        $exception = new InvalidTokenException();
        
        $this->assertEquals('Invalid token provided', $exception->getMessage());
        $this->assertEquals(HttpStatus::BAD_REQUEST->value, $exception->getStatusCode());
    }

    #[Test]
    public function token_expired_exception_has_correct_properties()
    {
        $exception = new TokenExpiredException();
        
        $this->assertEquals('Token has expired', $exception->getMessage());
        $this->assertEquals(HttpStatus::UNAUTHORIZED->value, $exception->getStatusCode());
    }

    #[Test]
    public function unauthorized_exception_has_correct_properties()
    {
        $exception = new UnauthorizedException();
        
        $this->assertEquals('You are not authorized to perform this action', $exception->getMessage());
        $this->assertEquals(HttpStatus::FORBIDDEN->value, $exception->getStatusCode());
    }

    #[Test]
    public function account_deactivated_exception_has_correct_properties()
    {
        $exception = new AccountDeactivatedException();
        
        $this->assertEquals('Your account has been deactivated', $exception->getMessage());
        $this->assertEquals(HttpStatus::FORBIDDEN->value, $exception->getStatusCode());
    }

    #[Test]
    public function exceptions_can_accept_custom_messages()
    {
        $customMessage = 'Custom error message';
        $exception = new InvalidCredentialsException($customMessage);
        
        $this->assertEquals($customMessage, $exception->getMessage());
    }
}