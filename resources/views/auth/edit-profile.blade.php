<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Solex Argo</title>
    <style>
        /* BASE STYLES */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                        url('https://breathedreamgo.com/wp-content/uploads/2023/01/Snake-island-El-Nido-Palawan-Philippines.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar {
            background-color: #cbdcb4;
            padding: 10px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 50px;
        }
        .navbar img { height: 40px; }

        /* MAIN CONTAINER */
        .profile-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .profile-card {
            background: white;
            width: 90%;
            max-width: 900px;
            display: flex;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
        }

        /* LEFT SIDE (Avatar & Links) */
        .profile-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-right: 2px solid #f0f0f0;
            padding-right: 20px;
        }

        .avatar-circle {
            width: 150px;
            height: 150px;
            background-color: #4CAF50;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }
        .avatar-circle::after { content: '👤'; font-size: 80px; color: white; }

        .profile-left a {
            text-decoration: underline;
            color: black;
            font-weight: bold;
            margin-top: 15px;
            font-size: 14px;
            cursor: pointer;
        }

        /* RIGHT SIDE (Form) */
        .profile-right {
            flex: 2;
            padding-left: 40px;
        }

        .info-row {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .info-row label {
            width: 150px;
            font-weight: bold;
            font-size: 16px;
        }

        .info-row div {
            flex: 1;
            background-color: #e0e0e0;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: bold;
        }

        .home-btn {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background-color: #cccccc;
            color: black;
            padding: 10px 40px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
        }

        /* LOGO SA BABA */
        .bottom-logo {
            margin-top: 20px;
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            border: 4px solid #FFEB3B;
            display: flex;
            justify-content: center;
            align-items: center;
            align-self: center;
            margin-bottom: 20px;
        }
        .bottom-logo img { width: 80%; }

        /* MODAL / POP-UP STYLES (Change Password) */
        .modal-overlay {
            display: none; /* Tago muna */
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6); /* Grey overlay */
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.5);
            text-align: left;
        }

        .modal-content h3 {
            margin-top: 0;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }

        .modal-form-group {
            margin-bottom: 15px;
        }

        .modal-form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .modal-form-group input {
            width: 100%;
            padding: 10px;
            border: none;
            background-color: #e0e0e0;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .save-btn {
            display: block;
            width: 150px;
            margin: 20px auto 0;
            background-color: #e0e0e0;
            border: none;
            padding: 10px;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <img src="https://i.ibb.co/VphHKC4m/cropped-image.png" alt="Argo Logo">
    </div>

    <div class="profile-container">
        <div class="profile-card">
            <div class="profile-left">
                <div class="avatar-circle"></div>
                <a href="#">Change profile picture</a>
                <a id="openPasswordModal">Change password</a>
            </div>

            <div class="profile-right">
                <div class="info-row">
                    <label>First Name:</label>
                    <div>{{ Auth::user()->firstname ?? 'JUAN' }}</div>
                </div>
                <div class="info-row">
                    <label>Last Name:</label>
                    <div>{{ Auth::user()->lastname ?? 'DELA CRUZ' }}</div>
                </div>
                <div class="info-row">
                    <label>Email Address:</label>
                    <div>{{ Auth::user()->email ?? 'juandelacruz@gmail.com' }}</div>
                </div>
                <div class="info-row">
                    <label>Gender:</label>
                    <div>{{ Auth::user()->gender ?? 'Male' }}</div>
                </div>
                <div class="info-row">
                    <label>Contact Number:</label>
                    <div>{{ Auth::user()->contact_number ?? '09473890655' }}</div>
                </div>

                <a href="{{ url('/dashboard') }}" class="home-btn">HOME</a>
            </div>
        </div>
    </div>

    <div class="bottom-logo">
        <img src="https://i.ibb.co/VphHKC4m/cropped-image.png" alt="Argo">
    </div>

    <div class="modal-overlay" id="passwordModal">
        <div class="modal-content">
            <h3>Change Password</h3>
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <div class="modal-form-group">
                    <label>Old Password:</label>
                    <input type="password" name="old_password" required>
                </div>
                <div class="modal-form-group">
                    <label>New Password:</label>
                    <input type="password" name="new_password" required>
                </div>
                <div class="modal-form-group">
                    <label>Confirm New Password:</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="save-btn">SAVE</button>
            </form>
        </div>
    </div>

    <script>
        const openBtn = document.getElementById('openPasswordModal');
        const modal = document.getElementById('passwordModal');

        // Buksan ang modal pag kinlick yung link
        openBtn.addEventListener('click', (e) => {
            e.preventDefault();
            modal.style.display = 'flex';
        });

        // Isara ang modal pag kinlick sa labas ng white box
        window.addEventListener('click', (e) => {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        });
    </script>

</body>
</html>