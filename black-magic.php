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
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic'; font-size:4.4rem">Black Magic Removal</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic'; font-size:2.2rem">
                            Feeling cursed or facing unexplained hardships? <span class="highlighted-text">Pandit Babu Swamy Ji</span>, a renowned astrologer in Canada, specializes in removing black magic, evil spirits, and negative energies to restore peace and positivity in your life.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic'; font-size:3.4rem">Why Choose Our Black Magic Removal Services?</h3>
                        <ul class="service-text" style="font-family: 'math sans bold italic'; font-size:2rem">
                            <li>✔ Powerful remedies to break black magic spells.</li>
                            <li>✔ Protection against evil eye and negative energies.</li>
                            <li>✔ Spiritual healing for mental and physical well-being.</li>
                            <li>✔ Rituals to cleanse your aura and surroundings.</li>
                            <li>✔ Expert guidance to shield against future attacks.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic'; font-size:2rem">
                            If you or your loved ones are affected by black magic, seek the powerful remedies of <span class="highlighted-text">Pandit Babu Swamy Ji</span> to remove negativity and restore happiness in your life.
                        </p>
                    </div>

                    <div style="text-align: center; margin-top: 20px;">
                      <a href="contact-us.php" class="appointment-btn" style="display: inline-block; background: gold; color: #120136; padding: 12px 20px; font-size: 18px; font-weight: bold; border-radius: 30px; text-decoration: none; transition: transform 0.3s ease, box-shadow 0.3s ease; font-family: 'math sans bold italic'">
                       Book Your Appointment
                      </a>
                 </div>
                </div>

                <!-- Right Column: Animated Service Boxes -->
                <div class="col-md-4 col-sm-12">
                    <div class="right-box">
                        <div class="service-icon">🔮</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Evil Eye Protection</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Shield yourself from harmful energies.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🔥</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Negative Energy Removal</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Cleanse your aura for peace.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🕉️</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Spiritual Healing</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Restore balance and harmony.</p>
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
