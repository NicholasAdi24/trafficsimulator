<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserClick extends Model
{
    use HasFactory;

    protected $fillable = ['attempt_id', 'click_second', 'score_awarded', 'threat_id'];

    public function attempt()
    {
        return $this->belongsTo(UserAttempt::class, 'attempt_id');
    }

    public function threat()
    {
        return $this->belongsTo(Threat::class);
    }
}