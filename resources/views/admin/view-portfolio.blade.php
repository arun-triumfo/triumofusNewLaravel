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
				<td>
					@if($row->thumbnail)
						<img src="{{ asset('uploads/portfolio/'.$row->thumbnail) }}" alt="{{ $row->alttag }}" style="width:80px; height:80px; object-fit:cover; border-radius:6px; border:1px solid #e5e7eb;" />
					@else
						<span style="color:#9ca3af;">No Image</span>
					@endif
				</td>
				<td>{{ $row->alttag }}</td>
				<td>{{ $row->sequence }}</td>
				<td><span class="badge">{{ $row->status=='1'?'Active':'Inactive' }}</span></td>
				<td>
					<a class="btn" href="{{ url('admin-panel/edit-portfolio') }}?id={{ $row->id }}" style="padding:6px 12px; font-size:13px;">Edit</a>
					<a class="btn secondary" href="{{ url('admin-panel/delete-portfolio') }}?id={{ $row->id }}&imgid={{ $row->thumbnail }}" style="padding:6px 12px; font-size:13px; margin-left:6px;" onclick="return confirm('Are you sure you want to delete this portfolio item?');">Delete</a>
				</td>
			</tr>
			@endforeach
		</tbody>
	</table>
</div>
@endsection


