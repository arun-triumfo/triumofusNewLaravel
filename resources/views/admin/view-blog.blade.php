@extends('admin.layouts.app')
@section('title','Blog')
@section('breadcrumb')<strong>Blog</strong>@endsection
@section('content')
<div class="card" style="margin-bottom:16px; display:flex; justify-content:space-between;">
	<div></div>
	<a class="btn" href="{{ url('admin-panel/create-blog') }}">Create Blog</a>
</div>
<div class="card">
	<table class="table">
		<thead>
			<tr>
				<th>Title</th>
				<th>Slug</th>
				<th>Created By</th>
				<th>Updated By</th>
				<th>Status</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
			@foreach($data as $row)
			<tr>
				<td>{{ $row->blogtitle }}</td>
				<td>{{ $row->url }}</td>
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
				<td><span class="badge">{{ $row->status=='1'?'Active':'Inactive' }}</span></td>
				<td><a class="btn" href="{{ url('admin-panel/edit-blog') }}?id={{ $row->id }}">Edit</a></td>
			</tr>
			@endforeach
		</tbody>
	</table>
</div>
@endsection


