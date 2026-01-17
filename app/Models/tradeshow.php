<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tradeshow extends Model
{
	use HasFactory;

	protected $table = 'tradeshows';

	protected $fillable = [
		'event_name',
		'slug',
		'event_logo',
		'alt_tag',
		'fair_category',
		'start_date',
		'end_date',
		'country_id',
		'city_id',
		'tradshow_title',
		'description',
		'bottom_title',
		'bottom_desc',
		'meta_title',
		'meta_desc',
		'sidebarLimit',
		'status',
		'created_by',
		'updated_by'
	];

	public function city()
	{
		return $this->belongsTo(table_city::class, 'city_id');
	}

	public function country()
	{
		return $this->belongsTo(table_country::class, 'country_id');
	}
}


