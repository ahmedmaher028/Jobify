<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Jobify | Find Your Next Great Job</title>
</head>
<body>
  <h1>Jobify</h1>

  @forelse($listings as $listing)
  <article>
    <h2><a href="/listings/{{ $listing->id }}">{{ $listing->title }}</a></h2>
    <p>{{ $listing->company }} - {{ $listing->location }}</p>
    <p>{{ $listing->tags }}</p>
  </article>
  @empty
  <p>No listings found</p>
  @endforelse

  {{ $listings->links() }}
</body>
</html>
