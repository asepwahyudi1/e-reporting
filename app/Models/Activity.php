<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['title', 'description', 'location', 'activity_date', 'category', 'status', 'created_by'])]
class Activity extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function images()
    {
        return $this->hasMany(ActivityImage::class, 'activity_id');
    }
}
