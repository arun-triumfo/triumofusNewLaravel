<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>404 - Not Found</title>
	<style>
		body { font-family: Arial, sans-serif; margin: 0; padding: 40px; background:#f7f7f7; }
		.container { max-width: 720px; margin: 0 auto; background:#fff; padding:32px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,.08); }
		h1 { margin:0 0 12px; }
		p { margin:0; color:#444; }
		a { color:#0b5ed7; text-decoration:none; }
	</style>
</head>
<body>
	<div class="container">
		<h1>404</h1>
		<p>The page you are looking for could not be found.</p>
		<p><a href="{{ url('/') }}">Go to home</a></p>
	</div>
</body>
</html>


