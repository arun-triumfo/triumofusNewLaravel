@extends('admin.layouts.app')

@section('title','Rental Exhibitions')

@section('breadcrumb')
<strong>Rental Exhibitions</strong>
@endsection

@section('content')
<div class="card" style="margin-bottom:16px; display:flex; align-items:center; justify-content:space-between;">
	<div class="search"><input placeholder="Search rentals..." oninput="filterTable(this.value)"></div>
	<a class="btn" href="{{ url('admin-panel/create-rentalexhibition') }}">Create Rental</a>
</div>

<div class="card">
	<table class="table" id="rentals">
		<thead><tr><th>SKU</th><th>Boothsize</th><th>URL</th><th>Status</th><th>Actions</th></tr></thead>
		<tbody>
			@foreach($data as $row)
			<tr>
				<td>{{ $row->skucode }}</td>
				<td>{{ $row->boothsize }}</td>
				<td>{{ $row->url }}</td>
				<td><span class="badge">{{ $row->status=='1'?'Active':'Inactive' }}</span></td>
				<td>
					<a class="btn" href="{{ url('admin-panel/edit-rentalexhibition') }}?id={{ $row->id }}">Edit</a>
				</td>
			</tr>
			@endforeach
		</tbody>
	</table>
</div>

<script>
function filterTable(q){
	document.querySelectorAll('#rentals tbody tr').forEach(r=>{
		r.style.display = r.innerText.toLowerCase().includes(q.toLowerCase())? '':'none';
	});
}
</script>
@endsection


