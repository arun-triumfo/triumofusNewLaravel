@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Welcome, {{ $user->name }}</h2>
  <p>Your roles:
    @foreach($user->roles as $role)
      <strong>{{ $role->name }}</strong>
    @endforeach
  </p>

  <ul>
    <li><a href="{{ url('/admin') }}">Admin Page</a></li>
    <li><a href="{{ url('/editor') }}">Editor Page</a></li>
    <li><a href="{{ url('/viewer') }}">Viewer Page</a></li>
  </ul>
</div>
@endsection
