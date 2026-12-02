<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizItem extends Model
{
    protected $table = 'quiz_items';

    protected $fillable = ['question', 'answer', 'wrong', 'topic'];

    protected $casts = [];
}
