<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenukaranReward extends Model
{
    protected $fillable = ['nasabah_id', 'reward_id', 'poin_dipakai', 'status'];

    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }
}