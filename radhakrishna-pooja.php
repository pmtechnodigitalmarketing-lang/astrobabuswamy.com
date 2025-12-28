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
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic'; font-size:4.5rem">Radha Krishna Pooja - Attain Divine Love and Harmony</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic';font-size:2.2rem">
                            Radha Krishna Pooja is a sacred ritual dedicated to invoking the divine love and blessings of Lord Krishna and Goddess Radha. Conducted by Pandit Babu Swamy Ji, this pooja enhances love, devotion, and harmony in relationships while also bringing inner peace and spiritual growth.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic';font-size:3.2rem">Benefits of Radha Krishna Pooja:</h3>
                        <ul class="service-text  " style="font-size:2.2rem; font-family: 'math sans bold italic'">
                            <li>✔ Strengthens love and emotional bonds in relationships.</li>
                            <li>✔ Removes misunderstandings and negative energies between partners.</li>
                            <li>✔ Attracts divine blessings for a blissful and harmonious married life.</li>
                            <li>✔ Enhances devotion and spiritual connection with Lord Krishna.</li>
                            <li>✔ Helps in attaining peace, prosperity, and divine protection.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic'; font-size:2.2rem">
                            Experience the divine grace of Radha and Krishna through this sacred pooja. Pandit Babu Swamy Ji ensures that every ritual is performed with utmost dedication, bringing you closer to divine love and happiness.
                        </p>
                    </div>
                </div>

                <!-- Right Column: Animated Service Boxes -->
                <div class="col-md-4 col-sm-12">
                    <div class="right-box">
                        <div class="service-icon">🪔</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Navagraha Pooja</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Balance planetary influences in your life.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🕉️</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Rudrabhishek</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Invoke Lord Shiva’s blessings for protection.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🏡</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Vastu Pooja</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Create harmony in your home and workspace.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('locations.php'); ?>
    <?php include('footer.php'); ?>

</body>
</html>
