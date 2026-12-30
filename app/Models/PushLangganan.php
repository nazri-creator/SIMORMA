<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PushLangganan extends Model
{
    protected $table = 'push_langganan';
    protected $fillable = ['id_pengguna', 'endpoint', 'endpoint_hash', 'public_key', 'auth_token'];
}