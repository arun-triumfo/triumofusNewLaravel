<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rentalexhibition extends Model
{
	use HasFactory;
	protected $fillable = [
		'skucode',
		'navid',
		'url',
		'boothsize',
		'boothtype',
		'thumbnail',
		'alttag',
		'metatitle',
		'metadesc',
		'title',
		'description',
		'createdby',
		'updatedby',
		'status',
		'pageurl',
		'featured',
		'city_id'
	];

	public function navigation()
	{
		return $this->belongsTo('App\\navigation');
	}
}


