@extends('admin.layouts.app')
@section('title','Add Portfolio')
@section('breadcrumb')<strong>Add Portfolio</strong>@endsection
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
		<h3 style="margin: 0 0 20px; color: #111827;">Add Portfolio Item</h3>
		<form method="POST" action="{{ route('insert-portfolio') }}" enctype="multipart/form-data">
			@csrf
			
			<div class="section-title">Portfolio Details</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group">
					<label>Thumbnail <span style="color:#ef4444;">*</span></label>
					<input type="file" name="thumbnail" class="form-control" accept="image/*" required>
				</div>
				<div class="form-group">
					<label>Alt Tag</label>
					<input type="text" name="alttag" class="form-control">
				</div>
				<div class="form-group">
					<label>Sequence</label>
					<input type="number" name="sequence" class="form-control" value="1">
				</div>
			</div>

			<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Create Portfolio</button>
				<a href="{{ url('admin-panel/view-portfolio') }}" class="btn secondary" style="padding: 10px 24px;">Cancel</a>
			</div>
		</form>
	</div>
</div>
@endsection
