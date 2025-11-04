@extends('admin.layouts.app')

@section('title','Dashboard')

@section('breadcrumb')
<strong>Dashboard</strong>
@endsection

@section('content')
<div class="card" style="margin-bottom:16px;">
	<h3 style="margin:0 0 6px;">Welcome back, {{ session('username') }}</h3>
	<p style="margin:0; color:#6b7280;">Here’s a quick overview of your content.</p>
</div>

<div style="display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap:16px;">
	<div class="card"><div class="badge">Navigation</div><h2 style="margin:8px 0 0;">{{ \App\Models\navigation::count() }}</h2></div>
	<div class="card"><div class="badge">Rentals</div><h2 style="margin:8px 0 0;">{{ \App\Models\rentalexhibition::count() }}</h2></div>
	<div class="card"><div class="badge">Blogs</div><h2 style="margin:8px 0 0;">{{ \App\Models\blog::count() }}</h2></div>
	<div class="card"><div class="badge">Tradeshows</div><h2 style="margin:8px 0 0;">{{ \App\Models\tradeshow::count() }}</h2></div>
</div>
@endsection


