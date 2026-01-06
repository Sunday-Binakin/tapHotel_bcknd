<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = ['name', 'description'];

    protected $keyType = 'string';
    public $incrementing = false;

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Helper methods
    public static function guest(): ?self
    {
        return self::where('name', 'guest')->first();
    }

    public static function staff(): ?self
    {
        return self::where('name', 'staff')->first();
    }

    public static function administrator(): ?self
    {
        return self::where('name', 'administrator')->first();
    }
}
