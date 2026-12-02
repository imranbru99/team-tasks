<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamTask extends Model
{
    protected $table = 'team_tasks';

    protected $fillable = ['task', 'owner', 'due_on', 'blocked'];

    protected $casts = ['due_on' => 'date', 'blocked' => 'boolean'];
}
