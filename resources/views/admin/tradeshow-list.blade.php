@extends('admin.layouts.app')
@section('title','Tradeshows')
@section('breadcrumb')<strong>Tradeshows</strong>@endsection
@section('content')
<div class="card" style="margin-bottom:16px; display:flex; justify-content:space-between;">
	<div></div>
	<a class="btn" href="{{ url('admin-panel/addtradeshow') }}">Add Tradeshow</a>
</div>
<div class="card">
	<table class="table">
		<thead><tr><th>Name</th><th>Slug</th><th>Dates</th><th>City</th><th>Country</th><th>Actions</th></tr></thead>
		<tbody>
			@foreach($tradeshowdata as $row)
			<tr>
				<td>{{ $row->event_name }}</td>
				<td>{{ $row->slug }}</td>
				<td>{{ $row->start_date }} - {{ $row->end_date }}</td>
				<td>{{ $row->city }}</td>
				<td>{{ $row->country }}</td>
				<td><a class="btn" href="{{ url('admin-panel/edit-tradeshow') }}?id={{ $row->id }}">Edit</a></td>
			</tr>
			@endforeach
		</tbody>
	</table>
</div>
@endsection


