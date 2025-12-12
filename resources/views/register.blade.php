<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="login-bg"></div>
    <div class="bg"></div>
        <img src='../images/logo2.png' class="login-logo2">

        <div class="login-container">
            <img src="../images/logo1.png" class="login-logo1" alt="School Logo">

            <div class="login-card">
                <h2>Register</h2>

                
                @if ($errors->any())
                    <div style="color:red; text-align:center; margin-bottom:10px;">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf

                    <input name="name" type="text" class="input-field" placeholder="Name" required>
                    <input name="email" type="email" class="input-field" placeholder="Email" required>
                    <input name="password" type="password" class="input-field" placeholder="Password" required>

                    <button type="submit" class="login-btn">Register</button>
                </form>

                <p class="terms">
                    Already have an account?
                    <a href="{{ route('login') }}">Login</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
