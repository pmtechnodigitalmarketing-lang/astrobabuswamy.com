<section class="about-astrology" style="padding: 80px 0; background: linear-gradient(135deg, #32583E, #32583E); color: #fff;">
    <div class="container">
        <div class="row">
            <!-- Left Column: Expanded Astrology Information -->
            <div class="col-md-6 col-sm-12">
                <div class="astrology-content" style="padding: 30px;">
                    <h2 style="font-size: 38px; font-weight: bold; margin-bottom: 20px; animation: fadeIn 1.5s ease-in-out; color:gold; font-family: 'math sans bold italic' ;">
                       Discover the Hidden Power of Astrology
                    </h2>
                    <p style="font-size: 20px; line-height: 1.8; animation: slideInLeft 1.5s ease-in-out; color:white; font-family: 'math sans bold italic' ;">
                        Astrology is a profound science that reveals the influence of celestial bodies on life. Pandit Babu Swamy Ji provides deep insights into personality, relationships, and destiny, helping you align with cosmic energies for success, harmony, and personal growth.
                    </p>
                    <p style="font-size: 20px; line-height: 1.8; animation: slideInLeft 1.8s ease-in-out; color:white; font-family: 'math sans bold italic' ;">
                        Pandit Babu Swamy Ji explains that each person is born under a distinct celestial alignment, influencing their strengths, challenges, and life path. The movement of planets continuously impacts love, career, health, and spiritual growth.
                    </p>
                    <p style="font-size: 20px; line-height: 1.8; animation: slideInLeft 2s ease-in-out; color:white; font-family: 'math sans bold italic' ;">
                        <strong>Pandit Babu Swamy Ji</strong> is a renowned astrologer, specializing in horoscope analysis, palmistry, Vedic astrology, and spiritual healing. His expert guidance helps you overcome life’s challenges, unlock your true potential, and achieve peace, happiness, and success.
                    </p>

                    <!-- Book Your Appointment Button -->
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="contact-us.php" class="appointment-btn" style="display: inline-block; background: gold; color: #0f0c29; padding: 12px 20px; font-size: 18px; font-weight: bold; border-radius: 30px; text-decoration: none; transition: transform 0.3s ease, box-shadow 0.3s ease; font-family: 'math sans bold italic' ;">
                            Book Your Appointment
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column: Zodiac Signs with Animated Icons -->
            <div class="col-md-6 col-sm-12">
                <div class="zodiac-container" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
                    <!-- Zodiac Sign 1: Aries -->
                    <div class="zodiac-card">
                        <div class="zodiac-icon">&#9800;</div>
                        <p style="color: gold; font-family: 'math sans bold italic' ;">Aries</p>
                    </div>

                    <!-- Zodiac Sign 2: Leo -->
                    <div class="zodiac-card">
                        <div class="zodiac-icon">&#9804;</div>
                        <p style="color: gold; font-family: 'math sans bold italic' ;">Leo</p>
                    </div>

                    <!-- Zodiac Sign 3: Sagittarius -->
                    <div class="zodiac-card">
                        <div class="zodiac-icon">&#9808;</div>
                        <p style="color: gold; font-family: 'math sans bold italic' ;">Sagittarius</p>
                    </div>
                </div>

                <!-- Animated Contact Form Below Zodiac Signs -->
                <div class="contact-form" id="contact-form">
                    <h3 style="color: gold; font-family: 'math sans bold italic' ;">Book a Consultation</h3>
                    <form>
                        <input type="text" placeholder="Your Name" required>
                        <input type="email" placeholder="Your Email" required>
                        <textarea placeholder="Your Message" required></textarea>
                        <button type="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CSS for Animations and Zodiac Icons -->
<style>
    .zodiac-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .zodiac-card {
        width: 150px;
        height: 150px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border-radius: 10px;
        font-size: 18px;
        text-align: center;
        padding: 15px;
        transition: transform 0.3s ease-in-out;
    }

    .zodiac-card:hover {
        transform: scale(1.1);
    }

    .zodiac-icon {
        font-size: 50px;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    .contact-form {
        background: rgba(255, 255, 255, 0.1);
        padding: 20px;
        margin-top: 30px;
        border-radius: 10px;
        text-align: center;
        animation: fadeInUp 1.5s ease-in-out;
        width: 80%;
        max-width: 440px;
        margin-left: auto;
        margin-right: auto;
    }

    .contact-form input, .contact-form textarea {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: none;
        border-radius: 5px;
    }

    .contact-form button {
        background: #ff6b6b;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        width: 100%;
    }

    .contact-form button:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(50px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .appointment-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(255, 215, 0, 0.5);
    }

    @media (max-width: 768px) {
        .contact-form {
            width: 100%;
            max-width: none;
        }

        .appointment-btn {
            display: block;
            width: 80%;
            margin: 20px auto;
            text-align: center;
        }
    }
</style>
