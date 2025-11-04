@extends('admin.layouts.app')
@section('title','Edit Major City')
@section('breadcrumb')<strong>Edit Major City</strong>@endsection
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
		@php $item = $majorcitydata->first(); @endphp
		<h3 style="margin: 0 0 20px; color: #111827;">Edit Major City</h3>
		<form method="POST" action="{{ route('update-majorcity') }}" enctype="multipart/form-data">
			@csrf
			<input type="hidden" name="pid" value="{{ $item->id }}">
			<input type="hidden" name="oldthumb" value="{{ $item->citybanner }}">
			
			<div class="section-title">Basic Information</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group">
					<label>Country ID</label>
					<input type="text" name="countryid" value="{{ $item->countryid }}" class="form-control">
				</div>
				<div class="form-group">
					<label>City <span style="color:#ef4444;">*</span></label>
					<select name="cityname" class="form-control" required>
						@foreach($city as $c)
						<option value="{{ $c->value }}" {{ $item->cityid==$c->value?'selected':'' }}>{{ $c->name }}</option>
						@endforeach
					</select>
				</div>
			</div>

			<div class="section-title">Banner Content</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group">
					<label>Banner Title</label>
					<input type="text" name="bannrtitle" value="{{ $item->topbannertitle }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Banner Description</label>
					<input type="text" name="bannrdesc" value="{{ $item->topbannerdesc }}" class="form-control">
				</div>
			</div>

			<div class="section-title">Content</div>
			<div class="form-group">
				<label>Top Title</label>
				<input type="text" name="toptitle" value="{{ $item->toptitle }}" class="form-control">
			</div>
			<div class="form-group">
				<label>Top Description</label>
				<textarea name="topdesc" rows="4" class="form-control">{{ $item->topdesc }}</textarea>
			</div>
			<div class="form-group">
				<label>Why Choose Title</label>
				<input type="text" name="rntltitle" value="{{ $item->whychoosetitle }}" class="form-control">
			</div>
			<div class="form-group">
				<label>Why Choose Description</label>
				<textarea name="rntldesc" rows="4" class="form-control">{{ $item->whychoosedesc }}</textarea>
			</div>

			<div class="section-title">Info Sections</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group">
					<label>Info Title One</label>
					<input type="text" name="inftitleone" value="{{ $item->infotitleone }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Info Desc One</label>
					<input type="text" name="infdescone" value="{{ $item->infodesc }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Info Title Two</label>
					<input type="text" name="inftitletwo" value="{{ $item->infotitletwo }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Info Desc Two</label>
					<input type="text" name="infdesctwo" value="{{ $item->infodesctwo }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Info Title Three</label>
					<input type="text" name="inftitlethree" value="{{ $item->infotitlethree }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Info Desc Three</label>
					<input type="text" name="infdescthree" value="{{ $item->infodescthree }}" class="form-control">
				</div>
			</div>

			<div class="section-title">Connect Section</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Let's Connect Title</label>
					<input type="text" name="cncttitle" value="{{ $item->letsconnecttitle }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Small Title One</label>
					<input type="text" name="ttlsmallone" value="{{ $item->letsconnectsmtitle }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Small Desc One</label>
					<input type="text" name="ttlsmldescone" value="{{ $item->letsconnectsmdesc }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Small Title Two</label>
					<input type="text" name="ttlsmalltwo" value="{{ $item->letsconnectsmtitletwo }}" class="form-control">
				</div>
				<div class="form-group">
					<label>Small Desc Two</label>
					<input type="text" name="ttlsmldesctwo" value="{{ $item->letsconnectsmdesctwo }}" class="form-control">
				</div>
			</div>

			<div class="section-title">Banner</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>City Banner
						@if($item->citybanner)
						<span class="current-file">Current: {{ $item->citybanner }}</span>
						@endif
					</label>
					<input type="file" name="thumbnail" class="form-control" accept="image/*">
					<small style="color: #6b7280; font-size: 12px;">Leave empty to keep current</small>
				</div>
				<div class="form-group">
					<label>Banner Alt</label>
					<input type="text" name="alttag" value="{{ $item->cityalt }}" class="form-control">
				</div>
			</div>

			<div class="section-title">FAQ</div>
			<div class="form-group">
				<label>FAQ Title</label>
				<input type="text" name="faqtitle" value="{{ $item->botfaqtitle }}" class="form-control">
			</div>

			<div class="section-title">SEO Settings</div>
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Title</label>
					<input type="text" name="metatitle" value="{{ $item->metatitle }}" class="form-control">
				</div>
				<div class="form-group" style="grid-column: 1 / -1;">
					<label>Meta Description</label>
					<textarea name="metadesc" rows="3" class="form-control">{{ $item->metadesc }}</textarea>
				</div>
			</div>

			<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Update City</button>
				<a href="{{ url('admin-panel/view-majorcity') }}" class="btn secondary" style="padding: 10px 24px;">Cancel</a>
			</div>
		</form>
	</div>
</div>
@endsection
