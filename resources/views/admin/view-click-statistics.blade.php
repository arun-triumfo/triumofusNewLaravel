@extends('admin.layouts.app')

@section('title','Click Statistics')

@section('breadcrumb')
<strong>Click Statistics</strong>
@endsection

@section('content')
<div class="card" style="margin-bottom:16px; display:flex; align-items:center; justify-content:space-between;">
	<div>
		<h3 style="margin:0 0 8px;">Total Clicks: <strong>{{ number_format($totalClicks) }}</strong></h3>
		<p style="margin:0; color:#6b7280;">View click statistics for all booth designs</p>
	</div>
	<form method="GET" action="{{ url('admin-panel/view-click-statistics') }}" style="display:inline-block;">
		<select name="booth_size" style="padding:8px 12px; border:1px solid #e5e7eb; border-radius:8px; min-width:180px;" onchange="this.form.submit()">
			<option value="">All Booth Sizes</option>
			@foreach($boothSizes as $size)
				<option value="{{ $size }}" {{ $boothSize == $size ? 'selected' : '' }}>{{ $size }}</option>
			@endforeach
		</select>
	</form>
</div>

<div class="card">
	<table class="table" id="clickStats">
		<thead>
			<tr>
				<th>S.N.</th>
				<th>Thumbnail</th>
				<th>SKU Code</th>
				<th>Booth Size</th>
				<th>URL</th>
				<th style="text-align:center;">Click Count</th>
				<th style="text-align:center;">Status</th>
			</tr>
		</thead>
		<tbody>
			@forelse($statistics as $key => $row)
				<tr>
					<td>{{ $key+1 }}</td>
					<td>
						@if($row->thumbnail)
							<img src="{{ asset('uploads/rentalexhibition')}}/{{ $row->thumbnail }}" width="60" height="60" alt="" style="object-fit: cover; border-radius: 4px; border:1px solid #e5e7eb;">
						@else
							<span style="color:#9ca3af;">No Image</span>
						@endif
					</td>
					<td><strong>{{ $row->skucode }}</strong></td>
					<td>{{ $row->boothsize }}</td>
					<td>
						<a href="/{{ $row->boothsize }}-trade-show-booth/{{ $row->url }}/" target="_blank" style="color:#0b5ed7; text-decoration:none;">
							{{ $row->url }}
						</a>
					</td>
					<td style="text-align:center;">
						<span class="badge" style="background:#e5f0ff; color:#0b5ed7; padding:6px 12px; font-size:14px; font-weight:600;">
							{{ number_format($row->click_count ?? 0) }}
						</span>
					</td>
					<td style="text-align:center;">
						@if($row->status == '1')
							<span class="badge" style="background:#d1fae5; color:#065f46; padding:4px 8px;">Active</span>
						@else
							<span class="badge" style="background:#f3f4f6; color:#6b7280; padding:4px 8px;">Inactive</span>
						@endif
					</td>
				</tr>
			@empty
				<tr>
					<td colspan="7" style="text-align:center; padding:40px; color:#6b7280;">No data found</td>
				</tr>
			@endforelse
		</tbody>
	</table>
</div>
@endsection

