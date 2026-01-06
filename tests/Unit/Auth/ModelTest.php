<?php

namespace Tests\Unit\Auth;

use Tests\TestCase;
use App\Models\Role;
use App\Models\User;
use App\Traits\HasUuid;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;

class ModelTest extends TestCase
{
    #[Test]
    public function role_model_has_uuid_trait()
    {
        $role = new Role();
        $this->assertContains(HasUuid::class, class_uses_recursive($role));
    }

    #[Test] 
    public function user_model_has_uuid_trait()
    {
        $user = new User();
        $this->assertContains(HasUuid::class, class_uses_recursive($user));
    }

    #[Test]
    public function role_model_has_fillable_attributes()
    {
        $role = new Role();
        $expected = ['name', 'description'];
        $this->assertEquals($expected, $role->getFillable());
    }

    #[Test]
    public function user_model_has_fillable_attributes()
    {
        $user = new User();
        $expected = [
            'role_id',
            'first_name', 
            'last_name',
            'email',
            'phone',
            'password',
            'is_active'
        ];
        $this->assertEquals($expected, $user->getFillable());
    }

    #[Test]
    public function user_model_hides_sensitive_attributes()
    {
        $user = new User();
        $this->assertContains('password', $user->getHidden());
        $this->assertContains('remember_token', $user->getHidden());
    }

    #[Test]
    public function user_model_casts_attributes_correctly()
    {
        $user = new User();
        $casts = $user->getCasts();
        
        $this->assertEquals('datetime', $casts['email_verified_at']);
        $this->assertEquals('hashed', $casts['password']);
    }
}