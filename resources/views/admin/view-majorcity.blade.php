@extends('admin.layouts.app')
@section('title','Major Cities')
@section('breadcrumb')<strong>Major Cities</strong>@endsection
@section('content')
<div class="card" style="margin-bottom:16px; display:flex; justify-content:space-between;">
	<div></div>
	<a class="btn" href="{{ url('admin-panel/create-majorcity') }}">Add City</a>
</div>
<div class="card">
	<table class="table">
		<thead><tr><th>City</th><th>URL</th><th>Status</th><th>Actions</th></tr></thead>
		<tbody>
			@foreach($data as $row)
			<tr>
				<td>{{ $row->citydisplay }}</td>
				<td>{{ $row->url }}</td>
				<td><span class="badge">{{ $row->status=='1'?'Active':'Inactive' }}</span></td>
				<td>
					<a class="btn" href="{{ url('admin-panel/edit-servicearea') }}?id={{ $row->id }}">Edit</a>
					<a class="btn" href="{{ url('admin-panel/add-faq') }}?id={{ $row->id }}">FAQ</a>
				</td>
			</tr>
			@endforeach
		</tbody>
	</table>
</div>
@endsection


