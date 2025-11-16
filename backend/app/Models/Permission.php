<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permissions';
    protected $primaryKey = 'permission_id';

    protected $fillable = [
        'permission_name',
        'permission_description',
        'permission_is_protected',
    ];

    protected $casts = [
        'permission_is_protected' => 'boolean',
    ];

    // Relationships
    public function users()
    {
        return $this->belongsToMany(User::class, 'users_permissions', 'permission_id', 'user_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'roles_permissions', 'permission_id', 'role_id');
    }

    public function screens()
    {
        return $this->belongsToMany(
            Screen::class, 
            'permissions_screens', 
            'permission_id', 
            'screen_id'
        )->withPivot([
            'screen_is_view',
            'screen_is_edit',
            'screen_is_add',
            'screen_is_delete',
            'screen_is_upload',
            'screen_is_download'
        ]);
    }
}