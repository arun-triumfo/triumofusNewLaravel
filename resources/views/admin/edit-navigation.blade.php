@extends('admin.layouts.app')
@section('title','Edit Navigation')
@section('breadcrumb')<strong>Edit Navigation</strong>@endsection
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
		<h3 style="margin: 0 0 20px; color: #111827;">Edit Page</h3>
		<form method="POST" action="{{ route('update-navigation') }}" enctype="multipart/form-data">
			@csrf
			<input type="hidden" name="pid" value="{{ $item->id }}">
			<input type="hidden" name="oldbanner" value="{{ $item->banner_img }}">
			
			<div class="section-title">Basic Information</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group">
					<label>Page Name <span style="color:#ef4444;">*</span></label>
					<input type="text" name="pagename" value="{{ $item->p_name }}" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Slug <span style="color:#ef4444;">*</span></label>
					<input type="text" name="slug" value="{{ $item->p_slug }}" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Parent Menu</label>
					<select name="menutype" class="form-control">
						<option value="0" {{ $item->parent=='0'?'selected':'' }}>Main Menu</option>
						@foreach($parentdata as $parent)
						<option value="{{ $parent->id }}" {{ $item->parent==$parent->id?'selected':'' }}>{{ $parent->p_name }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label>Menu Position</label>
					<select name="menu_postion" class="form-control">
						<option value="header" {{ $item->menu_type=='header'?'selected':'' }}>Header</option>
						<option value="footer" {{ $item->menu_type=='footer'?'selected':'' }}>Footer</option>
					</select>
				</div>
				<div class="form-group">
					<label>Has Child</label>
					<select name="has_child" class="form-control">
						<option value="0" {{ $item->has_child=='0'?'selected':'' }}>No</option>
						<option value="1" {{ $item->has_child=='1'?'selected':'' }}>Yes</option>
					</select>
				</div>
				<div class="form-group">
					<label>Status</label>
					<select name="status" class="form-control">
						<option value="1" {{ $item->status=='1'?'selected':'' }}>Active</option>
						<option value="0" {{ $item->status=='0'?'selected':'' }}>Inactive</option>
					</select>
				</div>
			</div>

			<div class="section-title">Content</div>
			<div class="form-group">
				<label>Page Description</label>
				<textarea name="pagedesc" rows="4" class="form-control">{{ $item->p_description }}</textarea>
			</div>

			<div class="section-title">Banner Settings</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Banner Image 
						@if($item->banner_img)
						<span class="current-file">Current: {{ $item->banner_img }}</span>
						@endif
					</label>
					<input type="file" name="bannerimg" class="form-control" accept="image/*">
					<small style="color: #6b7280; font-size: 12px;">Leave empty to keep current image</small>
				</div>
				<div class="form-group">
					<label>Banner Alt Text</label>
					<input type="text" name="banner_alt" value="{{ $item->banner_alt }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Banner Title</label>
					<input type="text" name="banner_title" value="{{ $item->banner_title }}" class="form-control">
				</div>
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Banner Short Description</label>
					<input type="text" name="shrtdesc" value="{{ $item->banner_shrtdesc }}" class="form-control">
				</div>
			</div>

			<div class="section-title">SEO Settings</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Title</label>
					<input type="text" name="metatitle" value="{{ $item->meta_title }}" class="form-control">
				</div>
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Description</label>
					<textarea name="meta_desc" rows="3" class="form-control">{{ $item->meta_description }}</textarea>
				</div>
			</div>

			<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Update Page</button>
				<a href="{{ url('admin-panel/view-navigation') }}" class="btn secondary" style="padding: 10px 24px;">Cancel</a>
			</div>
		</form>
	</div>
</div>
@endsection
