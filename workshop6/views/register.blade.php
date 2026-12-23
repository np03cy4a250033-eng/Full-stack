@extends('layout')

@section('title', 'Register | Student Learning Resource Platform')

@section('content')
  <div class="main-content">
    <section class="welcome account-box">
      <h2>Register</h2>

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

        <button type="submit">Register</button>
        <a href="login.php" class="form-link">Already have an account? Login</a>
      </form>
    </section>
  </div>
@endsection