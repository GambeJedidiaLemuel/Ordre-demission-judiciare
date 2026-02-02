<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ordre de mission</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:700,600" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>
    <form method="post" action="{{ route('login') }}">

        @csrf
        @method('POST')

        <div class="home-box">
            @if (session('error_msg'))
                <div class="error-message" style="color: rgb(185, 81, 81);">
                    {{ session('error_msg') }}
                </div>
            @endif

            @if (session('success_msg'))
                <div class="success-message" style="color: rgb(29, 255, 199);">
                    {{ session('success_msg') }}
                </div>
            @endif

            <div class="left">
                <img src="{{ asset('images/ff.jpg') }}" alt="">
            </div>
            <div class="right">
                <h4> administrateur</h4>

                <input type="email" name="email" class="email" value="{{ old('email') }}" />
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror

                <input type="password" name="password" class="email"  />
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror

                <div class="btn-container">
                    <button type="submit">Connexion</button>
                </div>
                <p>
                   Vous êtes fonctionnaire ? <a href="{{ route('Flogin') }}">Connectez-vous ici</a>
                </p>

            </div>
        </div>
    </form>
</body>
</html>
