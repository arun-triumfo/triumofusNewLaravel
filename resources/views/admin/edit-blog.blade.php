@extends('admin.layouts.app')
@section('title','Edit Blog')
@section('breadcrumb')<strong>Edit Blog</strong>@endsection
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
		<h3 style="margin: 0 0 20px; color: #111827;">Edit Blog Post</h3>
		<form method="POST" action="{{ route('update-blog') }}" enctype="multipart/form-data">
			@csrf
			<input type="hidden" name="pid" value="{{ $item->id }}">
			<input type="hidden" name="oldthumb" value="{{ $item->blogimg }}">
			
			<div class="section-title">Basic Information</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group">
					<label>Blog Title <span style="color:#ef4444;">*</span></label>
					<input type="text" name="blogtitle" value="{{ $item->blogtitle }}" class="form-control" required>
				</div>
				<div class="form-group">
					<label>URL Slug <span style="color:#ef4444;">*</span></label>
					<input type="text" name="url" value="{{ $item->url }}" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Sidebar Limit</label>
					<input type="number" name="sidebarlimit" value="{{ $item->latestblog }}" class="form-control">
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
				<label>Blog Description <span style="color:#ef4444;">*</span></label>
				<textarea name="descrption" id="blogDescription" rows="8" class="form-control" required>{{ $item->blogdesc }}</textarea>
			</div>
			
			@if($item->created_by || $item->updated_by)
			<div class="section-title">Audit Information</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				@if($item->created_by)
				<div class="form-group">
					<label>Created By</label>
					<input type="text" value="{{ $item->created_by }}" class="form-control" readonly style="background-color: #f3f4f6;">
				</div>
				@endif
				@if($item->updated_by)
				<div class="form-group">
					<label>Last Updated By</label>
					<input type="text" value="{{ $item->updated_by }}" class="form-control" readonly style="background-color: #f3f4f6;">
				</div>
				@endif
			</div>
			@endif

			<div class="section-title">Featured Image</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Blog Thumbnail
						@if($item->blogimg)
						<span class="current-file">Current: {{ $item->blogimg }}</span>
						@endif
					</label>
					<input type="file" name="thumbnail" class="form-control" accept="image/*">
					<small style="color: #6b7280; font-size: 12px;">Leave empty to keep current</small>
				</div>
				<div class="form-group">
					<label>Alt Tag</label>
					<input type="text" name="alttag" value="{{ $item->alttag }}" class="form-control">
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
					<textarea name="metadesc" rows="3" class="form-control">{{ $item->metadesc }}</textarea>
				</div>
			</div>

			<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Update Blog</button>
				<a href="{{ url('admin-panel/view-blog') }}" class="btn secondary" style="padding: 10px 24px;">Cancel</a>
			</div>
		</form>
	</div>
</div>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
	CKEDITOR.replace('blogDescription', {
		height: 500,
		toolbar: [
			{ name: 'document', items: ['Source', '-', 'Preview'] },
			{ name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
			{ name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll'] },
			'/',
			{ name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
			{ name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
			{ name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
			{ name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar', 'PageBreak'] },
			'/',
			{ name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
			{ name: 'colors', items: ['TextColor', 'BGColor'] },
			{ name: 'tools', items: ['Maximize', 'ShowBlocks'] }
		],
		filebrowserUploadUrl: '{{ url("admin-panel/upload-image") }}',
		filebrowserUploadMethod: 'form'
	});
</script>
@endsection
