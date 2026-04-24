<!DOCTYPE html>
<html>
<head>
    <title>Solex Argo - Home</title>
    <style>
        body { 
            background: url('https://breathedreamgo.com/wp-content/uploads/2023/01/Snake-island-El-Nido-Palawan-Philippines.jpg') no-repeat center center fixed; 
            background-size: cover; 
            font-family: sans-serif; 
            margin: 0; 
        }
        
        .top-nav { background: rgba(139, 195, 74, 0.7); padding: 10px; text-align: right; }
        .top-nav a { color: white; text-decoration: none; font-weight: bold; margin-right: 50px; font-size: 18px; }
        
        .content { display: flex; justify-content: center; align-items: center; min-height: 80vh; gap: 30px; padding: 20px; }
        
        /* Circular Logo Container */
        .circle-logo { 
            width: 350px; 
            height: 350px; 
            background: white; 
            border-radius: 50%; 
            border: 8px solid #FFD700; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.3); 
            overflow: hidden; /* Importante 'to para hindi lumampas ang image sa bilog */
        }

        /* Dito natin pilit na ifi-fit yung logo sa bilog */
        .circle-logo img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; /* Kakainin nito yung buong space ng bilog */
        }

        /* Announcements Box */
        .announcement-box { 
            background: rgba(139, 195, 74, 0.9); 
            width: 600px; 
            padding: 20px; 
            border-radius: 5px; 
            color: white; 
            height: 400px; 
            overflow-y: auto; 
        }
        .announcement-box h2 { color: #FFD700; border-bottom: 2px solid white; padding-bottom: 5px; }
        
        .footer-info { 
            text-align: center; 
            color: white; 
            text-shadow: 2px 2px 4px black; 
            margin-top: -50px; 
        }
    </style>
</head>
<body>
    <div class="top-nav">
        <a href="{{ route('login') }}">LOGIN</a>
    </div>

    <div class="content">
        <div class="circle-logo">
             <img src="https://i.ibb.co/VphHKC4m/cropped-image.png" alt="Solex Argo Logo">
        </div>

        <div class="announcement-box">
            <h2>Announcements:</h2>
            <p><strong>SCHEDULE UPDATE!!</strong></p>
            <p><small>(Posted: November 5, 2023 - Saturday)</small></p>
            <p>NOVEMBER 8, 2023 (Saturday)</p>
            <p>CALUYA - SEMIRARA - SAN JOSE MINDORO is CANCELLED due to TCWS No. 1 in the area...</p>
        </div>
    </div>

    <div class="footer-info">
        <p>sa ARGO laging on the GO!</p>
        <p>San Jose Mindoro - Semirara Antique - Caluya Antique - Libertad Antique</p>
        <p>ESTD. 2019</p>
    </div>
</body>
</html>