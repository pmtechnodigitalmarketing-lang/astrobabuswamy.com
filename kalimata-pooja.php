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
                        <h2 class="service-title" style="color: gold; font-family: 'math sans bold italic'; font-size:4.5rem">Kalimata Pooja - Seek Divine Protection and Strength</h2>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic';font-size:2.2rem">
                            Kalimata Pooja is a sacred ritual performed to invoke the divine blessings of Goddess Kali. Conducted by Pandit Babu Swamy Ji, this pooja helps in removing negative energies, overcoming obstacles, and bringing inner strength, prosperity, and protection from evil forces.
                        </p>
                        <h3 class="service-title" style="color: gold; font-family: 'math sans bold italic';font-size:3.2rem">Benefits of Kalimata Pooja:</h3>
                        <ul class="service-text  " style="font-size:2.2rem; font-family: 'math sans bold italic'">
                            <li>✔ Eliminates negative energies and evil influences.</li>
                            <li>✔ Grants strength, courage, and determination in life.</li>
                            <li>✔ Brings prosperity and removes financial hardships.</li>
                            <li>✔ Helps in spiritual growth and attaining inner peace.</li>
                            <li>✔ Offers divine protection from enemies and harmful forces.</li>
                        </ul>
                        <p class="service-text" style="color: white; font-family: 'math sans bold italic'; font-size:2.2rem">
                            Experience the divine power of Goddess Kali through this sacred pooja. Pandit Babu Swamy Ji ensures that every ritual is performed with devotion, guiding you towards a life filled with strength and positivity.
                        </p>
                    </div>
                </div>

                <!-- Right Column: Animated Service Boxes -->
                <div class="col-md-4 col-sm-12">
                    <div class="right-box">
                        <div class="service-icon">🔮</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Astrology Consultation</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Get guidance for your life's journey.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🪔</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Lakshmi Pooja</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Invite wealth and prosperity into your life.</p>
                    </div>
                    <div class="right-box">
                        <div class="service-icon">🕉️</div>
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Shani Pooja</h4>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2rem">Reduce the malefic effects of Shani (Saturn).</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('locations.php'); ?>
    <?php include('footer.php'); ?>

</body>
</html>