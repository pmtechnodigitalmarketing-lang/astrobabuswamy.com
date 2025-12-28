<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psychic Sanju</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Original styles preserved */
        .psychic-profile {
            background: #849370;
            padding: 80px 0;
        }

        .service-boxes {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .service-box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(255,75,43,0.1);
            flex: 1;
        }

        .box-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .image-container > div {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 20px 20px 0 rgba(255,75,43,0.1);
        }

        /* Original animations preserved */
        @keyframes imageCycle {
            0% { opacity: 0; }
            5% { opacity: 1; }
            30% { opacity: 1; }
            35% { opacity: 0; }
            100% { opacity: 0; }
        }

        @keyframes floatIcon {
            0% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0); }
        }

        
    /* ... (keep all original styles) ... */

    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .psychic-profile {
            padding: 40px 0;
        }
        
        .row.align-items-stretch {
            flex-direction: column;
        }
        
        .image-container {
            padding-left: 0 !important;
            margin-top: 30px;
            display: flex;
            justify-content: center;
        }
        
        .image-container > div {
            height: auto !important;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .image-container img {
            object-fit: contain !important;
            height: auto !important;
            max-height: 400px;
        }
        
        .service-box h3 {
            font-size: 2.5rem !important;
        }
        
        .service-box p {
            font-size: 1.6rem !important;
        }
    }

    @media (max-width: 576px) {
        .image-container > div {
            max-width: 300px;
        }
        
        .image-container img {
            max-height: 300px;
        }
        
        .service-box h3 {
            font-size: 2rem !important;
        }
        
        .service-box p {
            font-size: 1.4rem !important;
        }
    }
</style>
</head>
<body>
    <!-- Your original content preserved exactly -->
    <section class="psychic-profile">
        <div class="container">
            <div class="row align-items-stretch">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="service-boxes">
                        <div class="service-box">
                            <div class="box-header">
                                <div class="icon" style="background: #FF4B2B;">
                                    <span style="color: white; font-size: 20px;">🔮</span>
                                </div>
                                <h3 style="color: #FF4B2B; margin: 0; font-size:3.4rem; font-family: 'math sans bold italic'">Get Rid of Bad Luck Fast</h3>
                            </div>
                            <p style="color: #666; line-height: 1.6; margin: 0; font-size: 2rem; font-family: 'math sans bold italic'">
                            Get rid of bad luck fast with powerful astrology solutions. Clear negative energy, remove blockages, and attract positive vibes for a brighter future.
                            </p>
                        </div>

                        <div class="service-box">
                            <div class="box-header">
                                <div class="icon" style="background: #FF416C;">
                                    <span style="color: white; font-size: 20px;">💖</span>
                                </div>
                                <h3 style="color: #FF416C; margin: 0; font-size:3.4rem; font-family: 'math sans bold italic'">Reconnect with Lost Love</h3>
                            </div>
                            <p style="color: #666; line-height: 1.6; margin: 0; font-size: 2rem; font-family: 'math sans bold italic'">
                            Reconnect with lost love using powerful astrology methods to heal your bond, reignite passion, and restore harmony in your relationship. Find love again today
                            </p>
                        </div>

                        <div class="service-box">
                            <div class="box-header">
                                <div class="icon" style="background: #FF6B6B;">
                                    <span style="color: white; font-size: 20px;">✨</span>
                                </div>
                                <h3 style="color: #FF6B6B; margin: 0; font-size: 3.4rem; font-family: 'math sans bold italic'">Unlock Your Partners Heart</h3>
                            </div>
                            <p style="color: #666; line-height: 1.6; margin: 0; font-size: 2rem; font-family: 'math sans bold italic'">
                            Unlock your partners heart with powerful astrology solutions to enhance love, deepen connection, and create lasting affection in your relationship.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="image-container h-100" style="position: relative; padding-left: 30px; height: 100%;">
                        <div style="height: 100%; border-radius: 20px; overflow: hidden; box-shadow: 20px 20px 0 rgba(255,75,43,0.1);">
                            <img src="./images/pbsgod.jpg" alt="Psychic Sanju" class="img-fluid h-100" 
                                 style="object-fit: cover; width: 100%;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional services section preserved -->
    <section class="psychic-services" style="background: #DDE5CD; padding: 60px 0;">
        
<div class="container">
            <div class="row g-3">
                <!-- Energy Cleansing -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="service-box">
                        <div class="image-container" 
                             style="height: 180px; border-radius: 8px; overflow: hidden; position: relative; margin-bottom: 15px;">
                            <img src="./images/pm1.jpg" style="position: absolute; width: 100%; height: 100%; object-fit: cover; animation: imageCycle 9s infinite; opacity: 0;">
                            <img src="./images/pm1,2.jpg" style="position: absolute; width: 100%; height: 100%; object-fit: cover; animation: imageCycle 9s infinite 3s; opacity: 0;">
                            <img src="./images/pm1,3.jpg" style="position: absolute; width: 100%; height: 100%; object-fit: cover; animation: imageCycle 9s infinite 6s; opacity: 0;">
                        </div>
                        <div class="service-content">
                            <h3 style="color: #FF4B2B; margin-bottom: 12px; font-size:2.6rem">
                                <span class="icon" style="margin-right: 8px;">🔮</span>
                                Powerful Energy Healing
                            </h3>
                            <p style="color: #666; font-size:1.8rem">Powerful energy healing to remove negativity, restore balance, and attract positivity fast.</p>
                        </div>
                    </div>
                </div>

                <!-- Love Reconciliation -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="service-box">
                        <div class="image-container" 
                             style="height: 180px; border-radius: 8px; overflow: hidden; position: relative; margin-bottom: 15px;">
                            <img src="./images/pm2.jpg" style="position: absolute; width: 100%; height: 100%; object-fit: cover; animation: imageCycle 9s infinite; opacity: 0;">
                            <img src="./images/pm2,2.jpg" style="position: absolute; width: 100%; height: 100%; object-fit: cover; animation: imageCycle 9s infinite 3s; opacity: 0;">
                            <img src="./images/pm2,3.jpg" style="position: absolute; width: 100%; height: 100%; object-fit: cover; animation: imageCycle 9s infinite 6s; opacity: 0;">
                        </div>
                        <div class="service-content">
                            <h3 style="color: #FF416C; margin-bottom: 12px;  font-size:2.6rem">
                                <span class="icon" style="margin-right: 8px;">💖</span>
                                Get Love Back Quickly
                            </h3>
                            <p style="color: #666; font-size:1.8rem">Get love back quickly with powerful astrology solutions to restore passion and happiness.</p>
                        </div>
                    </div>
                </div>

                <!-- Relationship Repair -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="service-box">
                        <div class="image-container" 
                             style="height: 180px; border-radius: 8px; overflow: hidden; position: relative; margin-bottom: 15px;">
                            <img src="./images/pm3.jpg" style="position: absolute; width: 100%; height: 100%; object-fit: cover; animation: imageCycle 9s infinite; opacity: 0;">
                            <img src="./images/pm3,1.jpg" style="position: absolute; width: 100%; height: 100%; object-fit: cover; animation: imageCycle 9s infinite 3s; opacity: 0;">
                            <img src="./images/pm3,2.jpg" style="position: absolute; width: 100%; height: 100%; object-fit: cover; animation: imageCycle 9s infinite 6s; opacity: 0;">
                        </div>
                        <div class="service-content">
                            <h3 style="color: #FF6B6B; margin-bottom: 12px;  font-size:2.6rem">
                                <span class="icon" style="margin-right: 8px;">✨</span>
                                Restore Love in 9 Days
                            </h3>
                            <p style="color: #666; font-size:1.8rem">Restore love in 9 days with powerful astrology to reunite, heal, and strengthen your bond.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>




