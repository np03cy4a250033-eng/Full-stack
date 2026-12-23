@extends('layout')

@section('title', 'Student Learning Resource Platform')

@section('content')
  <div class="main-content">

    <!-- WELCOME SECTION -->
    <section id="home" class="welcome">
      <h2>Welcome to Student Learning Resource Platform</h2>
      <p>
        Student Learning Resource Platform is a free learning platform where students can find study
        notes, video courses, and helpful academic resources all in one place.
      </p>
    </section>

    <!-- BEGINNER COURSES SECTION -->
    <section id="beginner-courses">
      <h2>Beginner Courses</h2>

      @forelse ($beginnerCourses as $course)
        <article class="card">
          <img src="{{ $course['CourseID'] . '.png' }}"
               alt="{{ $course['title'] }}">
          <h3>{{ $course['title'] }}</h3>
          <p>{{ $course['description'] }}</p>
          <p>Level: {{ $course['level'] }}</p>
        </article>
      @empty
        <p>No records found.</p>
      @endforelse
    </section>

    <!-- COURSE AT A GLANCE SECTION -->
    <section id="course-glance">
      <h2>Course at a Glance</h2>

      @forelse ($allCourses as $course)
        @if ($loop->first)
          <ul>
        @endif
          <li>{{ $course['title'] . ' (' . formatDuration((int) $course['weeks']) . ')' }}</li>
        @if ($loop->last)
          </ul>
          <p>Total study time: {{ formatDuration($totalWeeks) }}</p>
        @endif
      @empty
        <p>No records found.</p>
      @endforelse
    </section>

    <!-- RESOURCES SECTION -->
    <section id="resources">
      <h2>Learning Resources</h2>

      <form method="get" action="index.php">
        <input type="search" name="q" placeholder="Search resources"
               value="{{ $search }}">

        <select name="course">
          <option value="">All courses</option>
          @foreach ($courses as $c)
            <option value="{{ (int) $c['CourseID'] }}"
              @if ((int) $c['CourseID'] === $courseId) selected @endif>
              {{ $c['CourseTitle'] }}
            </option>
          @endforeach
        </select>

        <button type="submit">Search</button>
        <a href="index.php">Reset</a>
      </form>

      <section class="resource-grid">
        @forelse ($resources as $resource)
          @include('partials.resource-card', ['resource' => $resource])
        @empty
          <p>No resources match your search.</p>
        @endforelse
      </section>

      @foreach ($pageLinks as $pageNumber => $link)
        <a href="{{ $link }}">{{ $pageNumber }}</a>
      @endforeach
    </section>

    <!-- COURSES SECTION -->
    <section id="courses">
      <h2>Popular Courses</h2>
      <article class="course">
        <figure>
          <img src="4.png" alt="Basics of Website Development banner with code brackets" />
          <figcaption>Basics of Website Development</figcaption>
        </figure>
        <h3>Web Development</h3>
        <p>Build web pages using HTML and CSS.</p>
      </article>
      <article class="course">
        <figure>
          <img src="5.png" alt="Blue database cylinder icon for the database basics course" />
          <figcaption>Basics of Database</figcaption>
        </figure>
        <h3>Database Basics</h3>
        <p>Learn tables, queries and the SQL language.</p>
      </article>
    </section>

    <!-- MEDIA SECTION -->
    <section id="media">
      <h2>Watch &amp; Listen</h2>

      <article class="card">
        <figure>
          <video src="vedio.mp4" controls preload="metadata">
            Your browser does not support the video tag.
          </video>
          <figcaption>Video lesson preview</figcaption>
        </figure>

        <figure>
          <audio src="audio.mp3" controls preload="metadata">
            Your browser does not support the audio tag.
          </audio>
          <figcaption>Study tip audio</figcaption>
        </figure>

        <p class="list-title">Cisco</p>
      </article>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about">
      <h2>About Us</h2>
      <p>
        Student Learning Resource Platform was made to help students study in a simple and organized
        way. All materials are free and easy to follow.
      </p>
    </section>

  </div>

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <h2>Study Corner</h2>

    <section>
      <h3>Quick Links</h3>
      <ul>
        <li><a href="index.php#resources">Notes Library</a></li>
        <li><a href="index.php#courses">Course List</a></li>
        <li><a href="add.php">Add Resource</a></li>
        <li><a href="index.php#about">About Student Learning Resource Platform</a></li>
      </ul>
    </section>

    <section>
      <h3>This Week</h3>
      <ul>
        <li>Mon &mdash; C++ notes</li>
        <li>Wed &mdash; Networking quiz</li>
        <li>Fri &mdash; Python practice</li>
      </ul>
    </section>

    <section>
      <h3>Study Tip</h3>
      <p>Study for 25 minutes, then take a 5 minute break.</p>
    </section>
  </aside>
@endsection
