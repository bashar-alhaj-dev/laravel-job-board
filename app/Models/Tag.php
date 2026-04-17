<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasUuids;

    protected $table = "tags";
    protected $fillable = ['title']; // fields that can be updated

    protected $guarded = ['id']; // can't updated/assigned (readOnly)

    public function posts() {
        return $this->belongsToMany(Post::class);
    }
}
