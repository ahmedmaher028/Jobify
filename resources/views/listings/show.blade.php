<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $listing->title }} | Jobify</title>
</head>
<body>
  <a href="/">Back to jobs</a>
  <h1>{{ $listing->title }}</h1>
  <p>{{ $listing->company }} - {{ $listing->location }}</p>
  <p>{{ $listing->tags }}</p>
  <div>{{ $listing->description }}</div>
</body>
</html>
