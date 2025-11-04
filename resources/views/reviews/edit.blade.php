<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie Review</title>
    <style>
        /* General Styles */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 2rem;
        }
        .container {
            max-width: 600px;
            margin: auto;
        }
        h1 {
            color: #333;
        }

        /* Form Container */
        .form-container {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #555;
        }
        .form-control {
            width: 100%;
            padding: 0.75rem;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.25rem;
            box-sizing: border-box; /* Important */
        }
        textarea.form-control {
            min-height: 120px;
            font-family: inherit;
        }

        /* Button */
        .btn-primary {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 0.3rem;
            font-weight: bold;
            text-align: center;
            border: none;
            cursor: pointer;
            background-color: #007bff; /* Blue for "Update" */
            color: #fff;
            font-size: 1rem;
        }

        /* Error Alert */
        .alert-danger {
            padding: 1rem;
            margin-bottom: 1.5rem;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 0.25rem;
        }
        .alert-danger ul {
            margin: 0;
            padding-left: 1.25rem;
        }

        /* Back Link */
        .back-link {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }

        /* Helper for side-by-side inputs */
        .form-row {
            display: flex;
            gap: 1.5rem;
        }
        .form-row .form-group {
            flex: 1; /* Each group takes half the space */
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('reviews.index') }}" class="back-link">&larr; Back to all reviews</a>

        <div class="form-container">
            <h1>Edit Review: {{ $review->movie_title }}</h1>

            @if ($errors->any())
                <div class="alert-danger">
                    <strong>Whoops! Something went wrong.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reviews.update', $review->id) }}" method="POST">
                @csrf
                @method('PUT') <div class="form-group">
                    <label for="movie_title">Movie Title:</label>
                    <input type="text" id="movie_title" name="movie_title" class="form-control" value="{{ old('movie_title', $review->movie_title) }}">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="genre">Genre (Optional):</label>
                        <input type="text" id="genre" name="genre" class="form-control" value="{{ old('genre', $review->genre) }}">
                    </div>
                    <div class="form-group">
                        <label for="year">Year (Optional):</label>
                        <input type="number" id="year" name="year" class="form-control" value="{{ old('year', $review->year) }}" placeholder="e.g., 2023">
                    </div>
                </div>

                <div class="form-group">
                    <label for="star_rating">Star Rating (1-5):</label>
                    <select id="star_rating" name="star_rating" class="form-control">
                        <option value="">Select a rating</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ old('star_rating', $review->star_rating) == $i ? 'selected' : '' }}>
                                {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="form-group">
                    <label for="poster_url">Poster URL (Optional):</label>
                    <input type="text" id="poster_url" name="poster_url" class="form-control" value="{{ old('poster_url', $review->poster_url) }}" placeholder="https://...">
                </div>

                <div class="form-group">
                    <label for="review_content">Review Content:</label>
                    <textarea id="review_content" name="review_content" class="form-control" rows="5">{{ old('review_content', $review->review_content) }}</textarea>
                </div>

                <div>
                    <button type="submit" class="btn-primary">Update Review</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
 