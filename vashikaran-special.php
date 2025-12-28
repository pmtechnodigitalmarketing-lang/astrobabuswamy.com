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

    <!-- Vashikaran Specialist Section -->
    <section class="animated-bg">
        <div class="container">
            <div class="row">
                 <!-- Left Column: Box Shape with Animation -->
                 <div class="col-md-8 col-sm-12">
                    <div class="left-box">
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:4.4rem">Vashikaran Specialist Services</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2.2rem">
                            Seeking to attract love, influence someone's mind, or regain control in a relationship? <span class="highlighted-text">Pandit Babu Swamy Ji</span>, a renowned Vashikaran specialist in Canada, can help you achieve success and fulfillment through powerful Vashikaran rituals.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic' ; font-size:3.4rem">Why Choose Our Vashikaran Specialist Services?</h3>
                        <ul class="service-text" style="font-family: 'math sans bold italic' ; font-size:2rem">
                            <li>✔ Mastery in Vashikaran rituals for love and relationship success.</li>
                            <li>✔ Influence others' thoughts and decisions through spiritual techniques.</li>
                            <li>✔ Regain control in personal and professional matters.</li>
                            <li>✔ Solve problems related to marriage, business, and career.</li>
                            <li>✔ Provide remedies and solutions to attract positivity and success.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic' ; font-size:2rem">
                            Want to experience love, success, or influence someone's actions? Let <span class="highlighted-text">Pandit Babu Swamy Ji</span> guide you through the ancient Vashikaran techniques to manifest your desires.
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
                        <div class="service-icon">💖</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Love Vashikaran</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Attract love and improve relationships with powerful Vashikaran.</p>
                    </div>
                    <!-- Second Service Box: -->
                    <div class="right-box">
                        <div class="service-icon">💼</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Business Success</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Achieve prosperity and success in your business with spiritual guidance.</p>
                    </div>
                    <!-- Third Service Box: -->
                    <div class="right-box">
                        <div class="service-icon">🔑</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic' ">Control & Influence</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Gain control over difficult situations and influence decisions.</p>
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
