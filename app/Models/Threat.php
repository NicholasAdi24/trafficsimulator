<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Threat extends Model
{
    use HasFactory;

    protected $fillable = ['video_id', 'second_mark', 'max_score', 'pre_awareness_window', 'decrement_per_second'];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}