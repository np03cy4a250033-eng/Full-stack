@extends('layout')

@section('title', 'Delete Resource - Student Learning Resource Platform')

@section('content')
  <div class="main-content">
    <section class="welcome">
      <h2>Delete Resource</h2>

      @if($error)
        <p class="error">{{ $error }}</p>
      @endif

      <p>Are you sure you want to delete
         <strong>{{ $resource['ResourceTitle'] }}</strong>?</p>

      <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </section>
  </div>
@endsection