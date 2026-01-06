<?php

namespace Tests\Unit\Http;

use Tests\TestCase;
use App\Http\Resources\UserResource;
use App\Http\Resources\RoleResource;
use App\Models\User;
use App\Models\Role;
use PHPUnit\Framework\Attributes\Test;

class ResourceTest extends TestCase
{
    #[Test]
    public function user_resource_transforms_data_correctly()
    {
        $user = new User([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
            'is_active' => true,
        ]);
        $user->id = '123e4567-e89b-12d3-a456-426614174000';

        $resource = new UserResource($user);
        $array = $resource->toArray(request());

        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('first_name', $array);
        $this->assertArrayHasKey('last_name', $array);
        $this->assertArrayHasKey('email', $array);
        $this->assertArrayHasKey('phone', $array);
        $this->assertArrayHasKey('is_active', $array);

        $this->assertEquals('John', $array['first_name']);
        $this->assertEquals('Doe', $array['last_name']);
        $this->assertEquals('john@example.com', $array['email']);
    }

    #[Test]
    public function role_resource_transforms_data_correctly()
    {
        $role = new Role([
            'name' => 'admin',
            'description' => 'Administrator role',
        ]);
        $role->id = '123e4567-e89b-12d3-a456-426614174000';

        $resource = new RoleResource($role);
        $array = $resource->toArray(request());

        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('name', $array);
        $this->assertArrayHasKey('description', $array);

        $this->assertEquals('admin', $array['name']);
        $this->assertEquals('Administrator role', $array['description']);
    }
}