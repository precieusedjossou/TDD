<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Connexion</title>
        <style>
            .form-container {
                max-width: 400px;
                margin: 2rem auto;
                padding: 2rem;
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                font-family: sans-serif;
            }

            .form-group {
                margin-bottom: 1rem;
            }

            label {
                display: block;
                font-weight: 600;
                margin-bottom: 0.5rem;
            }

            input {
                width: 100%;
                padding: 0.6rem;
                border: 1px solid #ccc;
                border-radius: 8px;
                box-sizing: border-box;
            }

            input:focus {
                border-color: #4F46E5;
                outline: none;
                box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2);
            }

            .error-message {
                color: #e11d48;
                font-size: 0.875rem;
                margin-top: 0.25rem;
            }

            button {
                width: 100%;
                background-color: #4F46E5;
                color: white;
                padding: 0.75rem;
                border: none;
                border-radius: 8px;
                font-weight: bold;
                cursor: pointer;
                transition: background 0.3s;
            }

            button:hover {
                background-color: #4338CA;
            }
        </style>
    </head>
    <body>

        @session('status')
            <div class="p-4 bg-green-100">
                {{ $value }}
            </div>
        @endsession 

        <form action="/login" method="POST" class="form-container">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email">
                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password">
                @error('password')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit">Se connecter</button>
        </form>
    </body>
</html>