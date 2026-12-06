<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Skill extends Model
{
    protected $fillable = [
        'name',
        'category',
    ];
}