<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Movie Reviews</title>
<style>

        /* General Styles */

        body {

            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;

            background-color: #f4f7f6;

            margin: 0;

            padding: 2rem;

        }

        .container {

            max-width: 800px;

            margin: auto;

        }

        h1 {

            color: #333;

        }

        a {

            text-decoration: none;

        }

        /* Button Styles */

        .btn {

            display: inline-block;

            padding: 0.75rem 1.5rem;

            border-radius: 0.3rem;

            font-weight: bold;

            text-align: center;

            border: none;

            cursor: pointer;

        }

        .btn-primary {

            background-color: #28a745;

            color: #fff;

            margin-bottom: 2rem;

        }

        .btn-edit {

            background-color: #007bff;

            color: #fff;

            padding: 0.5rem 1rem;

        }

        .btn-delete {

            background-color: #dc3545;

            color: #fff;

            padding: 0.5rem 1rem;

            font-family: inherit;

            font-size: inherit;

        }

        /* Alert for Success Message */

        .alert-success {

            padding: 1rem;

            margin-bottom: 1.5rem;

            background-color: #d4edda;

            color: #155724;

            border: 1px solid #c3e6cb;

            border-radius: 0.25rem;

        }

        /* Review Card Styles */

        .review-card {

            background: #ffffff;

            border: 1px solid #e0e0e0;

            border-radius: 8px;

            padding: 1.5rem 2rem;

            margin-bottom: 1.5rem;

            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);

            display: flex; /* Use flexbox for layout */

            gap: 2rem; /* Space between poster and content */

        }

        .review-meta {

            font-size: 0.9rem;

            color: #6c757d;

            margin-bottom: 1rem;

            font-weight: bold;

        }

        .stars {

            font-size: 1.5rem;

            color: #ffc107; /* Gold color for stars */

            margin-bottom: 1rem;

        }

        .review-content {

            line-height: 1.6;

            color: #444;

        }

        .action-buttons {

            display: flex;

            gap: 0.5rem;

            margin-top: 1.5rem;

        }

        .action-buttons form {

            margin: 0;

        }

        /* New Poster & Details Styles */

        .poster-container {

            flex-shrink: 0; /* Prevents poster from shrinking */

            width: 150px; /* Fixed width for the poster */

        }

        .poster-container img {

            width: 100%;

            height: auto;

            border-radius: 8px;

            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);

        }

        .review-details {

            flex-grow: 1; /* Allows review details to fill the space */

        }

        .review-details h2 {

             margin-top: 0;

             color: #333;

        }
</style>
</head>
<body>
<div class="container">
<h1>All Movie Reviews</h1>
<a href="{{ route('reviews.create') }}" class="btn btn-primary">Add New Review</a>

        @if (session('success'))
<div class="alert-success">

                {{ session('success') }}
</div>

        @endif

        @forelse ($reviews as $review)
<div class="review-card">

                @if ($review->poster_url)
<div class="poster-container">
<img src="{{ $review->poster_url }}" alt="{{ $review->movie_title }} Poster">
</div>

                @endif
<div class="review-details">
<h2>{{ $review->movie_title }}</h2>
<div class="stars">

                        @for ($i = 1; $i <= 5; $i++)

                            @if ($i <= $review->star_rating)
<span>&#9733;</span> @else
<span>&#9734;</span> @endif

                        @endfor
</div>
<p class="review-meta">

                        @if($review->year)
<span>{{ $review->year }}</span>

                        @endif

                        @if($review->year && $review->genre)
<span> &middot; </span> @endif

                        @if($review->genre)
<span>{{ $review->genre }}</span>

                        @endif

                        @if($review->year || $review->genre)
<br>

                        @endif
<span style="font-weight:normal; font-style: italic;">Reviewed on: {{ $review->created_at->format('M d, Y') }}</span>
</p>
<div class="review-content">
<p>{{ $review->review_content }}</p>
</div>
<div class="action-buttons">
<a href="{{ route('reviews.edit', $review->id) }}" class="btn btn-edit">

                            Edit
</a>
<form action="{{ route('reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this review?');">

                            @csrf

                            @method('DELETE')
<button type="submit" class="btn btn-delete">

                                Delete
</button>
</form>
</div>
</div>
</div>

        @empty
<div class="review-card">
<p>No reviews yet. Be the first to add one!</p>
</div>

        @endforelse
</div>
</body>
</html>
 