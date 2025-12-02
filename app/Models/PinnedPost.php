<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PinnedPost extends Pivot
{
    protected $table = 'pinned_posts';
    public $timestamps = true;
}