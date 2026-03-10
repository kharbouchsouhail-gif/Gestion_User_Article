<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artical extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'body'];//les champs qui peuvent être remplis en masse
    protected $table = 'articale';
}
