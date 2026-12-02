
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Validation Form</title>

    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }

        input, textarea {
            width: 350px;
            padding: 8px;
        }

        .error-message {
            color: red;
        }

        button {
            padding: 8px 20px;
            cursor: pointer;
        }

        .success {
            color: green;
        }
    </style>
</head>
<body>

    <h2>Validation Form</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <p>
            Title<br>
            <input type="text" name="title" value="{{ old('title') }}">

            <br>
            <span class="error-message">
                {{ $errors->first('title') }}
            </span>
        </p>

        <p>
            Description<br>
            <textarea name="description" rows="5" cols="40">{{ old('description') }}</textarea>

            <br>
            <span class="error-message">
                {{ $errors->first('description') }}
            </span>
        </p>

        <button type="submit">Submit</button>
    </form>

</body>
</html>
