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

    <!-- Negative Energy Removal Section -->
    <section class="animated-bg">
        <div class="container">
            <div class="row">
                 <!-- Left Column: Box Shape with Animation -->
                 <div class="col-md-8 col-sm-12">
                    <div class="left-box">
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:4.4rem">Negative Energy Removal Services</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2.2rem">
                            Struggling with negativity, stress, or emotional turmoil? <span class="highlighted-text">Pandit Babu Swamy Ji</span>, a renowned astrologer in Canada, specializes in removing negative energy to restore inner peace, balance, and positive energy in your life.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:3.4rem">Why Choose Our Negative Energy Removal Services?</h3>
                        <ul class="service-text" style="font-family: 'math sans bold italic' ; font-size:2rem">
                            <li>✔ Cleansing of negative energy and emotional blockages.</li>
                            <li>✔ Powerful mantras and meditation techniques.</li>
                            <li>✔ Energy balancing for mental and emotional well-being.</li>
                            <li>✔ Spiritual guidance for inner peace and harmony.</li>
                            <li>✔ Vedic rituals to promote positivity and success.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2rem">
                            Seeking negative energy removal? Let <span class="highlighted-text">Pandit Babu Swamy Ji</span> help you regain balance, positivity, and inner peace through divine guidance.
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
                    <!-- First Service Box: -->
                    <div class="right-box">
                        <div class="service-icon">🧘</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Energy Healing</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Restore balance and peace in life through energy healing.</p>
                    </div>
                    <!-- Second Service Box: -->
                    <div class="right-box">
                        <div class="service-icon">🌿</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Chakra Cleansing</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Clear blockages and cleanse your chakras to restore harmony.</p>
                    </div>
                    <!-- Third Service Box: -->
                    <div class="right-box">
                        <div class="service-icon">🔮</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Divine Protection</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Protect yourself from negative energies with divine rituals.</p>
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
