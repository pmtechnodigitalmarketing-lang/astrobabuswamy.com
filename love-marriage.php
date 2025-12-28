<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    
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

    <!-- Astrology Service Section -->
    <section class="animated-bg">
        <div class="container">
            <div class="row">
                <!-- Left Column: Box Shape with Animation -->
                <div class="col-md-8 col-sm-12">
                    <div class="left-box">
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:4.4rem">Love Marriage - Overcome Obstacles for a Happy Union</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2.2rem">
                            Love marriage faces challenges such as family disapproval, social pressures, and misunderstandings. <span class="highlighted-text">Pandit Babu Swamy Ji</span>, a renowned astrologer in Canada, provides Vedic astrology remedies to resolve love marriage issues and ensure a harmonious union.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:3.4rem">Why Choose Our Love Marriage Astrology Services?</h3>
                        <ul class="service-text" style="font-family: 'math sans bold italic' ; font-size:2rem">
                            <li>✔ Expert advice on family approval and relationship stability.</li>
                            <li>✔ Astrological remedies to remove love marriage obstacles.</li>
                            <li>✔ Strengthen the bond between couples with spiritual solutions.</li>
                            <li>✔ Guidance to overcome cultural and social pressures.</li>
                            <li>✔ Proven Vedic solutions to make your love marriage successful.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2rem">
                            If you are facing struggles in your love marriage, seek guidance from <span class="highlighted-text">Pandit Babu Swamy Ji</span>. His expertise in astrology will help bring joy, stability, and harmony to your relationship.
                        </p>
                    </div>

                    <div style="text-align: center; margin-top: 20px;">
                        <a href="contact-us.php" class="appointment-btn" style="display: inline-block; background: gold; color: #120136; padding: 12px 20px; font-size: 18px; font-weight: bold; border-radius: 30px; text-decoration: none; transition: transform 0.3s ease, box-shadow 0.3s ease; font-family: 'math sans bold italic' ">
                            Book Your Appointment
                        </a>
                    </div>
                </div>

                <!-- Right Column: Animated Service Boxes with Different Content -->
                <div class="col-md-4 col-sm-12">
                    <div class="right-box">
                        <div class="service-icon">💍</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Marriage Compatibility</h4>
                        <p style="color: white; font-family: 'math sans bold italic';font-size:2rem ">Analyze horoscopes for a successful love marriage.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">💖</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Remove Relationship Barriers</h4>
                        <p style="color: white; font-family: 'math sans bold italic';font-size:2rem ">Resolve obstacles caused by family or societal pressure.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🔆</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Strengthen Love Bonds</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem ">Astrological guidance to deepen your love connection.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('testimonials.php'); ?>
    <?php include('locations.php'); ?>
    <?php include('footer.php'); ?>

</body>
</html>
