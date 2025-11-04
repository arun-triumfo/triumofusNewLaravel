@extends('admin.layouts.app')

@section('title','Navigation')

@section('breadcrumb')
<strong>Navigation</strong>
@endsection

@section('content')
<div class="card" style="margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; gap:12px;">
	<div class="search">
		<input type="text" placeholder="Search pages..." oninput="filterTable(this.value)">
	</div>
	<a class="btn" href="{{ url('admin-panel/create-navigation') }}">Create Page</a>

</div>

<div class="card">
	<table class="table" id="nav-table">
		<thead>
			<tr>
				<th>Name</th>
				<th>Slug</th>
				<th>Type</th>
				<th>Status</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
			@foreach($data as $row)
			<tr>
				<td><strong>{{ $row->p_name }}</strong></td>
				<td>{{ $row->p_slug }}</td>
				<td>Main Menu</td>
				<td>
					<span class="badge">{{ $row->status == '1' ? 'Active':'Inactive' }}</span>
				</td>
				<td>
					<a class="btn" href="{{ url('admin-panel/edit-navigation') }}?id={{ $row->id }}">Edit</a>
					<a class="btn secondary" href="{{ url('delete-navigation') }}?id={{ $row->id }}&bannerimg={{ $row->banner_img }}" onclick="return confirm('Delete this page?')">Delete</a>
				</td>
			</tr>
			@php
				$children = $submenudata->where('parent', $row->id);
			@endphp
			@foreach($children as $child)
			<tr style="background:#f9fafb;">
				<td style="padding-left:32px;">↳ {{ $child->p_name }}</td>
				<td>{{ $child->p_slug }}</td>
				<td>Child of {{ $row->p_name }}</td>
				<td><span class="badge">{{ $child->status == '1' ? 'Active':'Inactive' }}</span></td>
				<td>
					<a class="btn" href="{{ url('admin-panel/edit-navigation') }}?id={{ $child->id }}">Edit</a>
					<a class="btn secondary" href="{{ url('delete-navigation') }}?id={{ $child->id }}&bannerimg={{ $child->banner_img }}" onclick="return confirm('Delete this submenu?')">Delete</a>
				</td>
			</tr>
			@endforeach
			@endforeach
		</tbody>
	</table>
</div>

<script>
	function filterTable(q) {
		const rows = document.querySelectorAll('#nav-table tbody tr');
		rows.forEach(r => {
			const text = r.innerText.toLowerCase();
			r.style.display = text.includes(q.toLowerCase()) ? '' : 'none';
		});
	}
</script>
@endsection


