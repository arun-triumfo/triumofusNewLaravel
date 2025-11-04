<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usermaster extends Model
{
	use HasFactory;
	protected $fillable = [
		'name',
		'email',
		'phone',
		'password',
		'roleid',
		'gender',
		'status'
	];
}


