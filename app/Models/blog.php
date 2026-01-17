<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class blog extends Model
{
	use HasFactory;
	protected $fillable = [
		'url',
		'blogtitle',
		'blogdesc',
		'blogimg',
		'alttag',
		'meta_title',
		'metadesc',
		'latestblog',
		'status',
		'created_by',
		'updated_by'
	];
}


