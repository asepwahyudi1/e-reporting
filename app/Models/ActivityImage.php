<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['activity_id', 'image'])]
class ActivityImage extends Model
{
    use HasFactory;

    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id');
    }
}
