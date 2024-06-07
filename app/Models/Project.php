<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_name',
        'project_template',
        'project_type',
        'phases',
        'status',

    ];

    public function projectPersons()
{
    return $this->hasMany(ProjectPerson::class);
}

}
