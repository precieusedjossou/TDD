<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        .form-box {
            max-width: 400px;
            margin: 40px auto;
            padding: 30px;
            background: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
        }

        .form-box label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .form-box button {
            width: 100%;
            margin:12px;
            padding: 12px;
            background-color: #4F46E5;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
            transition: background-color 0.3s ease;
        }

        .form-box button:hover {
            background-color: #3730A3;
        }
    </style>
</head>
<body>
    <form action="{{ route('contact') }}" method="POST" class="form-box" >
        @csrf
        <div>
            <label for="">Email</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <div>
            <label for="">Nom Complet</label>
            <input type="text" name="fullname" value="{{ old('fullname') }}">
        </div>

        <div>
            <label for="">Numéro de téléphone</label>
            <input type="text" name="phoneNumber" value="{{ old('phoneNumber') }}">
        </div>

        <button type="submit">Enregistrer</button>
    </form>
    @auth
    <table>
        <thead>
            <tr>
                <th>Email</th>
                <th>Nom complet</th>
                <th>Numéro de téléphone</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $contact)
                <tr>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->full_name }}</td>
                    <td>{{ $contact->phone_number }}</td>
                </tr>
                
            @endforeach
        </tbody>
    </table>
    @endauth
</body>
</html>