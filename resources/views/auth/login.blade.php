<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Daily Mart</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #e1f0fb;
            color: #17263b;
            font: 16px/1.5 system-ui, sans-serif;
        }

        main {
            width: min(100%, 400px);
            padding: 32px;
            background: white;
            border: 1px solid #b8d6f4;
            border-radius: 20px;
        }

        h1 { margin: 0 0 24px; }
        label { display: block; margin-bottom: 6px; }

        input, button {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #aabbd0;
            border-radius: 8px;
            font: inherit;
        }

        .field { margin-bottom: 16px; }
        .error { margin: 6px 0 0; color: #a11e31; }

        button {
            background: #24376c;
            color: white;
            border-color: #24376c;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <main>
        <h1>Masuk ke Daily Mart</h1>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}"
                       autocomplete="username" maxlength="45" required>
                @error('username')
                    <p class="error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password"
                       autocomplete="current-password" required>
                @error('password')
                    <p class="error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
