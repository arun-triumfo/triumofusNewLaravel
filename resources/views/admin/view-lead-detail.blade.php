@extends('admin.layouts.app')
@section('title','Lead Details')
@section('breadcrumb')<strong>Lead Details</strong>@endsection
@section('content')

<style>
.detail-section { margin-bottom: 24px; }
.detail-label { font-weight: 600; color: #374151; margin-bottom: 6px; display: block; }
.detail-value { color: #6b7280; padding: 8px 12px; background: #f9fafb; border-radius: 6px; }
</style>

<div class="card" style="margin-bottom:16px;">
	<div style="display:flex; justify-content:space-between; align-items:center;">
		<div>
			<h3 style="margin:0 0 8px;">Lead Details</h3>
			<p style="margin:0; color:#6b7280;">Form submission information</p>
		</div>
		<div>
			<a href="{{ url('admin-panel/view-leads') }}" class="btn secondary" style="padding:8px 16px;">Back to Leads</a>
		</div>
	</div>
</div>

<div class="card">
	<div style="display:grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
		<div class="detail-section">
			<span class="detail-label">Form Type</span>
			<div class="detail-value">
				<span class="badge" style="background:#e5f0ff; color:#0b5ed7; padding:4px 8px;">
					{{ ucfirst(str_replace('_', ' ', $lead->form_type)) }}
				</span>
			</div>
		</div>
		
		<div class="detail-section">
			<span class="detail-label">Submitted Date</span>
			<div class="detail-value">
				{{ $lead->created_at ? $lead->created_at->format('M d, Y h:i A') : '-' }}
			</div>
		</div>
		
		<div class="detail-section">
			<span class="detail-label">Name</span>
			<div class="detail-value">{{ $lead->name ?? '-' }}</div>
		</div>
		
		<div class="detail-section">
			<span class="detail-label">Email</span>
			<div class="detail-value">
				@if($lead->email)
					<a href="mailto:{{ $lead->email }}" style="color:#0b5ed7;">{{ $lead->email }}</a>
				@else
					-
				@endif
			</div>
		</div>
		
		<div class="detail-section">
			<span class="detail-label">Phone</span>
			<div class="detail-value">
				@if($lead->phone)
					<a href="tel:{{ $lead->phone }}" style="color:#0b5ed7;">{{ $lead->phone }}</a>
				@elseif($lead->full_number)
					<a href="tel:{{ $lead->full_number }}" style="color:#0b5ed7;">{{ $lead->full_number }}</a>
				@else
					-
				@endif
			</div>
		</div>
		
		@if($lead->country)
		<div class="detail-section">
			<span class="detail-label">Country</span>
			<div class="detail-value">{{ $lead->country }}</div>
		</div>
		@endif
		
		@if($lead->eventname)
		<div class="detail-section">
			<span class="detail-label">Event Name</span>
			<div class="detail-value">{{ $lead->eventname }}</div>
		</div>
		@endif
		
		@if($lead->eventcity)
		<div class="detail-section">
			<span class="detail-label">Event City</span>
			<div class="detail-value">{{ $lead->eventcity }}</div>
		</div>
		@endif
		
		@if($lead->boothsize)
		<div class="detail-section">
			<span class="detail-label">Booth Size</span>
			<div class="detail-value">{{ $lead->boothsize }}</div>
		</div>
		@endif
		
		@if($lead->budget)
		<div class="detail-section">
			<span class="detail-label">Budget</span>
			<div class="detail-value">{{ $lead->budget }}</div>
		</div>
		@endif
		
		@if($lead->cmpnyname)
		<div class="detail-section">
			<span class="detail-label">Company Name</span>
			<div class="detail-value">{{ $lead->cmpnyname }}</div>
		</div>
		@endif
		
		@if($lead->call_time)
		<div class="detail-section">
			<span class="detail-label">Preferred Call Time</span>
			<div class="detail-value">{{ $lead->call_time }}</div>
		</div>
		@endif
		
		@if($lead->information)
		<div class="detail-section" style="grid-column: 1 / -1;">
			<span class="detail-label">Additional Information</span>
			<div class="detail-value" style="white-space: pre-wrap;">{{ $lead->information }}</div>
		</div>
		@endif
		
		@if($lead->pageurl)
		<div class="detail-section" style="grid-column: 1 / -1;">
			<span class="detail-label">Page URL</span>
			<div class="detail-value">
				<a href="{{ $lead->pageurl }}" target="_blank" style="color:#0b5ed7; word-break: break-all;">{{ $lead->pageurl }}</a>
			</div>
		</div>
		@endif
		
		@if($lead->ipadd)
		<div class="detail-section">
			<span class="detail-label">IP Address</span>
			<div class="detail-value">{{ $lead->ipadd }}</div>
		</div>
		@endif
	</div>
	
	<div style="margin-top:32px; padding-top:20px; border-top:1px solid #e5e7eb; display:flex; gap:12px;">
		<a href="{{ url('admin-panel/view-leads') }}" class="btn secondary" style="padding:10px 24px;">Back to Leads</a>
		<a href="{{ url('admin-panel/delete-lead') }}/{{ $lead->id }}" class="btn" onclick="return confirm('Are you sure you want to delete this lead?')" style="padding:10px 24px; background:#ef4444;">Delete Lead</a>
	</div>
</div>
@endsection

