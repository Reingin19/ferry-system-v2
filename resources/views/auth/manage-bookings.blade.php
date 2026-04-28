<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Solex Argo</title>
    <style>
        /* BASE STYLES */
        body {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), 
                        url('https://breathedreamgo.com/wp-content/uploads/2023/01/Snake-island-El-Nido-Palawan-Philippines.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex; flex-direction: column;
            overflow: hidden;
        }

        /* NAVBAR */
        .navbar {
            background-color: #cbdcb4;
            padding: 10px 40px;
            display: flex; justify-content: space-between; align-items: center;
            height: 50px;
        }
        .navbar img { height: 40px; }

        .home-top-btn {
            background-color: #cccccc;
            color: black;
            padding: 8px 30px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        /* MAIN CONTENT AREA */
        .content-area {
            flex: 1;
            display: flex; justify-content: center; align-items: center;
            padding: 20px;
        }

        .booking-container {
            background: rgba(255, 255, 255, 0.4); /* Semi-transparent grey box */
            width: 95%; max-width: 1000px;
            padding: 25px;
            border-radius: 5px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            max-height: 80vh;
            overflow-y: auto;
        }

        .booking-container h2 { 
            margin-top: 0; 
            color: #fff; 
            font-size: 24px; 
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        /* BOOKING ITEM CARD */
        .booking-item {
            background: white;
            margin-bottom: 15px;
            padding: 20px;
            border-radius: 8px;
            position: relative;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .booking-header { 
            font-weight: bold; 
            font-size: 18px; 
            margin-bottom: 15px; 
        }
        
        .booking-details-grid {
            display: flex;
            justify-content: space-between;
            font-size: 15px;
            line-height: 1.6;
        }

        .detail-column { flex: 1; }

        .status-label {
            font-weight: bold;
            margin-top: 20px;
            font-size: 16px;
            text-transform: uppercase;
        }

        .cancel-btn {
            position: absolute;
            bottom: 20px; right: 20px;
            background: white;
            border: 2px solid #000;
            padding: 6px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .cancel-btn:hover { background: #f0f0f0; }

        /* LOGO AT BOTTOM */
        .bottom-logo {
            margin-bottom: 20px;
            width: 110px; height: 110px;
            background: white; border-radius: 50%;
            border: 5px solid #FFEB3B;
            display: flex; justify-content: center; align-items: center;
            align-self: center;
        }
        .bottom-logo img { width: 85%; }

        /* CONFIRMATION MODAL */
        .confirm-overlay {
            display: none; /* Hidden by default */
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            justify-content: center; align-items: center;
        }

        .confirm-box {
            background: #d9d9d9; /* Grey gaya ng nasa screenshot */
            padding: 50px 40px;
            border-radius: 5px;
            width: 400px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }

        .confirm-box h3 {
            margin: 0 0 40px 0;
            font-size: 22px;
            font-weight: bold;
        }

        .confirm-actions {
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
    </style>
</head>
<body>

    <div class="navbar">
        <img src="https://i.ibb.co/VphHKC4m/cropped-image.png" alt="Argo Logo">
        <a href="{{ url('/dashboard') }}" class="home-top-btn">HOME</a>
    </div>

    <div class="content-area">
        <div class="booking-container">
            <h2>My bookings</h2>

            <div class="booking-item" id="roundTripCard">
                <div class="booking-header">Round Trip</div>
                
                <div class="booking-details-grid">
                    <div class="detail-column">
                        <strong>Departure:</strong> October 25, 2025 - 2:30PM<br>
                        Semirara, Antique - San Jose, Occi. Mindoro
                    </div>
                    <div class="detail-column">
                        <strong>Return:</strong> November 2, 2025 5:30PM<br>
                        San Jose, Occi. Mindoro - Semirara, Antique
                    </div>
                </div>

                <div style="margin-top: 15px; font-size: 14px;">
                    Number of passengers: 5 <br>
                    Booking ID: 5846859
                </div>

                <div class="status-label">ONGOING</div>
                <button class="cancel-btn" id="openConfirm">Cancel Booking</button>
            </div>

            <div class="booking-item">
                <div class="booking-header">One Way</div>
                
                <div class="booking-details-grid">
                    <div class="detail-column">
                        <strong>Departure:</strong> September 16, 2025 - 2:30PM<br>
                        San Jose, Occi. Mindoro - Semirara, Antique
                    </div>
                </div>

                <div style="margin-top: 15px; font-size: 14px;">
                    Number of passengers: 1 <br>
                    Booking ID: 1005146
                </div>

                <div class="status-label">COMPLETED</div>
            </div>
        </div>
    </div>

    <div class="bottom-logo">
        <img src="https://i.ibb.co/VphHKC4m/cropped-image.png" alt="Argo">
    </div>

    <div class="confirm-overlay" id="confirmModal">
        <div class="confirm-box">
            <h3>Confirm cancellation?</h3>
            <div class="confirm-actions">
                <button class="btn-modal" id="btnNo">No</button>
                <button class="btn-modal" id="btnYes">Yes</button>
            </div>
        </div>
    </div>

    <script>
        const openConfirm = document.getElementById('openConfirm');
        const confirmModal = document.getElementById('confirmModal');
        const btnNo = document.getElementById('btnNo');
        const btnYes = document.getElementById('btnYes');
        const roundTripCard = document.getElementById('roundTripCard');

        // Buksan ang confirmation modal
        openConfirm.addEventListener('click', () => {
            confirmModal.style.display = 'flex';
        });

        // Isara ang modal pag "No"
        btnNo.addEventListener('click', () => {
            confirmModal.style.display = 'none';
        });

        // "Mawawala" ang Round Trip pag "Yes"
        btnYes.addEventListener('click', () => {
            roundTripCard.style.display = 'none'; // Itago ang card
            confirmModal.style.display = 'none'; // Isara ang modal
        });

        // Isara pag clinick sa labas ng box
        window.addEventListener('click', (e) => {
            if (e.target == confirmModal) {
                confirmModal.style.display = "none";
            }
        });
    </script>

</body>
</html>