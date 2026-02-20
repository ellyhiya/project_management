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
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_users');
    }
    public function getEngagementPercentage(int $maxComments): int
    {
        if ($maxComments === 0) return 0;
        return ($this->comments_count / $maxComments) * 100;
    }
    public function getDisplayRoleAttribute()
    {
        // Professional mapping based on your previous analytics logic
        return match ($this->email) {
            'admin@pmstudio.test' => 'Studio Director',
            'baker@pmstudio.test' => 'Baking Assistant',
            'dev@pmstudio.test'   => 'Junior Developer',
            default               => 'Studio Contributor',
        };
    }
}
