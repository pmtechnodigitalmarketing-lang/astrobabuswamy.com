<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css"> <!-- External CSS for better organization -->
    
    <?php include('header.php'); ?>

    <style>
        /* Background Animation */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animated-bg {
            background: linear-gradient(270deg, #849370, #32583E, #120136,#849370);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            padding: 80px 0;
            color: #fff;
        }

        /* Box Animation for Left Side */
        @keyframes floatLeftBox {
            0% { transform: translateY(0px); }
            50% { transform: translateY(10px); }
            100% { transform: translateY(0px); }
        }
        .left-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            animation: floatLeftBox 3s ease-in-out infinite;
            text-align: left;
        }

        /* Right Side Box Animation */
        @keyframes floatBoxes {
            0% { transform: translateY(0px); }
            50% { transform: translateY(15px); }
            100% { transform: translateY(0px); }
        }
        .right-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            animation: floatBoxes 3s ease-in-out infinite;
            text-align: center;
            margin-bottom: 15px;
        }
        .service-icon {
            font-size: 40px;
            margin-bottom: 10px;
            color: gold;
        }
    </style>
</head>
<body>

    <!-- Astrology Pooja Services Section -->
    <section class="animated-bg">
        <div class="container">
            <div class="row">
                 <!-- Left Column: Box Shape with Animation -->
                 <div class="col-md-8 col-sm-12">
                    <div class="left-box">
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic'; font-size:4.5rem">Hanuman Pooja - Seek Strength and Protection</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic';font-size:2.2rem">
                            Hanuman Pooja is a powerful ritual dedicated to Lord Hanuman, known for his strength, courage, and protection. Conducted by Pandit Babu Swamy Ji, this pooja helps in overcoming fears, negative energies, and obstacles in life while bringing peace and success.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic';font-size:3.2rem">Benefits of Hanuman Pooja:</h3>
                        <ul class="service-text" style="font-size:2.2rem; font-family: 'math sans bold italic'">
                            <li>✔ Removes fear, negativity, and evil energies.</li>
                            <li>✔ Boosts strength, confidence, and determination.</li>
                            <li>✔ Helps in overcoming obstacles and challenges.</li>
                            <li>✔ Brings protection and spiritual upliftment.</li>
                            <li>✔ Enhances devotion and connection with Lord Hanuman.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic'; font-size:2.2rem">
                            Experience divine protection and blessings through this sacred pooja performed by Pandit Babu Swamy Ji, ensuring peace and prosperity in life.
                        </p>
                    </div>
                </div>

                <!-- Right Column: Animated Service Boxes -->
                <div class="col-md-4 col-sm-12">
                    <div class="right-box">
                        <div class="service-icon">🔥</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Maha Mrityunjaya Jaap</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Invoke Lord Shiva for health and longevity.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">💰</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Lakshmi Pooja</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Attract wealth, prosperity, and financial stability.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🌟</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Saraswati Pooja</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Enhance knowledge, wisdom, and success in education.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('locations.php'); ?>
    <?php include('footer.php'); ?>

</body>
</html>
