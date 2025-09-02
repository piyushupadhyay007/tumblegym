<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $table = 'leads';
    protected $guarded = array();
    //  protected $fillable = [
    //     'name',
    //     'email',
    //     'phone',
    //     'date_of_birth',
    //     'gender',
    //     'emergency_contact_phone',
    //     'address',
    //     'status',
    //     'receive_date',
    //     'child_name',
    //     'client_id',
    //     'notes',
    //     'avatar',
    // ];
}
