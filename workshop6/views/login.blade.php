@extends('layout')

@section('title', 'Login | Student Learning Resource Platform')

@section('content')
  <div class="main-content">
    <section class="welcome account-box">
      <h2>Login</h2>

      @if($error)
        <ul class="errors">
          <li>{{ $error }}</li>
        </ul>
      @endif

      <form method="post" class="account-form">
        <p>
          <label for="username">Username</label><br>
          <input type="text" id="username" name="username" placeholder="Username" value="{{ $typedUsername }}">
        </p>

        <p>
          <label for="password">Password</label><br>
          <input type="password" id="password" name="password" placeholder="Password">
        </p>

        <button type="submit">Login</button>
        <a href="register.php" class="form-link">Need an account? Register</a>
      </form>
    </section>
  </div>
@endsection