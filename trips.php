<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'destination',
        'description',
        'start_date',
        'end_date',
    ];

    // Many-to-Many relationship with User
    // public function users()
    // {
    //     return $this->belongsToMany(User::class, 'trip_user');
    // }

    public function users()
{
    return $this->belongsToMany(User::class);
}

}

