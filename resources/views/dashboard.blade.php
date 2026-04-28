<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Solex Argo</title>
    <style>
        /* CSS RESET & BASE STYLES */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            overflow-x: hidden;
        }

        /* NAVBAR SECTION */
        .top-navbar {
            background-color: #cbdcb4;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 40px;
            height: 60px;
            position: relative;
            z-index: 1000;
        }

        .logo-top { display: flex; align-items: center; }
        .logo-top img { height: 45px; }

        .nav-actions { display: flex; gap: 15px; }

        .nav-btn {
            background-color: #e0e0e0;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: none;
            cursor: pointer;
        }

        .account-icon {
            width: 24px;
            height: 24px;
            background-color: #4CAF50;
            border-radius: 50%;
            border: 2px solid white;
        }

        /* ACCOUNT MODAL (The Side Box) */
        .account-modal {
            display: none; 
            position: absolute;
            top: 65px;
            right: 40px;
            width: 300px;
            background-color: #e0e0e0;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            z-index: 2000;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 18px;
            color: #333;
            line-height: 1.2;
        }

        .user-avatar-large {
            width: 70px;
            height: 70px;
            background-color: #4CAF50;
            border-radius: 50%;
            border: 4px solid white;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .user-avatar-large::after { content: '👤'; font-size: 35px; color: white; }

        .modal-menu { display: flex; flex-direction: column; gap: 10px; }

        .modal-menu a, .modal-menu button {
            background: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            color: black;
            font-weight: bold;
            text-align: center;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: block;
            width: 100%;
            font-family: inherit;
        }

        /* LOGOUT CONFIRMATION MODAL (Center Screen) */
        .logout-overlay {
            display: none; 
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 3000;
            justify-content: center;
            align-items: center;
        }

        .logout-box {
            background: #d9d9d9; 
            padding: 50px 40px;
            border-radius: 5px;
            width: 400px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }

        .logout-box h3 {
            margin: 0 0 40px 0;
            font-size: 22px;
            font-weight: bold;
            color: #000;
        }

        .logout-actions {
            display: flex;
            justify-content: center;
            gap: 40px;
        }

        .btn-modal {
            background: white;
            border: none;
            padding: 12px 0;
            width: 110px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 18px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        /* HERO SECTION */
        .hero-banner {
            background: linear-gradient(rgba(0,0,0,0.15), rgba(0,0,0,0.15)), 
                        url('https://breathedreamgo.com/wp-content/uploads/2023/01/Snake-island-El-Nido-Palawan-Philippines.jpg');
            background-size: cover;
            background-position: center;
            height: 450px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .center-logo-wrap {
            width: 130px;
            height: 130px;
            background: white;
            border-radius: 50%;
            border: 6px solid #FFEB3B;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            margin-bottom: 25px;
        }
        .center-logo-wrap img { width: 85%; }

        .search-container { width: 85%; max-width: 850px; }

        .search-input-wrap {
            background: rgba(235, 235, 235, 0.95);
            padding: 12px 25px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .search-icon-circle {
            background: #4CAF50;
            color: white;
            width: 35px;
            height: 35px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            margin-right: 15px;
        }

        .search-input-wrap input {
            border: none;
            background: transparent;
            width: 100%;
            font-size: 18px;
            font-weight: 800;
            color: #333;
            outline: none;
        }

        /* FERRY SECTION */
        .ferry-section { padding: 40px; background: white; }
        .ferry-title { color: #689f38; font-size: 24px; font-weight: bold; font-style: italic; margin-bottom: 25px; }
        .ferry-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .ferry-card { text-align: center; }
        .ferry-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 4px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .ferry-name { margin-top: 15px; color: #689f38; font-weight: bold; font-size: 16px; text-transform: uppercase; }

        .overlay-bg {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 500;
        }

        @media (max-width: 768px) {
            .ferry-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="overlay-bg" id="overlayBg"></div>

    <div class="top-navbar">
        <div class="logo-top">
            <img src="https://i.ibb.co/VphHKC4m/cropped-image.png" alt="Argo Logo">
        </div>
        <div class="nav-actions">
      

<a href="{{ route('contact.us') }}" class="nav-btn">CONTACT US</a>
            <button class="nav-btn" id="accountBtn">
                MY ACCOUNT 
                <span class="account-icon"></span>
            </button>
        </div>

        <div class="account-modal" id="accountModal">
            <div class="modal-header">
                <h3>Hello Mr. {{ Auth::user()->lastname }},</h3>
                <div class="user-avatar-large"></div>
            </div>
            
            <div class="modal-menu">
                <a href="{{ route('profile.edit') }}">Edit profile</a>
                <a href="{{ route('bookings.manage') }}">Manage Booking</a>
                <button type="button" id="logoutTrigger">Logout</button>
            </div>
        </div>
    </div>

    <div class="hero-banner">
        <div class="center-logo-wrap">
            <img src="https://i.ibb.co/VphHKC4m/cropped-image.png" alt="Argo Circle">
        </div>

        <div class="search-container">
            <div class="search-input-wrap">
                <div class="search-icon-circle">🔍</div>
                <input type="text" placeholder="SEARCH DATE OF TRIPS" readonly>
            </div>
        </div>
    </div>

    <div class="ferry-section">
        <div class="ferry-title">Our ferries,</div>
        <div class="ferry-grid">
            <div class="ferry-card">
                <img src="https://scontent.fmnl34-1.fna.fbcdn.net/v/t39.30808-6/475441670_2083292975466327_7723894891719308743_n.jpg?_nc_cat=109&ccb=1-7&_nc_sid=7b2446&_nc_eui2=AeE_1etMn9WMo4tW3EMI8sR067HFuH_VsJnrscW4f9WwmTabcKd5z61Dky10wFoOCm1k8rlmWQiIO1QSwMkumn8C&_nc_ohc=0G1oBLckZYYQ7kNvwFFUySV&_nc_oc=AdqqY_bkfr96zDwm-WK6ISYJM4MvEtAFisKrDx4_1G7CbJmqfBRfBXDkaEbdINvUK5V4emNCU_n-OfRCDpZCYTNR&_nc_zt=23&_nc_ht=scontent.fmnl34-1.fna&_nc_gid=c-X4b2xGdiOz2yHmb9kvgA&_nc_ss=7b2a8&oh=00_Af3KBlumGFbo_uu-axHuXh5PpZZG1cjnO9_qMNQfyKBpWw&oe=69F6AE3F" alt="MV Saint Augustine">
                <div class="ferry-name">MV SAINT AUGUSTINE DE UBON</div>
            </div>
            <div class="ferry-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRpleRvcvE-i0EcK2WNp2UrMNCDoxVZI18blA&s" alt="MV Argo De Oro">
                <div class="ferry-name">MV ARGO DE ORO 1</div>
            </div>
            <div class="ferry-card">
                <img src="https://scontent.fmnl34-1.fna.fbcdn.net/v/t39.30808-6/547294821_1218618343633043_8818555095112252027_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=7b2446&_nc_eui2=AeHfEsqJZp0G_0wPef2TbQRlpO6TyBFwsXSk7pPIEXCxdMWNgyh4rNrr-pUHWEhq5cGEwYMFIbaZMwHFelIDNezD&_nc_ohc=K6j0-Xa6GDQQ7kNvwH51lMI&_nc_oc=Adr9GY6AVaAIisuBXnKnDZEIKF_SoKhQGvcp1MTZ4GWZ5RCu0W2i8uH7-47wYR7eDoXH0UehDVovjk-KhHHoWAmV&_nc_zt=23&_nc_ht=scontent.fmnl34-1.fna&_nc_gid=3iW10NAhWW79aorMvD4CAw&_nc_ss=7b2a8&oh=00_Af1KA3MVF0U8Kz9I_vm2DhnVWGpo7hv2kJeFabq9XuB21Q&oe=69F69457" alt="MV Stilla Mariz">
                <div class="ferry-name">MV STILLA MARIZ</div>
            </div>
        </div>
    </div>

    <div class="logout-overlay" id="logoutModal">
        <div class="logout-box">
            <h3>Continue logging out?</h3>
            <div class="logout-actions">
                <button class="btn-modal" id="closeLogout">NO</button>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <button class="btn-modal" onclick="document.getElementById('logout-form').submit();">YES</button>
            </div>
        </div>
    </div>

    <script>
        const accountBtn = document.getElementById('accountBtn');
        const accountModal = document.getElementById('accountModal');
        const overlayBg = document.getElementById('overlayBg');
        
        const logoutTrigger = document.getElementById('logoutTrigger');
        const logoutModal = document.getElementById('logoutModal');
        const closeLogout = document.getElementById('closeLogout');

        // Toggle Account Modal
        accountBtn.addEventListener('click', () => {
            const isVisible = accountModal.style.display === 'block';
            accountModal.style.display = isVisible ? 'none' : 'block';
            overlayBg.style.display = isVisible ? 'none' : 'block';
        });

        // Open Logout Confirmation
        logoutTrigger.addEventListener('click', () => {
            accountModal.style.display = 'none'; // Close the side menu first
            logoutModal.style.display = 'flex';
            overlayBg.style.display = 'block'; // Keep overlay for focus
        });

        // Close Logout Modal
        closeLogout.addEventListener('click', () => {
            logoutModal.style.display = 'none';
            overlayBg.style.display = 'none';
        });

        // Close everything when clicking background
        overlayBg.addEventListener('click', () => {
            accountModal.style.display = 'none';
            logoutModal.style.display = 'none';
            overlayBg.style.display = 'none';
        });
    </script>
</body>
</html>