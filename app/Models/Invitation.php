<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = ['inviter_id','email','role_id','company_id','token','status'];

    public function inviter() {
        return $this->belongsTo(User::class,'inviter_id');
    }

    public function role() {
        return $this->belongsTo(Role::class);
    }

    public function company() {
        return $this->belongsTo(Company::class);
    }
}
