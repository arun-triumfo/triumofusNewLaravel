<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Login</title>
	<style>
		:root { --primary:#0b5ed7; --bg:#0f172a; --card:#111827; --muted:#9ca3af; --border:#374151; }
		html,body { height:100%; }
		body { font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial; margin:0; background:linear-gradient(180deg, var(--bg), #111827); color:#e5e7eb; display:flex; align-items:center; justify-content:center; }
		.container { width:100%; max-width:420px; background:var(--card); padding:24px; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,.35); border:1px solid var(--border); }
		label { display:block; margin:12px 0 6px; color:#e5e7eb; }
		input[type=email], input[type=password] { width:100%; padding:12px 12px; background:#0b1220; color:#e5e7eb; border:1px solid var(--border); border-radius:10px; }
		button { margin-top:16px; width:100%; padding:12px; background:var(--primary); color:#fff; border:0; border-radius:10px; cursor:pointer; font-weight:600; }
		.helper { color:var(--muted); font-size:14px; }
		.alert { background:#3b0d0d; color:#fca5a5; padding:10px 12px; border-radius:8px; margin-bottom:12px; border:1px solid #7f1d1d; }
	</style>
</head>
<body>
	<div class="container">
		<h2 style="margin:0 0 6px;">Sign in</h2>
		<p class="helper" style="margin:0 0 12px;">Use your admin credentials to continue.</p>
		@if(session('errorlogin'))
			<div class="alert">{{ session('errorlogin') }}</div>
		@endif
		@if(session('errorloginvalidation'))
			<div class="alert">{{ session('errorloginvalidation') }}</div>
		@endif
		<form method="POST" action="{{ route('postlogin') }}">
			@csrf
			<label for="loginemail">Email</label>
			<input id="loginemail" type="email" name="loginemail" required />
			<label for="loginpassword">Password</label>
			<input id="loginpassword" type="password" name="loginpassword" required />
			<label style="display:flex; align-items:center; gap:8px; margin-top:10px; color:#e5e7eb;">
				<input type="checkbox" name="remember" value="1" /> Remember me
			</label>
			<button type="submit">Login</button>
		</form>
	</div>
</body>
</html>


