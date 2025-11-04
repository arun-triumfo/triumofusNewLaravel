<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Test Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container text-center">
    <h1 class="mb-4">Role Based Access Control (RBAC) Test</h1>

    <div class="card shadow-sm p-4">
        <h3>Hello, {{ $user->name }}</h3>
        <p>Your role: <strong>{{ $user->role->name ?? 'No Role Assigned' }}</strong></p>

        <hr>

        @if ($user->role->name === 'Admin')
            <p>✅ You are an <strong>Admin</strong>. You have full access to the system.</p>
            <a href="{{ route('admin.panel') }}" class="btn btn-primary">Go to Admin Panel</a>
            <a href="{{ route('editor.panel') }}" class="btn btn-success">Go to Editor Panel</a>
            <a href="{{ route('viewer.panel') }}" class="btn btn-info">Go to Viewer Panel</a>

        @elseif ($user->role->name === 'Editor')
            <p>✏️ You are an <strong>Editor</strong>. You can create or edit content.</p>
            <a href="{{ route('editor.panel') }}" class="btn btn-success">Go to Editor Panel</a>
            <a href="{{ route('viewer.panel') }}" class="btn btn-info">Go to Viewer Panel</a>

        @elseif ($user->role->name === 'Viewer')
            <p>👀 You are a <strong>Viewer</strong>. You can only read content.</p>
            <a href="{{ route('viewer.panel') }}" class="btn btn-info">Go to Viewer Panel</a>
        @else
            <p>⚠️ You don’t have any role assigned.</p>
        @endif
    </div>
</div>

</body>
</html>
