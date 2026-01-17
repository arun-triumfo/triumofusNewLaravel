<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>@yield('title', 'Admin')</title>
	<style>
		:root { --primary:#0b5ed7; --bg:#f6f7fb; --card:#ffffff; --muted:#6b7280; --border:#e5e7eb; }
		html,body { height:100%; }
		body { margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial; background: var(--bg); color:#111827; }
		.layout { display:grid; grid-template-columns: 260px 1fr; min-height:100vh; }
		.sidebar { background:#0f172a; color:#e5e7eb; padding:20px 16px; }
		.brand { font-weight:700; letter-spacing:.3px; margin:0 0 20px; color:#fff; }
		.menu a { display:flex; align-items:center; gap:10px; padding:10px 12px; color:#cbd5e1; text-decoration:none; border-radius:8px; }
		.menu a:hover, .menu a.active { background:#1f2937; color:#fff; }
		.header { background:var(--card); border-bottom:1px solid var(--border); padding:12px 20px; display:flex; align-items:center; justify-content:space-between; }
		.content { padding:24px; }
		.card { background:var(--card); border:1px solid var(--border); border-radius:12px; padding:16px; }
		.table { width:100%; border-collapse: collapse; }
		.table th, .table td { border-bottom:1px solid var(--border); text-align:left; padding:10px; }
		.badge { display:inline-block; padding:4px 8px; border-radius:999px; font-size:12px; background:#e5f0ff; color:var(--primary); }
		.btn { display:inline-block; padding:8px 12px; background:var(--primary); color:#fff; border-radius:8px; text-decoration:none; border:0; cursor:pointer; }
		.btn.secondary { background:#111827; }
		.search { display:flex; gap:8px; }
		.search input { padding:8px 10px; border:1px solid var(--border); border-radius:8px; min-width:240px; }
	</style>
</head>
<body>
	<div class="layout">
		<aside class="sidebar">
			<h2 class="brand">Triumfo Admin</h2>
			<nav class="menu">
				<a href="{{ url('admin-panel/dashboard') }}" class="{{ request()->is('admin-panel/dashboard') ? 'active':'' }}">Dashboard</a>
				<a href="{{ url('admin-panel/view-navigation') }}" class="{{ request()->is('admin-panel/view-navigation') ? 'active':'' }}">Navigation</a>
				<a href="{{ url('admin-panel/view-rentalexhibition') }}">Rental Exhibitions</a>
				<a href="{{ url('admin-panel/view-click-statistics') }}">Click Statistics</a>
				<a href="{{ url('admin-panel/view-majorcity') }}">Major Cities</a>
				<a href="{{ url('admin-panel/view-blog') }}">Blog</a>
				<a href="{{ url('admin-panel/view-tradeshow') }}">Tradeshows</a>
				<a href="{{ url('admin-panel/view-portfolio') }}">Portfolio</a>
				<a href="{{ url('admin-panel/view-leads') }}">Leads</a>
				<a href="{{ url('logout') }}">Logout</a>
			</nav>
		</aside>
		<main>
			<header class="header">
				<div>@yield('breadcrumb')</div>
				<div>Signed in as <strong>{{ session('username') }}</strong></div>
			</header>
			<div class="content">
				@yield('content')
			</div>
		</main>
	</div>
</body>
</html>


