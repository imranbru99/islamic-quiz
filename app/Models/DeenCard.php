<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeenCard extends Model
{
    protected $table = 'deen_cards';

    protected $fillable = ['question_text', 'topic', 'answer_line', 'age_band', 'points', 'checked', 'explanation'];

    protected $casts = ['checked' => 'boolean'];
}
