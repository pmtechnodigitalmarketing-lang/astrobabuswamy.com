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

    <!-- Astrology Service Section -->
    <section class="animated-bg">
        <div class="container">
            <div class="row">
                 <!-- Left Column: Box Shape with Animation -->
                 <div class="col-md-8 col-sm-12">
                    <div class="left-box">
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:4.4rem">Business Problem Solutions</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2.2rem">
                            Struggling with financial setbacks or business hurdles? <span class="highlighted-text">Pandit Babu Swamy Ji</span>, a renowned astrologer in Canada, offers powerful astrological solutions to overcome obstacles and achieve success in business ventures.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:3.4rem">Why Choose Our Business Astrology Services?</h3>
                        <ul class="service-text" style="font-family: 'math sans bold italic' ; font-size:2rem">
                            <li >✔ Astrological insights to boost financial growth.</li>
                            <li>✔ Remedies to remove negative energy affecting business.</li>
                            <li>✔ Guidance on investment decisions and partnerships.</li>
                            <li>✔ Solutions to attract prosperity and success.</li>
                            <li>✔ Business stability through Vedic astrology techniques.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2rem">
                            Facing challenges in your business? Seek guidance from <span class="highlighted-text">Pandit Babu Swamy Ji</span> for effective astrological solutions to unlock growth and success.
                        </p>
                    </div>

					<div style="text-align: center; margin-top: 20px;">
                      <a href="contact-us.php" class="appointment-btn" style="display: inline-block; background: gold; color: #120136; padding: 12px 20px; font-size: 18px; font-weight: bold; border-radius: 30px; text-decoration: none; transition: transform 0.3s ease, box-shadow 0.3s ease; font-family: 'math sans bold italic' ">
                       Book Your Appointment
                      </a>
                 </div>
                </div>

                <!-- Right Column: Animated Service Boxes -->
                <div class="col-md-4 col-sm-12">
                    <div class="right-box">
                        <div class="service-icon">💰</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Financial Growth</h4>
                        <p style="color: white; font-family: 'math sans bold italic';font-size:2rem ">Unlock prosperity through astrology.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">📈</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Business Success</h4>
                        <p style="color: white; font-family: 'math sans bold italic';font-size:2rem  ">Achieve stability and expansion.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🔮</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Investment Guidance</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem  ">Make wise financial choices.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
	include('testimonials.php');
	?>

    <?php include('locations.php'); ?>
    <?php include('footer.php'); ?>

</body>
</html>
