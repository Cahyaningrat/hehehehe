<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'name',
        'description',
        'is_system',
        'permissions',
        'scope',
        'hierarchy_level'
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_system' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'role_user');
    }

    public function workspaceUsers()
    {
        return $this->belongsToMany(User::class, 'workspace_user', 'role_id', 'user_id')
                    ->withPivot('workspace_id');
    }

    // Scopes
    public function scopeGlobal($query)
    {
        return $query->where('scope', 'global');
    }

    public function scopeWorkspace($query)
    {
        return $query->where('scope', 'workspace');
    }

    public function scopeSystem($query)
    {
        return $query->where('is_system', true);
    }

    // Methods
    public function hasPermission($permission)
    {
        if (in_array('*', $this->permissions)) {
            return true;
        }

        return in_array($permission, $this->permissions);
    }

    public function grantPermission($permission)
    {
        $permissions = $this->permissions;
        if (!in_array($permission, $permissions)) {
            $permissions[] = $permission;
            $this->permissions = $permissions;
            $this->save();
        }
    }

    public function revokePermission($permission)
    {
        $permissions = $this->permissions;
        $this->permissions = array_values(array_diff($permissions, [$permission]));
        $this->save();
    }

    public function isHigherThan(Role $role)
    {
        return $this->hierarchy_level > $role->hierarchy_level;
    }
}