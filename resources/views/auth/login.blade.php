<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Solex Argo Ferry</title>
    <style>
        body { 
            background: url('https://breathedreamgo.com/wp-content/uploads/2023/01/Snake-island-El-Nido-Palawan-Philippines.jpg') no-repeat center center fixed; 
            background-size: cover; 
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top Navigation */
        .top-nav {
            background: rgba(139, 195, 74, 0.7);
            padding: 10px 50px;
            text-align: right;
        }
        .top-nav a { color: white; text-decoration: none; font-weight: bold; font-size: 18px; }

        .container {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Logo Section */
        .logo-header {
            background: none; 
            margin-bottom: 20px;
            text-align: center;
        }

        /* Login Green Box */
        .login-box { 
            background: rgba(139, 195, 74, 0.85); 
            width: 450px; 
            padding: 35px; 
            text-align: center;
            border-radius: 5px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .login-box h2 { 
            color: white; 
            font-size: 22px; 
            margin-bottom: 25px; 
            font-weight: bold;
            letter-spacing: 1px;
        }

        .label { color: white; font-weight: bold; display: block; margin-bottom: 8px; font-size: 15px; }

        input[type="email"], input[type="password"] { 
            width: 85%; 
            padding: 12px; 
            margin-bottom: 15px; 
            border-radius: 25px; 
            border: none; 
            background: #D9D9D9;
            outline: none;
            text-align: center;
            font-size: 16px;
        }

        .login-btn { 
            background: #F5F5F5; 
            color: black; 
            font-weight: bold; 
            padding: 10px 40px; 
            border-radius: 25px; 
            border: none;
            cursor: pointer;
            margin-top: 15px;
            font-size: 16px;
            transition: 0.3s;
        }
        .login-btn:hover { background: #e0e0e0; }

        .links { margin-top: 20px; font-size: 13px; color: white; font-weight: bold; }
        .links a { color: white; text-decoration: underline; }

        /* Bottom Footer Text */
        .footer-info {
            text-align: center;
            padding: 25px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,1);
        }
        .footer-info p { margin: 5px 0; font-weight: bold; font-size: 16px; }
    </style>
</head>
<body>
    <div class="top-nav">
        <a href="{{ url('/') }}">HOME</a>
    </div>

    <div class="container">
        <div class="logo-header">
            <img src="https://i.ibb.co/GgCXPzD/6238164c-a02c-41d5-bc9d-21d90f790d85-removalai-preview.png" 
                 alt="Solex Argo New Logo" 
                 style="width: 350px; height: auto;">
        </div>

        <div class="login-box">
            <h2>LOGIN YOUR ACCOUNT</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <span class="label">EMAIL</span>
                <input type="email" name="email" required>
                
                <span class="label">PASSWORD</span>
                <input type="password" name="password" required>
                
                <br>
                <button type="submit" class="login-btn">LOGIN</button>
            </form>
            
            <div class="links">
                NO ACCOUNT? <a href="{{ route('register') }}">CLICK HERE</a>
            </div>
        </div>

        <div class="footer-info">
            <p>sa ARGO laging on the GO!</p>
            <p>San Jose Mindoro - Semirara Antique - Caluya Antique - Libertad Antique</p>
            <p>ESTD. 2019</p>
        </div>
    </div>
</body>
</html>