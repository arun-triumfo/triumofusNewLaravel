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
					<select name="eventcountry" id="eventcountry" class="form-control" required>
						<option value="">Select Country</option>
						@foreach($country as $c)
						<option value="{{ $c->id }}" {{ $item->country_id==$c->id?'selected':'' }}>{{ $c->name }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label>City <span style="color:#ef4444;">*</span></label>
					<select name="eventcity" id="eventcity" class="form-control" required>
						<option value="">Select City</option>
						@foreach($city as $ct)
						<option value="{{ $ct->id }}" data-country="{{ $ct->country_id }}" {{ $item->city_id==$ct->id?'selected':'' }}>{{ $ct->name }}</option>
						@endforeach
					</select>
				</div>
				<div class="form-group">
					<label>Start Date <span style="color:#ef4444;">*</span></label>
					<input type="date" name="startdate" value="{{ $item->start_date ? date('Y-m-d', strtotime($item->start_date)) : '' }}" class="form-control" required>
				</div>
				<div class="form-group">
					<label>End Date <span style="color:#ef4444;">*</span></label>
					<input type="date" name="enddate" value="{{ $item->end_date ? date('Y-m-d', strtotime($item->end_date)) : '' }}" class="form-control" required>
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
				<textarea name="topdesc" id="topDescription" rows="4" class="form-control">{{ $item->description }}</textarea>
			</div>
			<div class="form-group">
				<label>Bottom Title</label>
				<input type="text" name="bottomtitle" value="{{ $item->bottom_title }}" class="form-control">
			</div>
			<div class="form-group">
				<label>Bottom Description</label>
				<textarea name="botdesc" id="bottomDescription" rows="4" class="form-control">{{ $item->bottom_desc }}</textarea>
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

<!-- Select2 CSS and JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
	// Initialize Select2 for Country dropdown
	$(document).ready(function() {
		$('#eventcountry').select2({
			placeholder: 'Search and select country...',
			allowClear: true,
			width: '100%'
		});
		
		// Initialize Select2 for City dropdown
		$('#eventcity').select2({
			placeholder: 'Search and select city...',
			allowClear: true,
			width: '100%'
		});
		
		// Filter cities based on selected country
		$('#eventcountry').on('change', function() {
			var selectedCountryId = $(this).val();
			var citySelect = $('#eventcity');
			
			if(selectedCountryId) {
				citySelect.find('option').each(function() {
					var cityCountryId = $(this).data('country');
					if(cityCountryId == selectedCountryId || $(this).val() == '') {
						$(this).show();
					} else {
						$(this).hide();
					}
				});
				// Don't clear if city is already selected and belongs to the country
				var currentCityCountry = citySelect.find('option:selected').data('country');
				if(currentCityCountry != selectedCountryId) {
					citySelect.val('').trigger('change');
				}
			} else {
				citySelect.find('option').show();
				citySelect.val('').trigger('change');
			}
		});
	});
</script>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
	CKEDITOR.replace('topDescription', {
		height: 300,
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

	CKEDITOR.replace('bottomDescription', {
		height: 300,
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
