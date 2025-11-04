@extends('admin.layouts.app')
@section('title','Manage City FAQ')
@section('breadcrumb')<strong>Manage City FAQ</strong>@endsection
@section('content')

<style>
.form-container { max-width: 1200px; margin: 0 auto; }
.form-group label { display: block; font-weight: 500; margin-bottom: 6px; color: #374151; font-size: 14px; }
.form-control { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; transition: all 0.2s; }
.form-control:focus { outline: none; border-color: #0b5ed7; box-shadow: 0 0 0 3px rgba(11,94,215,0.1); }
.section-title { font-size: 16px; font-weight: 600; color: #111827; margin: 24px 0 16px; padding-bottom: 8px; border-bottom: 2px solid #e5e7eb; }
.faq-item { padding: 16px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 12px; }
</style>

<div class="form-container">
	<div class="card" style="margin-bottom: 20px;">
		<h3 style="margin: 0 0 20px; color: #111827;">Add New FAQ</h3>
		<form method="POST" action="{{ route('insert-majorcitytab') }}">
			@csrf
			<input type="hidden" name="pid" value="{{ $id }}">
			<div id="faq-container">
				<div class="faq-item">
					<div class="form-group">
						<label>FAQ Title</label>
						<input type="text" name="tabtitle[]" class="form-control" required>
					</div>
					<div class="form-group">
						<label>FAQ Description</label>
						<textarea name="tabdesc[]" rows="3" class="form-control" required></textarea>
					</div>
				</div>
			</div>
			<button type="button" class="btn secondary" style="margin-bottom: 16px;" onclick="addFaqRow()">+ Add Another FAQ</button>
			<div style="display: flex; gap: 12px;">
				<button type="submit" class="btn" style="padding: 10px 24px;">Save FAQs</button>
				<a href="{{ url('admin-panel/view-majorcity') }}" class="btn secondary" style="padding: 10px 24px;">Back</a>
			</div>
		</form>
	</div>

	<div class="card">
		<h3 style="margin: 0 0 16px; color: #111827;">Existing FAQs</h3>
		@if($faqdata->count() > 0)
		<table class="table">
			<thead><tr><th>Title</th><th>Description</th><th>Actions</th></tr></thead>
			<tbody>
				@foreach($faqdata as $faq)
				<tr>
					<td>{{ $faq->faqtitle }}</td>
					<td>{{ Str::limit($faq->faqdesc, 80) }}</td>
					<td><a class="btn" href="{{ url('admin-panel/edit-faq') }}?id={{ $faq->id }}&mainid={{ $id }}">Edit</a></td>
				</tr>
				@endforeach
			</tbody>
		</table>
		@else
		<p style="color: #6b7280;">No FAQs yet. Add your first one above.</p>
		@endif
	</div>
</div>

<script>
function addFaqRow() {
	const container = document.getElementById('faq-container');
	const newItem = document.createElement('div');
	newItem.className = 'faq-item';
	newItem.innerHTML = `
		<div class="form-group">
			<label>FAQ Title</label>
			<input type="text" name="tabtitle[]" class="form-control" required>
		</div>
		<div class="form-group">
			<label>FAQ Description</label>
			<textarea name="tabdesc[]" rows="3" class="form-control" required></textarea>
		</div>
	`;
	container.appendChild(newItem);
}
</script>
@endsection
