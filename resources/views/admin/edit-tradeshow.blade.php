@extends('admin.layouts.app')
@section('title','Edit Tradeshow')
@section('breadcrumb')<strong>Edit Tradeshow</strong>@endsection
@section('content')

<style>
.form-container { max-width: 1200px; margin: 0 auto; }
.form-group label { display: block; font-weight: 500; margin-bottom: 6px; color: #374151; font-size: 14px; }
.form-control { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; transition: all 0.2s; }
.form-control:focus { outline: none; border-color: #0b5ed7; box-shadow: 0 0 0 3px rgba(11,94,215,0.1); }
.section-title { font-size: 16px; font-weight: 600; color: #111827; margin: 24px 0 16px; padding-bottom: 8px; border-bottom: 2px solid #e5e7eb; }
.section-title:first-child { margin-top: 0; }
.current-file { display: inline-block; padding: 4px 8px; background: #f3f4f6; border-radius: 6px; font-size: 13px; color: #6b7280; }
</style>

<div class="form-container">
	<div class="card">
		@php $item = $tradedata->first(); @endphp
		<h3 style="margin: 0 0 20px; color: #111827;">Edit Tradeshow</h3>
		<form method="POST" action="{{ route('update-tradeshow') }}" enctype="multipart/form-data">
			@csrf
			<input type="hidden" name="pid" value="{{ $item->id }}">
			<input type="hidden" name="oldfairlogo" value="{{ $item->event_logo }}">
			
			<div class="section-title">Basic Information</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group">
					<label>Event Name <span style="color:#ef4444;">*</span></label>
					<input type="text" name="eventname" value="{{ $item->event_name }}" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Slug <span style="color:#ef4444;">*</span></label>
					<input type="text" name="slug" value="{{ $item->slug }}" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Country <span style="color:#ef4444;">*</span></label>
					<select name="eventcountry" class="form-control" required>
						@foreach($country as $c)
						<option value="{{ $c->id }}" {{ $item->country_id==$c->id?'selected':'' }}>{{ $c->name }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label>City <span style="color:#ef4444;">*</span></label>
					<select name="eventcity" class="form-control" required>
						@foreach($city as $ct)
						<option value="{{ $ct->id }}" {{ $item->city_id==$ct->id?'selected':'' }}>{{ $ct->name }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label>Start Date <span style="color:#ef4444;">*</span></label>
					<input type="date" name="startdate" value="{{ $item->start_date }}" class="form-control" required>
				</div>
				<div class="form-group">
					<label>End Date <span style="color:#ef4444;">*</span></label>
					<input type="date" name="enddate" value="{{ $item->end_date }}" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Sidebar Limit</label>
					<input type="number" name="sidebarLimit" value="{{ $item->sidebarLimit ?? 5 }}" class="form-control">
				</div>
			</div>

			<div class="section-title">Event Logo</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Event Logo
						@if($item->event_logo)
						<span class="current-file">Current: {{ $item->event_logo }}</span>
						@endif
					</label>
					<input type="file" name="fairlogo" class="form-control" accept="image/*">
					<small style="color: #6b7280; font-size: 12px;">Leave empty to keep current</small>
				</div>
				<div class="form-group">
					<label>Alt Tag</label>
					<input type="text" name="alttag" value="{{ $item->alt_tag }}" class="form-control">
				</div>
			</div>

			<div class="section-title">Content</div>
			<div class="form-group">
				<label>Top Title</label>
				<input type="text" name="toptitle" value="{{ $item->tradshow_title }}" class="form-control">
			</div>
			<div class="form-group">
				<label>Description</label>
				<textarea name="topdesc" rows="4" class="form-control">{{ $item->description }}</textarea>
			</div>
			<div class="form-group">
				<label>Bottom Title</label>
				<input type="text" name="bottomtitle" value="{{ $item->bottom_title }}" class="form-control">
			</div>
			<div class="form-group">
				<label>Bottom Description</label>
				<textarea name="botdesc" rows="4" class="form-control">{{ $item->bottom_desc }}</textarea>
			</div>

			<div class="section-title">SEO Settings</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Title</label>
					<input type="text" name="metatitle" value="{{ $item->meta_title }}" class="form-control">
				</div>
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Description</label>
					<textarea name="metadesc" rows="3" class="form-control">{{ $item->meta_desc }}</textarea>
				</div>
			</div>

			<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Update Tradeshow</button>
				<a href="{{ url('admin-panel/view-tradeshow') }}" class="btn secondary" style="padding: 10px 24px;">Cancel</a>
			</div>
		</form>
	</div>
</div>
@endsection
