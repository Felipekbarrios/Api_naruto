<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Naruto extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'cla',
        'olhos',
        'idade',
    ];
}
