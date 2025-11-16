<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $table = 'user_profile';
    protected $primaryKey = 'user_profile_id';

    protected $fillable = [
        'user_id',
        'category_user_type_id',
        'category_faculty_id',
        'user_firstname',
        'user_lastname',
        'user_phone',
        'user_avatar',
        'user_sex',
        'province_id',
        'district_id',
        'ward_id',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}