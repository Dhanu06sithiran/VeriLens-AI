<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalysisHistory extends Model
{
    protected $fillable = ['user_id', 'input_type', 'content', 'real_percentage', 'fake_percentage', 'confidence_score', 'explanation', 'result'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
