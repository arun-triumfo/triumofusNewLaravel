@extends('admin.layouts.app')
@section('title','Portfolio')
@section('breadcrumb')<strong>Portfolio</strong>@endsection
@section('content')
<div class="card" style="margin-bottom:16px; display:flex; justify-content:space-between;">
	<div></div>
	<a class="btn" href="{{ url('admin-panel/create-portfolio') }}">Add Portfolio</a>
</div>
<div class="card">
	<table class="table">
		<thead><tr><th>Image</th><th>Alt</th><th>Sequence</th><th>Status</th><th>Actions</th></tr></thead>
		<tbody>
			@foreach($data as $row)
			<tr>
				<td>{{ $row->thumbnail }}</td>
				<td>{{ $row->alttag }}</td>
				<td>{{ $row->sequence }}</td>
				<td><span class="badge">{{ $row->status=='1'?'Active':'Inactive' }}</span></td>
				<td><a class="btn" href="{{ url('admin-panel/edit-portfolio') }}?id={{ $row->id }}">Edit</a></td>
			</tr>
			@endforeach
		</tbody>
	</table>
</div>
@endsection


