<article class="card">
    <figure>
        @if (!empty($resource['ThumbnailFile']))
            <img src="uploads/{{ rawurlencode(basename($resource['ThumbnailFile'])) }}"
                 alt="{{ $resource['ResourceTitle'] }}" />
        @else
            <img src="{{ $resource['CourseID'] . '.png' }}"
                 alt="{{ $resource['ResourceTitle'] }}" />
        @endif
        <figcaption>{{ $resource['CourseTitle'] }}</figcaption>
    </figure>

    <h3>{{ $resource['ResourceTitle'] }}</h3>

    <p>{{ $resource['Description'] ?? '' }}</p>

    <p class="list-title">
        Category: {{ $resource['Category'] }}
    </p>

    <p>
        <a href="edit.php?id={{ (int) $resource['ResourceID'] }}">Edit</a> |
        <a href="delete.php?id={{ (int) $resource['ResourceID'] }}">Delete</a>
    </p>
</article>
