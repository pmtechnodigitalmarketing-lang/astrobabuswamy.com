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
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:4.4rem">Health Problem Solutions</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2.2rem">
                            Struggling with persistent health issues? <span class="highlighted-text">Pandit Babu Swamy Ji</span>, a renowned astrologer in Canada, offers powerful astrological remedies to overcome health challenges and restore well-being.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:3.4rem">Why Choose Our Health Astrology Services?</h3>
                        <ul class="service-text" style="font-family: 'math sans bold italic' ; font-size:2rem">
                            <li >✔ Astrological solutions for chronic illnesses.</li>
                            <li>✔ Remedies to remove negative energy affecting health.</li>
                            <li>✔ Guidance on spiritual healing and wellness.</li>
                            <li>✔ Powerful mantras for mental peace and vitality.</li>
                            <li>✔ Health stability through Vedic astrology techniques.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2rem">
                            Facing health challenges? Seek guidance from <span class="highlighted-text">Pandit Babu Swamy Ji</span> for effective astrological solutions to restore energy and well-being.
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
                        <div class="service-icon">🩺</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Healing Energy</h4>
                        <p style="color: white; font-family: 'math sans bold italic';font-size:2rem ">Restore balance and vitality.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🧘</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Spiritual Wellness</h4>
                        <p style="color: white; font-family: 'math sans bold italic';font-size:2rem  ">Find inner peace and healing.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🌿</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Holistic Remedies</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem  ">Natural solutions for better health.</p>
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
