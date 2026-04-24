<!DOCTYPE html>
<html>
<head>
    <title>Create Account - Solex Argo</title>
    <style>
        body { 
            background: url('https://breathedreamgo.com/wp-content/uploads/2023/01/Snake-island-El-Nido-Palawan-Philippines.jpg') no-repeat center center fixed; 
            background-size: cover; 
            font-family: sans-serif; 
            margin: 0; 
        }
        
        .top-nav { background: rgba(139, 195, 74, 0.7); padding: 10px; text-align: right; }
        .top-nav a { color: white; text-decoration: none; font-weight: bold; margin-right: 50px; }
        
        /* Pinaka-importante: Row ang direction para magkatabi sila */
        .main-container { 
            display: flex; 
            flex-direction: row; 
            justify-content: center; 
            align-items: center; 
            min-height: 85vh; 
            gap: 40px; /* Space sa pagitan ng logo at form */
            padding: 20px; 
        }
        
        /* Logo sa kaliwa */
        .logo-header {
            background: none; 
            text-align: center;
        }

        .register-box { 
            background: rgba(139, 195, 74, 0.85); 
            padding: 25px 35px; 
            width: 450px; 
            border-radius: 10px; 
            color: white; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .register-box h2 { margin-top: 0; text-align: center; letter-spacing: 1px; font-size: 20px; }
        
        label { display: block; font-weight: bold; font-size: 12px; margin-top: 8px; }
        
        input[type="text"], input[type="email"], input[type="password"] { 
            width: 100%; padding: 10px; border-radius: 20px; border: none; background: #D9D9D9; margin-bottom: 2px; box-sizing: border-box; outline: none;
        }
        
        .gender-section { margin: 12px 0; font-weight: bold; font-size: 14px; }
        
        .submit-btn { 
            background: #F5F5F5; 
            border: none; 
            padding: 10px 40px; 
            border-radius: 20px; 
            font-weight: bold; 
            cursor: pointer; 
            display: block; 
            margin: 15px auto 0; 
            transition: 0.3s;
        }
        .submit-btn:hover { background: #e0e0e0; }

        .footer-text { 
            text-align: center; 
            color: white; 
            text-shadow: 2px 2px 4px rgba(0,0,0,1); 
            padding-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="top-nav"><a href="/">HOME</a></div>
    
    <div class="main-container">
        <div class="logo-header">
            <img src="https://i.ibb.co/GgCXPzD/6238164c-a02c-41d5-bc9d-21d90f790d85-removalai-preview.png" 
                 alt="Solex Argo New Logo" 
                 style="width: 400px; height: auto;"> </div>

        <div class="register-box">
            <h2>CREATE ACCOUNT</h2>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <label>FIRSTNAME</label><input type="text" name="firstname" required>
                <label>LASTNAME</label><input type="text" name="lastname" required>
                <label>EMAIL</label><input type="email" name="email" required>
                <label>PASSWORD</label><input type="password" name="password" required>
                <label>CONFIRM PASSWORD</label><input type="password" name="password_confirmation" required>
                
                <div class="gender-section">
                    <label style="display: inline-block; margin-right: 15px;">GENDER:</label>
                    <input type="radio" name="gender" value="male"> MALE 
                    <input type="radio" name="gender" value="female"> FEMALE
                </div>
                
                <label>CONTACT NUMBER</label><input type="text" name="contact" required>
                <button type="submit" class="submit-btn">SUBMIT</button>
            </form>
        </div>
    </div>

    <div class="footer-text">
        <p><b>sa ARGO laging on the GO!</b></p>
        <p>San Jose Mindoro - Semirara Antique - Caluya Antique - Libertad Antique</p>
        <p style="font-size: 12px;">ESTD. 2019</p>
    </div>
</body>
</html>