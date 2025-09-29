<?php
include '../controllers/sessions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gracen's Kainan - Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        /* Add custom CSS to ensure proper spacing */
        body {
            padding-bottom: 60px;
            /* Space for bottom nav */
        }

        #bottom-nav {
            z-index: 1030;
            /* Ensure it stays above other content */
        }


        #my-qr-reader {
            padding: 20px !important;
            border: 1.5px solid #b2b2b2 !important;
            border-radius: 8px;
        }

        #my-qr-reader img[alt="Info icon"] {
            display: none;
        }

        #my-qr-reader img[alt="Camera based scan"] {
            width: 100px !important;
            height: 100px !important;
        }

        button {
            padding: 10px 20px;
            border: 1px solid #b2b2b2;
            outline: none;
            border-radius: 0.25em;
            color: white;
            font-size: 15px;
            cursor: pointer;
            margin-top: 15px;
            margin-bottom: 10px;
            background-color: #1d9bf0ff;
            transition: 0.3s background-color;
        }

        button:hover {
            background-color: #0769aaff;
        }

        #html5-qrcode-anchor-scan-type-change {
            text-decoration: none !important;
            color: #1d9bf0;
        }

        video {
            width: 100% !important;
            border: 1px solid #b2b2b2 !important;
            border-radius: 0.25em;
        }
    </style>
</head>

<body class="bg-light">

    <!-- Header -->
    <header class="sticky-top bg-white shadow-sm">
        <div class="container py-2">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h4 mb-0 text-primary">Gracen's Kainan</h1>
                <div id="cart-badge" class="badge bg-primary rounded-pill d-none">0</div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="container py-3" id="main-content">
        <!-- Dynamic content will be loaded here by JavaScript -->
        <!-- Initial state: Scanning/Table Selection -->
        <div class="text-center py-5" id="scan-section">
            <div class="container">
                <h1>Scan QR Code to Order</h1>

                <div class="section">
                    <div id="my-qr-reader">
                    </div>
                </div>
            </div>
            <p class="text-muted mb-4">Point your camera at the QR code on your table</p>

        </div>
    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed-bottom bg-white border-top p-2" id="bottom-nav">
        <div class="row text-center">
            <div class="col-4">
                <a href="#" class="text-decoration-none text-primary">
                    <i class="bi bi-house d-block"></i>
                    <small>Home</small>
                </a>
            </div>
            <div class="col-4">
                <a href="delivery.php" class="text-decoration-none text-muted">
                    <i class="bi bi-bicycle d-block"></i>
                    <small>Delivery</small>
                </a>
            </div>
            <!--div class="col-3">
                <a href="#" class="text-decoration-none text-muted position-relative">
                    <i class="bi bi-cart d-block"></i>
                    <small>Cart</small>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
                        0
                    </span>
                </a>
            </!--div-->
            <div class="col-4">
                <a href="profile.php" class="text-decoration-none text-muted">
                    <i class="bi bi-person d-block"></i>
                    <small>Profile</small>
                </a>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        // Check if localStorage.getItem('tableId') is set
        // If it is set, redirect to menu.php

        if (localStorage.getItem('tableId')) {
            window.location.href = 'menu.php?msg=You occupied a table, you may now proceed to order';
        }

        if (localStorage.getItem('orderType')) {
            window.location.href = 'for-delivery.php?msg=Order placed successfully wait for rider!';
        }


        // qr script
        function domReady(fn) {
            if (
                document.readyState === "complete" ||
                document.readyState === "interactive"
            ) {
                setTimeout(fn, 1000);
            } else {
                document.addEventListener("DOMContentLoaded", fn);
            }
        }

        domReady(function() {

            // If found you qr code
            function onScanSuccess(decodeText, decodeResult) {
                //alert("You Qr is : " + decodeText, decodeResult);

                const userId = localStorage.getItem('userId');
                const formData = new FormData();
                formData.append('userId', userId);
                formData.append('qrData', decodeText);

                fetch('../controllers/customer/allocate-table.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.text())
                    .then(result => {
                        try {
                            const data = JSON.parse(result);
                            if (data.success) {
                                localStorage.setItem('tableId', data.tableId);
                                localStorage.setItem('storeId', data.storeId);
                                window.location.href = 'menu.php?msg=Welcome to Gracen\'s Kainan, you may now proceed to order';
                            } else if (data.error) {
                                showAlert(data.error, 'danger');
                            } else {
                                console.error('Unexpected response:', data);
                            }
                        } catch (error) {
                            console.error('Error parsing response:', error);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }

            let htmlscanner = new Html5QrcodeScanner(
                "my-qr-reader", {
                    fps: 10,
                    qrbos: 250
                }
            );
            htmlscanner.render(onScanSuccess);
        });
    </script>
</body>

</html>