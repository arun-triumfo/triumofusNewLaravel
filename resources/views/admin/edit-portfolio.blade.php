@extends('admin.layouts.app')
@section('title','Edit Portfolio')
@section('breadcrumb')<strong>Edit Portfolio</strong>@endsection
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
		@php $item = $data->first(); @endphp
		<h3 style="margin: 0 0 20px; color: #111827;">Edit Portfolio Item</h3>
		<form method="POST" action="{{ route('update-portfolio') }}" enctype="multipart/form-data">
			@csrf
			<input type="hidden" name="pid" value="{{ $item->id }}">
			<input type="hidden" name="oldthumb" value="{{ $item->thumbnail }}">
			
			<div class="section-title">Portfolio Details</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Thumbnail
						@if($item->thumbnail)
						<span class="current-file">Current: {{ $item->thumbnail }}</span>
						@endif
					</label>
					<input type="file" name="thumbnail" class="form-control" accept="image/*">
					<small style="color: #6b7280; font-size: 12px;">Leave empty to keep current</small>
				</div>
				<div class="form-group">
					<label>Alt Tag</label>
					<input type="text" name="alttag" value="{{ $item->alttag }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Sequence</label>
					<input type="number" name="sequence" value="{{ $item->sequence }}" class="form-control">
				</div>
			</div>

			<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Update Portfolio</button>
				<a href="{{ url('admin-panel/view-portfolio') }}" class="btn secondary" style="padding: 10px 24px;">Cancel</a>
			</div>
		</form>
	</div>
</div>
@endsection
