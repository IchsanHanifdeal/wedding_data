<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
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

    public function isSuperAdmin(): bool
    {
        return $this->role === 'SuperAdmin';
    }

    public function isOperatorStaff(): bool
    {
        return $this->role === 'OperatorStaff';
    }

    public function laporanPernikahanCreated()
    {
        return $this->hasMany(LaporanPernikahan::class, 'created_by');
    }

    public function laporanPernikahanUpdated()
    {
        return $this->hasMany(LaporanPernikahan::class, 'updated_by');
    }

    public function laporanPernikahanValidated()
    {
        return $this->hasMany(LaporanPernikahan::class, 'validated_by');
    }

    public function migrasiLogs()
    {
        return $this->hasMany(MigrasiLog::class, 'created_by');
    }

    public function aktivitasLogs()
    {
        return $this->hasMany(AktivitasLog::class, 'user_id');
    }
}
