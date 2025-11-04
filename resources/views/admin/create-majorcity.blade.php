@extends('admin.layouts.app')
@section('title','Create Major City')
@section('breadcrumb')<strong>Create Major City</strong>@endsection
@section('content')

<style>
.form-container { max-width: 1200px; margin: 0 auto; }
.form-group label { display: block; font-weight: 500; margin-bottom: 6px; color: #374151; font-size: 14px; }
.form-control { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; transition: all 0.2s; }
.form-control:focus { outline: none; border-color: #0b5ed7; box-shadow: 0 0 0 3px rgba(11,94,215,0.1); }
.section-title { font-size: 16px; font-weight: 600; color: #111827; margin: 24px 0 16px; padding-bottom: 8px; border-bottom: 2px solid #e5e7eb; }
.section-title:first-child { margin-top: 0; }
</style>

<div class="form-container">
	<div class="card">
		<h3 style="margin: 0 0 20px; color: #111827;">Add Major City</h3>
		<form method="POST" action="{{ route('insert-majorcity') }}" enctype="multipart/form-data">
			@csrf
			
			<div class="section-title">Basic Information</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group">
					<label>Country <span style="color:#ef4444;">*</span></label>
					<input type="text" name="countryid" value="229" class="form-control" required>
				</div>
				<div class="form-group">
					<label>City <span style="color:#ef4444;">*</span></label>
					<select name="cityname" class="form-control" required>
						<option value="">Select City</option>
						@foreach($city as $c)
						<option value="{{ $c->value }}">{{ $c->name }}</option>
						@endforeach
					</select>
				</div>
			</div>

			<div class="section-title">Content</div>
			<div class="form-group">
				<label>Top Title</label>
				<input type="text" name="toptitle" class="form-control">
			</div>
			<div class="form-group">
				<label>Top Description</label>
				<textarea name="topdesc" rows="4" class="form-control"></textarea>
			</div>
			<div class="form-group">
				<label>Why Choose Title</label>
				<input type="text" name="rntltitle" class="form-control">
			</div>
			<div class="form-group">
				<label>Why Choose Description</label>
				<textarea name="rntldesc" rows="4" class="form-control"></textarea>
			</div>

			<div class="section-title">Banner</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>City Banner</label>
					<input type="file" name="thumbnail" class="form-control" accept="image/*">
				</div>
				<div class="form-group">
					<label>Banner Alt</label>
					<input type="text" name="alttag" class="form-control">
				</div>
			</div>

			<div class="section-title">Additional Content</div>
			<div class="form-group">
				<label>FAQ Title</label>
				<input type="text" name="faqtitle" class="form-control">
			</div>

			<div class="section-title">SEO Settings</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Title</label>
					<input type="text" name="metatitle" class="form-control">
				</div>
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Description</label>
					<textarea name="metadesc" rows="3" class="form-control"></textarea>
				</div>
			</div>

			<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Create City</button>
				<a href="{{ url('admin-panel/view-majorcity') }}" class="btn secondary" style="padding: 10px 24px;">Cancel</a>
			</div>
		</form>
	</div>
</div>
@endsection
