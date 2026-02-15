<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HerpesDetect</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .login-side {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .login-side h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .login-side p {
            text-align: center;
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .medical-icon {
            font-size: 80px;
            margin-bottom: 30px;
        }

        .form-side {
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-side h2 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 2rem;
        }

        .form-side .subtitle {
            color: #718096;
            margin-bottom: 40px;
            font-size: 0.95rem;
        }

        .input-group {
            margin-bottom: 25px;
            position: relative;
        }

        .input-group label {
            display: block;
            color: #4a5568;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .input-group input:focus {
            border-color: #4facfe;
            box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #718096;
        }

        .register-link a {
            color: #4facfe;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: #00f2fe;
        }

        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-side {
                padding: 40px 30px;
            }

            .medical-icon {
                font-size: 60px;
            }

            .login-side h1 {
                font-size: 2rem;
            }

            .form-side {
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-side">
            <div class="medical-icon">🏥</div>
            <h1>HerpesDetect</h1>
            <p>Plataforma profesional de diagnóstico y seguimiento médico. Tu salud es nuestra prioridad.</p>
        </div>

        <div class="form-side"> 
    <h2>Iniciar Sesión</h2> 
    <p class="subtitle">Ingresa tus credenciales para continuar</p> 

    <!-- Mostrar errores si existen -->
    @if ($errors->any())
        <div style="background: #fee; border: 1px solid #fcc; padding: 12px; border-radius: 8px; margin-bottom: 20px; color: #c33;">
            <strong>¡Error!</strong> {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}"> 
        @csrf 

        <div class="input-group"> 
            <label for="email">Correo Electrónico</label> 
            <input type="email" id="email" name="email" placeholder="tu@email.com" value="{{ old('email') }}" required> 
        </div> 

        <div class="input-group"> 
            <label for="password">Contraseña</label> 
            <input type="password" id="password" name="password" placeholder="••••••••" required> 
        </div> 

        <button type="submit" class="btn-login">Entrar</button> 
    </form> 

    <div class="register-link"> 
        ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a> 
    </div> 
</div>
    </div>
</body>
</html>