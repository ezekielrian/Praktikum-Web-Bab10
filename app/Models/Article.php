<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    //kolom title dan content
    protected $fillable = ['title', 'content']; 
}
