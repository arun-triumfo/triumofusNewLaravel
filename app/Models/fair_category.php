<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class fair_category extends Model
{
	use HasFactory;
	public $table = 'fair_category';
	protected $fillable = [
		'category_name',
		'status',
		'created_by',
		'updated_by',
	];
}


