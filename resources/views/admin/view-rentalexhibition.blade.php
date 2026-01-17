@extends('admin.layouts.app')

@section('title','Rental Exhibitions')

@section('breadcrumb')
<strong>Rental Exhibitions</strong>
@endsection

@section('content')
<div class="card" style="margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
	<form method="GET" action="{{ url('admin-panel/view-rentalexhibition') }}" style="display:flex; gap:8px; align-items:center;">
		<input type="text" name="search" value="{{ $search }}" placeholder="Search rentals..." style="padding:8px 12px; border:1px solid #e5e7eb; border-radius:6px; min-width:220px;">
		<select name="booth_size" style="padding:8px 12px; border:1px solid #e5e7eb; border-radius:6px; min-width:180px;">
			<option value="">All Booth Sizes</option>
			@foreach($boothSizes as $size)
				<option value="{{ $size }}" {{ $boothSizeFilter == $size ? 'selected' : '' }}>{{ $size }}</option>
			@endforeach
		</select>
		<button class="btn" type="submit" style="padding:8px 16px;">Filter</button>
		@if($search || $boothSizeFilter)
			<a href="{{ url('admin-panel/view-rentalexhibition') }}" class="btn secondary" style="padding:8px 16px;">Clear</a>
		@endif
	</form>
	<a class="btn" href="{{ url('admin-panel/create-rentalexhibition') }}">Create Rental</a>
</div>

<div class="card">
	<table class="table" id="rentals">
		<thead><tr><th>Thumbnail</th><th>SKU</th><th>Title</th><th>Description</th><th>Booth Size</th><th>URL</th><th>Leads</th><th>Clicks</th><th>Status</th><th>Actions</th></tr></thead>
		<tbody>
			@forelse($data as $row)
			<tr>
				<td>
					@if($row->thumbnail)
						<img src="{{ asset('uploads/rentalexhibition/'.$row->thumbnail) }}" alt="{{ $row->alttag }}" style="width:70px; height:70px; object-fit:cover; border-radius:6px; border:1px solid #e5e7eb;">
					@else
						<span style="color:#9ca3af;">No Image</span>
					@endif
				</td>
				<td><strong>{{ $row->skucode }}</strong></td>
				<td>{{ $row->title ?? '-' }}</td>
				<td>
					@if($row->description)
						<div style="max-width:300px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="{{ strip_tags($row->description) }}">
							{{ Str::limit(strip_tags($row->description), 50) }}
						</div>
					@else
						<span style="color:#9ca3af;">-</span>
					@endif
				</td>
				<td>{{ $row->boothsize }}</td>
				<td><a href="/{{ $row->boothsize }}-trade-show-booth/{{ strtolower($row->url) }}/" target="_blank" style="color:#0b5ed7;">{{ $row->url }}</a></td>
				@php
					$leadKey = '/'.strtolower($row->boothsize).'-trade-show-booth/'.strtolower($row->url);
					$leadTotal = $leadCounts[$leadKey] ?? 0;
				@endphp
				<td><span class="badge" style="background:#fce7f3; color:#9d174d;">{{ $leadTotal }}</span></td>
				<td><span class="badge" style="background:#e0f2fe; color:#0369a1;">{{ number_format($row->click_count ?? 0) }}</span></td>
				<td><span class="badge">{{ $row->status=='1'?'Active':'Inactive' }}</span></td>
				<td>
					<a class="btn" href="{{ url('admin-panel/edit-rentalexhibition') }}?id={{ $row->id }}" style="padding:6px 12px; font-size:13px;">Edit</a>
				</td>
			</tr>
			@empty
			<tr>
				<td colspan="10" style="text-align:center; padding:36px; color:#6b7280;">No rentals found.</td>
			</tr>
			@endforelse
		</tbody>
	</table>
</div>

<div class="card" style="margin-top:24px;">
	<div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
		<div>
			<h3 style="margin:0;">Click Statistics</h3>
			<p style="margin:4px 0 0; color:#6b7280;">Total Clicks: <strong>{{ number_format($totalClicks ?? 0) }}</strong></p>
		</div>
		<form method="GET" action="{{ url('admin-panel/view-rentalexhibition') }}" style="display:flex; gap:8px; align-items:center;">
			@if($search)
				<input type="hidden" name="search" value="{{ $search }}">
			@endif
			<select name="booth_size" style="padding:8px 12px; border:1px solid #e5e7eb; border-radius:6px; min-width:200px;">
				<option value="">All Booth Sizes</option>
				@foreach($boothSizes as $size)
					<option value="{{ $size }}" {{ $boothSizeFilter == $size ? 'selected' : '' }}>{{ $size }}</option>
				@endforeach
			</select>
			<button class="btn" type="submit" style="padding:8px 16px;">Filter</button>
		</form>
	</div>
	<table class="table">
		<thead>
			<tr>
				<th>#</th>
				<th>Thumbnail</th>
				<th>SKU</th>
				<th>Booth Size</th>
				<th>URL</th>
				<th style="text-align:center;">Leads</th>
				<th style="text-align:center;">Clicks</th>
				<th style="text-align:center;">Status</th>
			</tr>
		</thead>
		<tbody>
			@forelse($statistics as $index => $row)
			<tr>
				<td>{{ $index + 1 }}</td>
				<td>
					@if($row->thumbnail)
						<img src="{{ asset('uploads/rentalexhibition/'.$row->thumbnail) }}" alt="{{ $row->skucode }}" style="width:60px; height:60px; object-fit:cover; border-radius:6px; border:1px solid #e5e7eb;">
					@else
						<span style="color:#9ca3af;">No Image</span>
					@endif
				</td>
				<td><strong>{{ $row->skucode }}</strong></td>
				<td>{{ $row->boothsize }}</td>
				<td><a href="/{{ $row->boothsize }}-trade-show-booth/{{ strtolower($row->url) }}/" target="_blank" style="color:#0b5ed7;">{{ $row->url }}</a></td>
				@php
					$statLeadKey = '/'.strtolower($row->boothsize).'-trade-show-booth/'.strtolower($row->url);
					$statLeadTotal = $leadCounts[$statLeadKey] ?? 0;
				@endphp
				<td style="text-align:center;"><span class="badge" style="background:#fce7f3; color:#9d174d;">{{ $statLeadTotal }}</span></td>
				<td style="text-align:center;"><span class="badge" style="background:#fee2e2; color:#b91c1c;">{{ number_format($row->click_count ?? 0) }}</span></td>
				<td style="text-align:center;">
					@if($row->status == '1')
						<span class="badge" style="background:#dcfce7; color:#166534;">Active</span>
					@else
						<span class="badge" style="background:#f3f4f6; color:#6b7280;">Inactive</span>
					@endif
				</td>
			</tr>
			@empty
			<tr>
				<td colspan="8" style="text-align:center; padding:32px; color:#6b7280;">No click statistics available.</td>
			</tr>
			@endforelse
		</tbody>
	</table>
</div>
@endsection


