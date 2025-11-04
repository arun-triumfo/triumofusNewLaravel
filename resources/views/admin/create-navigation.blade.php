@extends('admin.layouts.app')
@section('title','Create Navigation')
@section('breadcrumb')<strong>Create Navigation</strong>@endsection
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
		<h3 style="margin: 0 0 20px; color: #111827;">Create New Page</h3>
		<form method="POST" action="{{ route('insert-navigation') }}" enctype="multipart/form-data">
			@csrf
			
			<div class="section-title">Basic Information</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group">
					<label>Page Name <span style="color:#ef4444;">*</span></label>
					<input type="text" name="pagename" class="form-control" required placeholder="Enter page name">
				</div>
				<div class="form-group">
					<label>Slug <span style="color:#ef4444;">*</span></label>
					<input type="text" name="slug" class="form-control" required placeholder="page-url-slug">
				</div>
				<div class="form-group">
					<label>Parent Menu</label>
					<select name="menutype" class="form-control">
						<option value="0">Main Menu</option>
						@foreach($parentdata as $parent)
						<option value="{{ $parent->id }}">{{ $parent->p_name }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label>Menu Position</label>
					<select name="menu_postion" class="form-control">
						<option value="header">Header</option>
						<option value="footer">Footer</option>
					</select>
				</div>
				<div class="form-group">
					<label>Has Child</label>
					<select name="has_child" class="form-control">
						<option value="0">No</option>
						<option value="1">Yes</option>
					</select>
				</div>
			</div>

			<div class="section-title">Content</div>
			<div class="form-group">
				<label>Page Description</label>
				<textarea name="pagedesc" rows="4" class="form-control" placeholder="Enter page description"></textarea>
			</div>

			<div class="section-title">Banner Settings</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Banner Image</label>
					<input type="file" name="bannerimg" class="form-control" accept="image/*">
				</div>
				<div class="form-group">
					<label>Banner Alt Text</label>
					<input type="text" name="banner_alt" class="form-control" placeholder="Image alt text">
				</div>
				<div class="form-group">
					<label>Banner Title</label>
					<input type="text" name="banner_title" class="form-control" placeholder="Banner heading">
				</div>
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Banner Short Description</label>
					<input type="text" name="shrtdesc" class="form-control" placeholder="Short description for banner">
				</div>
			</div>

			<div class="section-title">SEO Settings</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Title</label>
					<input type="text" name="metatitle" class="form-control" placeholder="Page title for search engines">
				</div>
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Description</label>
					<textarea name="meta_desc" rows="3" class="form-control" placeholder="Description for search engines (150-160 characters)"></textarea>
				</div>
			</div>

			<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Create Page</button>
				<a href="{{ url('admin-panel/view-navigation') }}" class="btn secondary" style="padding: 10px 24px;">Cancel</a>
			</div>
		</form>
	</div>
</div>
@endsection
