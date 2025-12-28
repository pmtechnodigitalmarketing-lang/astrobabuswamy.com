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
            padding: 50px 0;
            color: #fff;
        }

        /* Left Side Floating Box Animation */
        @keyframes floatBox {
            0% { transform: translateY(0px); }
            50% { transform: translateY(10px); }
            100% { transform: translateY(0px); }
        }
        .left-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            animation: floatBox 3s ease-in-out infinite;
        }

        /* Right Side Image Animation */
        @keyframes fadeImages {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
        .image-container {
            position: relative;
            width: 100%;
            height: 300px; /* Adjust height as needed */
            margin-bottom: 15px;
        }
        .image-container img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 15px;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }
        .image-container img:nth-child(1) {
            animation: fadeImages 6s infinite;
        }
        .image-container img:nth-child(2) {
            animation: fadeImages 6s infinite 3s;
        }

        /* Right Side Contact Form Animation */
        @keyframes bounceForm {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .contact-form {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            animation: bounceForm 4s ease-in-out infinite;
            text-align: center;
        }
        .contact-form input,
        .contact-form textarea {
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 5px;
            border: none;
        }
        .contact-form button {
            background-color: gold;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <!-- Service Indicator Banner -->
   

    <!-- Astrology Service Section -->
    <section class="animated-bg">
        <div class="container">
            <div class="row">
                <!-- Left Column: Animated Box with Content -->
                <div class="col-md-8 col-sm-12">
                    <div class="left-box">
                        <h2 style="color: gold; font-family: 'math sans bold italic'; font-size:4rem">Best Indian Astrologer In Newfoundland and Labrador</h2>
                        <p style="color: white; font-family: 'math sans bold italic'; font-size:2.2rem">Pandit Babu Swamy Ji is a skilled astrologer in Newfoundland and Labrador, offering profound insights into life’s challenges through Horoscope Reading, Kundli Matching, Numerology, and Spiritual Healing. With deep expertise in Vedic astrology, he provides personalized solutions to love, career, health, and family concerns. His accurate predictions and effective remedies, including mantras and rituals, help remove obstacles and attract positivity, guiding individuals toward a peaceful and fulfilling life.</p>
                        
                        <h3 style="color: gold; font-family: 'math sans bold italic'; font-size:3.8rem">Pandit Babu Swamy Ji Indian Astrologer in Newfoundland and Labrador</h3>
                        <p style="color: white; font-size:2.2rem; font-family: 'math sans bold italic'">Pandit Babu Swamy Ji is a renowned astrologer in Newfoundland and Labrador, specializing in Vedic astrology, numerology, palmistry, and horoscope analysis. With years of experience and intuitive abilities, he has helped countless individuals overcome obstacles in their careers, relationships, finances, and personal lives, offering accurate predictions and effective remedies for a balanced and prosperous future.</p>
                    </div>
                </div>
<br>
                <!-- Right Column: Alternating Images + Animated Contact Form -->
                <div class="col-md-4 col-sm-12">
                    <!-- Image Slideshow -->
                    <div class="image-container">
                        <img src="./images/pbsl6.png" alt="Astrologer 1">
                        <img src="./images/pbsl6,6.jpg" alt="Astrologer 2">
                    </div>
                    
                    <!-- Contact Form -->
                    <div class="contact-form">
                        <h3 style="color: white; font-family: 'math sans bold italic'">Contact Us</h3>
                        <form>
                            <input type="text" name="name" placeholder="Your Name" required>
                            <input type="email" name="email" placeholder="Your Email" required>
                            <textarea name="message" placeholder="Your Message" rows="4" required></textarea>
                            <button type="submit">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('locations.php'); ?>
    <?php include('footer.php'); ?>

</body>
</html>
