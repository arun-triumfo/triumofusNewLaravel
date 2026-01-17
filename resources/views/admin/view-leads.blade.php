@extends('admin.layouts.app')
@section('title','Leads')
@section('breadcrumb')<strong>Leads</strong>@endsection
@section('content')
<div class="card" style="margin-bottom:16px; display:flex; align-items:center; justify-content:space-between;">
	<div>
		<h3 style="margin:0 0 8px;">Total Leads: <strong>{{ number_format($totalLeads) }}</strong></h3>
		<p style="margin:0; color:#6b7280;">View all form submissions and leads</p>
	</div>
	<form method="GET" action="{{ url('admin-panel/view-leads') }}" style="display:inline-block;">
		<select name="form_type" style="padding:8px 12px; border:1px solid #e5e7eb; border-radius:8px; min-width:180px;" onchange="this.form.submit()">
			<option value="">All Form Types</option>
			@foreach($formTypes as $type)
				<option value="{{ $type }}" {{ $formType == $type ? 'selected' : '' }}>
					{{ ucfirst(str_replace('_', ' ', $type)) }}
				</option>
			@endforeach
		</select>
	</form>
</div>

<div class="card">
	<table class="table">
		<thead>
			<tr>
				<th>S.N.</th>
				<th>Form Type</th>
				<th>Name</th>
				<th>Email</th>
				<th>Phone</th>
				<th>Event/Booth</th>
				<th>Date</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
			@forelse($leads as $key => $lead)
			<tr>
				<td>{{ ($leads->currentPage() - 1) * $leads->perPage() + $key + 1 }}</td>
				<td>
					<span class="badge" style="background:#e5f0ff; color:#0b5ed7; padding:4px 8px; font-size:12px;">
						{{ ucfirst(str_replace('_', ' ', $lead->form_type)) }}
					</span>
				</td>
				<td><strong>{{ $lead->name ?? '-' }}</strong></td>
				<td>{{ $lead->email ?? '-' }}</td>
				<td>{{ $lead->phone ?? $lead->full_number ?? '-' }}</td>
				<td>
					@if($lead->eventname)
						{{ $lead->eventname }}
						@if($lead->boothsize)
							<br><small style="color:#6b7280;">{{ $lead->boothsize }}</small>
						@endif
					@elseif($lead->boothsize)
						{{ $lead->boothsize }}
					@else
						-
					@endif
				</td>
				<td>
					{{ $lead->created_at ? $lead->created_at->format('M d, Y') : '-' }}
					<br><small style="color:#6b7280;">{{ $lead->created_at ? $lead->created_at->format('h:i A') : '' }}</small>
				</td>
				<td>
					<a class="btn" href="{{ url('admin-panel/view-lead') }}/{{ $lead->id }}" style="padding:6px 12px; font-size:13px;">View</a>
					<a class="btn secondary" href="{{ url('admin-panel/delete-lead') }}/{{ $lead->id }}" onclick="return confirm('Are you sure you want to delete this lead?')" style="padding:6px 12px; font-size:13px; margin-left:4px;">Delete</a>
				</td>
			</tr>
			@empty
			<tr>
				<td colspan="8" style="text-align:center; padding:40px; color:#6b7280;">No leads found</td>
			</tr>
			@endforelse
		</tbody>
	</table>
	
	@if($leads->hasPages())
	<div style="margin-top:20px; display:flex; justify-content:center;">
		{{ $leads->links() }}
	</div>
	@endif
</div>
@endsection

