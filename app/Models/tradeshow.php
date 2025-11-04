<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tradeshow extends Model
{
	use HasFactory;

	protected $table = 'tradeshows';

	public function city()
	{
		return $this->belongsTo(table_city::class, 'city_id');
	}

	public function country()
	{
		return $this->belongsTo(table_country::class, 'country_id');
	}
}


