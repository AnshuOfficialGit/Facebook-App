<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FriendRequest extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
    ];

    public function users(){
        return $this->hasOne(User::class,'id','sender_id');
    }
}
