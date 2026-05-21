<?php

namespace App\Models;

use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\PersonalAccessToken;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tasks() {
        return $this->hasMany(Task::class);
    }

    public static function register($name, $email, $password)
    {
        return self::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
        ]);
    }

    public static function login($email, $password)
    {
        $user = self::where('email', $email)->first();

        if (!$user) {
            throw new \Exception('Email not found.', 404);
        }

        if (!Hash::check($password, $user->password)) {
            throw new \Exception('Wrong password.', 401);
        }

        return $user;
    }

    public function generateTokens()
    {
        $this->tokens()->delete();

        $accessExpiry = now()->addMinutes((int) config('sanctum.expiration', 15));
        $refreshExpiry = now()->addMinutes((int) config('sanctum.rt_expiration', 60 * 24));
        $accessToken = $this->createToken('access_token',['*'],$accessExpiry)->plainTextToken;
        $refreshToken = $this->createToken('refresh_token',['*'],$refreshExpiry)->plainTextToken;

        return [
            'access_token'  => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type'    => 'Bearer',
            'expires_in'    => (int) config('sanctum.expiration', 15) * 60,
        ];
    }

    public function logout()
    {
        return $this->tokens()->delete();
    }

    public static function findRefreshToken($refreshToken)
    {
        $token = PersonalAccessToken::findToken($refreshToken);

        if (!$token || $token->name !== 'refresh_token') {
            throw new \Exception('Refresh token invalid.', 401);
        }

        if ($token->expires_at && $token->expires_at->isPast()) {
            throw new \Exception('Refresh token expired.', 401);
        }

        return $token;
    }
}
