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
		<thead>
			<tr>
				<th>Name</th>
				<th>Slug</th>
				<th>Dates</th>
				<th>Status</th>
				<th>City</th>
				<th>Country</th>
				<th>Created By</th>
				<th>Updated By</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
			@foreach($tradeshowdata as $row)
			@php
				$startDate = \Carbon\Carbon::parse($row->start_date);
				$endDate = \Carbon\Carbon::parse($row->end_date);
				$today = \Carbon\Carbon::today();
				$formattedStartDate = $startDate->format('j F');
				$formattedEndDate = $endDate->format('j F');
				$isExpired = $endDate->lt($today);
			@endphp
			<tr>
				<td>{{ $row->event_name }}</td>
				<td>{{ $row->slug }}</td>
				<td>{{ $formattedStartDate }} - {{ $formattedEndDate }}</td>
				<td>
					@if($isExpired)
						<span class="badge" style="background:#fee2e2; color:#b91c1c;">Expired</span>
					@else
						<span class="badge" style="background:#dcfce7; color:#166534;">Upcoming</span>
					@endif
				</td>
				<td>{{ $row->city }}</td>
				<td>{{ $row->country }}</td>
				<td>
					@if($row->created_by)
						<span style="color:#6b7280; font-size:13px;">{{ $row->created_by }}</span>
					@else
						<span style="color:#9ca3af;">-</span>
					@endif
				</td>
				<td>
					@if($row->updated_by)
						<span style="color:#6b7280; font-size:13px;">{{ $row->updated_by }}</span>
					@elseif($row->created_by)
						<span style="color:#9ca3af; font-size:13px;">{{ $row->created_by }}</span>
					@else
						<span style="color:#9ca3af;">-</span>
					@endif
				</td>
				<td><a class="btn" href="{{ url('admin-panel/edit-tradeshow') }}?id={{ $row->id }}">Edit</a></td>
			</tr>
			@endforeach
		</tbody>
	</table>
</div>
@endsection


