@extends('layout')

@section('title', 'Add Resource - Student Learning Resource Platform')

@section('content')
  <div class="main-content">
    <section class="welcome">
      <h2>Add Resource</h2>

      @if($errors)
        <ul class="errors">
          @foreach($errors as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      @endif

      <form method="post" enctype="multipart/form-data">
        <p>
          <label for="title">Title</label><br>
          <input type="text" id="title" name="title"
                 value="{{ $title }}">
        </p>

        <p>
          <label for="course_id">Course</label><br>
          <select id="course_id" name="course_id">
            <option value="">-- Choose a course --</option>
            @foreach($courses as $c)
              <option value="{{ (int) $c['CourseID'] }}"
                {{ (int) $c['CourseID'] === $courseId ? 'selected' : '' }}>
                {{ $c['CourseTitle'] }}
              </option>
            @endforeach
          </select>
        </p>

        <p>
          <label for="category">Category</label><br>
          <input type="text" id="category" name="category"
                 placeholder="e.g. Notes, Video, Exercise, Diagram, Lab, Code"
                 value="{{ $category }}">
        </p>

        <p>
          <label for="description">Description</label><br>
          <textarea id="description" name="description" rows="4">{{ $description }}</textarea>
        </p>

        <p>
          <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
          <input type="file" id="file" name="file"
                 accept="image/jpeg,image/png,image/webp">
        </p>

        <button type="submit">Add resource</button>
        <a href="index.php">Cancel</a>
      </form>
    </section>
  </div>
@endsection