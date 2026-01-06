<?php

namespace Tests\Unit\Auth;

use Tests\TestCase;
use App\Enums\HttpStatus;
use App\Constants\ResponseMessage;
use PHPUnit\Framework\Attributes\Test;

class ConstantsAndEnumsTest extends TestCase
{
    #[Test]
    public function http_status_enum_has_correct_values()
    {
        $this->assertEquals(200, HttpStatus::OK->value);
        $this->assertEquals(201, HttpStatus::CREATED->value);
        $this->assertEquals(400, HttpStatus::BAD_REQUEST->value);
        $this->assertEquals(401, HttpStatus::UNAUTHORIZED->value);
        $this->assertEquals(403, HttpStatus::FORBIDDEN->value);
        $this->assertEquals(404, HttpStatus::NOT_FOUND->value);
        $this->assertEquals(422, HttpStatus::UNPROCESSABLE_ENTITY->value);
        $this->assertEquals(500, HttpStatus::INTERNAL_SERVER_ERROR->value);
    }

    #[Test]
    public function response_message_constants_exist()
    {
        $this->assertTrue(defined('App\Constants\ResponseMessage::AUTH_LOGIN_SUCCESS'));
        $this->assertTrue(defined('App\Constants\ResponseMessage::AUTH_REGISTER_SUCCESS'));
        $this->assertTrue(defined('App\Constants\ResponseMessage::AUTH_LOGOUT_SUCCESS'));
        $this->assertTrue(defined('App\Constants\ResponseMessage::USER_PROFILE_RETRIEVED'));
        $this->assertTrue(defined('App\Constants\ResponseMessage::USER_PROFILE_UPDATED'));
    }

    #[Test]
    public function response_message_constants_have_correct_values()
    {
        $this->assertEquals('Logged in successfully.', ResponseMessage::AUTH_LOGIN_SUCCESS);
        $this->assertEquals('Account created successfully. Please verify your email.', ResponseMessage::AUTH_REGISTER_SUCCESS);
        $this->assertEquals('Logged out successfully.', ResponseMessage::AUTH_LOGOUT_SUCCESS);
        $this->assertEquals('Profile retrieved successfully.', ResponseMessage::USER_PROFILE_RETRIEVED);
        $this->assertEquals('Profile updated successfully.', ResponseMessage::USER_PROFILE_UPDATED);
    }
}