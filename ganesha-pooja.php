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
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic'; font-size:4.5rem">Ganesha Pooja - Remove Obstacles and Gain Blessings</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic';font-size:2.2rem">
                            Ganesha Pooja is a sacred ritual performed to seek the blessings of Lord Ganesha for wisdom, prosperity, and the removal of obstacles. Conducted by Pandit Babu Swamy Ji, this pooja helps in overcoming challenges and achieving success in all aspects of life.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic';font-size:3.2rem">Benefits of Ganesha Pooja:</h3>
                        <ul class="service-text" style="font-size:2.2rem; font-family: 'math sans bold italic'">
                            <li>✔ Removes obstacles and brings success in endeavors.</li>
                            <li>✔ Enhances wisdom, intellect, and decision-making abilities.</li>
                            <li>✔ Attracts prosperity, wealth, and good fortune.</li>
                            <li>✔ Ensures peace and harmony in personal and professional life.</li>
                            <li>✔ Provides divine protection and spiritual growth.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic'; font-size:2.2rem">
                            Experience the divine blessings of Lord Ganesha through this powerful pooja. Pandit Babu Swamy Ji ensures that every ritual is performed with devotion, guiding you toward success and happiness.
                        </p>
                    </div>
                </div>

                <!-- Right Column: Animated Service Boxes -->
                <div class="col-md-4 col-sm-12">
                    <div class="right-box">
                        <div class="service-icon">🪔</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Durga Pooja</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Invoke Goddess Durga’s power for protection and strength.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🕉️</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Kali Pooja</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Destroy negativity and gain divine energy.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🏡</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Shani Pooja</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Reduce Saturn’s malefic effects and attain peace.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('locations.php'); ?>
    <?php include('footer.php'); ?>

</body>
</html>
