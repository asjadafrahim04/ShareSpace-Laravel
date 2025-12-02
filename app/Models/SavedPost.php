<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedPost extends Pivot
{
    protected $table = 'saved_posts';
    public $timestamps = true;
}
