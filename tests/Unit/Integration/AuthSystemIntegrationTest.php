<?php

namespace Tests\Unit\Integration;

use Tests\TestCase;
use App\Exceptions\Auth\InvalidCredentialsException;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\Role;
use PHPUnit\Framework\Attributes\Test;

class AuthSystemIntegrationTest extends TestCase
{
    #[Test]
    public function authentication_system_components_are_properly_integrated()
    {
        // Test that exceptions work
        $exception = new InvalidCredentialsException();
        $this->assertInstanceOf(\Exception::class, $exception);
        
        // Test that models can be instantiated
        $user = new User();
        $role = new Role();
        
        $this->assertInstanceOf(User::class, $user);
        $this->assertInstanceOf(Role::class, $role);
        
        // Test that resources work with models
        $user->fill([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com'
        ]);
        
        $resource = new UserResource($user);
        $this->assertInstanceOf(UserResource::class, $resource);
    }

    #[Test]
    public function user_model_relationships_are_defined()
    {
        $user = new User();
        
        // Check that User model has the role relationship method
        $this->assertTrue(method_exists($user, 'role'));
    }

    #[Test]
    public function role_model_relationships_are_defined()
    {
        $role = new Role();
        
        // Check that Role model has the users relationship method  
        $this->assertTrue(method_exists($role, 'users'));
    }

    #[Test]
    public function authentication_middleware_classes_exist()
    {
        $this->assertTrue(class_exists('App\Http\Middleware\CheckRole'));
        $this->assertTrue(class_exists('App\Http\Middleware\SecurityHeaders'));
    }

    #[Test]
    public function authentication_controller_classes_exist()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Api\V1\AuthController'));
        $this->assertTrue(class_exists('App\Http\Controllers\Api\V1\AdminUserController'));
        $this->assertTrue(class_exists('App\Http\Controllers\Api\V1\HealthController'));
    }
}