<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Screen extends Model
{
    use HasFactory;

    protected $table = 'screens';
    protected $primaryKey = 'screen_id';

    protected $fillable = [
        'category_screen_type_id',
        'screen_parent_id',
        'screen_code',
        'screen_name',
        'screen_description',
        'screen_is_view',
        'screen_is_edit',
        'screen_is_add',
        'screen_is_delete',
        'screen_is_upload',
        'screen_is_download',
        'screen_order',
    ];

    protected $casts = [
        'screen_is_view' => 'boolean',
        'screen_is_edit' => 'boolean',
        'screen_is_add' => 'boolean',
        'screen_is_delete' => 'boolean',
        'screen_is_upload' => 'boolean',
        'screen_is_download' => 'boolean',
    ];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(Screen::class, 'screen_parent_id', 'screen_id');
    }

    public function children()
    {
        return $this->hasMany(Screen::class, 'screen_parent_id', 'screen_id')
            ->orderBy('screen_order');
    }

    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class, 
            'permissions_screens', 
            'screen_id', 
            'permission_id'
        )->withPivot([
            'screen_is_view',
            'screen_is_edit',
            'screen_is_add',
            'screen_is_delete',
            'screen_is_upload',
            'screen_is_download'
        ]);
    }

    // Helper Methods
    public function isRoot()
    {
        return is_null($this->screen_parent_id);
    }

    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    // Recursive: Lấy tất cả children và children của children
    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }
}