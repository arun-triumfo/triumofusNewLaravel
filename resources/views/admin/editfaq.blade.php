@extends('admin.layouts.app')
@section('title','Edit FAQ')
@section('breadcrumb')<strong>Edit FAQ</strong>@endsection
@section('content')

<style>
.form-container { max-width: 1200px; margin: 0 auto; }
.form-group label { display: block; font-weight: 500; margin-bottom: 6px; color: #374151; font-size: 14px; }
.form-control { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; transition: all 0.2s; }
.form-control:focus { outline: none; border-color: #0b5ed7; box-shadow: 0 0 0 3px rgba(11,94,215,0.1); }
</style>

<div class="form-container">
	<div class="card">
		@php $item = $faqdata->first(); @endphp
		<h3 style="margin: 0 0 20px; color: #111827;">Edit FAQ</h3>
		<form method="POST" action="{{ route('update-majorcityfaq') }}">
			@csrf
			<input type="hidden" name="pid" value="{{ $item->id }}">
			<input type="hidden" name="mainid" value="{{ $mainid }}">
			
			<div class="form-group">
				<label>FAQ Title <span style="color:#ef4444;">*</span></label>
				<input type="text" name="tabtitle" value="{{ $item->faqtitle }}" class="form-control" required>
			</div>
			<div class="form-group">
				<label>FAQ Description <span style="color:#ef4444;">*</span></label>
				<textarea name="tabdesc" rows="5" class="form-control" required>{{ $item->faqdesc }}</textarea>
			</div>

			<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Update FAQ</button>
				<a href="{{ url('admin-panel/add-faq') }}?id={{ $mainid }}" class="btn secondary" style="padding: 10px 24px;">Back</a>
			</div>
		</form>
	</div>
</div>
@endsection
