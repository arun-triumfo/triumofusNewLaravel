<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class navigation extends Model
{
	use HasFactory;
	protected $fillable = [
		'p_name',
		'p_slug',
		'p_description',
		'parent',
		'has_child',
		'banner_img',
		'banner_alt',
		'banner_title',
		'banner_shrtdesc',
		'menu_type',
		'meta_title',
		'meta_description',
		'status',
		'created_by',
		'updated_by'
	];
}


