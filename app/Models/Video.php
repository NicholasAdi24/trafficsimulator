<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'file_path', 'duration', 'is_tutorial'];

    public function threats()
    {
        return $this->hasMany(Threat::class);
    }

    public function attempts()
    {
        return $this->hasMany(UserAttempt::class);
    }
}