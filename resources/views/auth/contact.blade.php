<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Solex Argo</title>
    <style>
        body {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), 
                        url('https://breathedreamgo.com/wp-content/uploads/2023/01/Snake-island-El-Nido-Palawan-Philippines.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex; flex-direction: column;
        }

        .navbar {
            background-color: #cbdcb4;
            padding: 10px 40px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .navbar img { height: 40px; }

        .btn-top {
            background-color: #cccccc;
            color: black;
            padding: 8px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .main-container {
            flex: 1;
            display: flex; justify-content: center; align-items: center;
        }

        .contact-card {
            background: rgba(180, 180, 180, 0.9); /* Grey Overlay */
            width: 900px;
            padding: 40px;
            border-radius: 5px;
            display: flex;
            gap: 40px;
            position: relative;
        }

        /* Left Side: Contact Numbers */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            flex: 1;
            position: relative;
        }

        .phone-box {
            background: white;
            padding: 15px;
            border: 1px solid #999;
            text-align: center;
            font-size: 14px;
        }

        .phone-box strong { display: block; margin-bottom: 10px; font-size: 16px; }

        .green-call-icon {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            background: #4CAF50;
            color: white;
            width: 45px; height: 45px;
            border-radius: 50%;
            display: flex; justify-content: center; align-items: center;
            border: 3px solid white;
            font-size: 20px;
            z-index: 10;
        }

        /* Right Side: Form */
        .contact-form { flex: 1; color: black; font-weight: bold; }
        .contact-form label { display: block; margin-bottom: 5px; }
        .contact-form input {
            width: 100%; padding: 8px; margin-bottom: 15px;
            border: none; border-radius: 3px;
        }
        .contact-form textarea {
            width: 100%; height: 150px;
            border: none; border-radius: 3px;
            margin-bottom: 15px;
        }

        .send-btn {
            background: black;
            color: white;
            padding: 10px 40px;
            border-radius: 20px;
            border: none;
            float: right;
            cursor: pointer;
            font-weight: bold;
        }

        .bottom-logo {
            margin-bottom: 20px;
            width: 100px; height: 100px;
            background: white; border-radius: 50%;
            border: 4px solid #FFEB3B;
            display: flex; justify-content: center; align-items: center;
            align-self: center;
        }
        .bottom-logo img { width: 80%; }
    </style>
</head>
<body>

    <div class="navbar">
        <img src="https://i.ibb.co/VphHKC4m/cropped-image.png" alt="Argo Logo">
        <a href="{{ url('/dashboard') }}" class="btn-top">HOME</a>
    </div>

    <div class="main-container">
        <div class="contact-card">
            
            <div class="contact-grid">
                <div class="green-call-icon">📞</div>
                
                <div class="phone-box">
                    <strong>Argo Ferry - San Jose</strong>
                    0920 967 0968<br>0917 547 1715<br>0998 580 4186
                </div>
                <div class="phone-box">
                    <strong>Argo Ferry - Libertad</strong>
                    <br>0917 563 2817<br><br>
                </div>
                <div class="phone-box">
                    <strong>Argo Ferry - Caluya</strong>
                    <br>0963 256 5873<br><br>
                </div>
                <div class="phone-box">
                    <strong>Argo Ferry - Semirara</strong>
                    0966 359 5748<br>0907 032 7854
                </div>
            </div>

            <div class="contact-form">
                <label>Email:</label>
                <input type="email">
                
                <label>Name:</label>
                <input type="text">
                
                <label>Message</label>
                <textarea></textarea>
                
                <button class="send-btn">Send</button>
            </div>

        </div>
    </div>

    <div class="bottom-logo">
        <img src="https://i.ibb.co/VphHKC4m/cropped-image.png" alt="Argo">
    </div>

</body>
</html>