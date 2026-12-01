<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'tags';

    protected $fillable = ['name', 'user_id'];

    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function links() {
        return $this->belongsToMany(Link::class);
    }
}
