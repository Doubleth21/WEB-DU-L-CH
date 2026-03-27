<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tour extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id','name','description','price','max_people','duration','status'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function schedules() {
        return $this->hasMany(Schedule::class);
    }
}
