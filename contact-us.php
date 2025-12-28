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
            background: linear-gradient(270deg, #32583E, #32583E, #120136);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            padding: 80px 0;
            color: #fff;
        }

        /* Left Side Contact Form (Minimized) */
        .contact-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            text-align: left;
            width: 80%;
            margin: auto;
        }
        .contact-box input, .contact-box select, .contact-box textarea, .contact-box button {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: none;
            border-radius: 5px;
        }
        .contact-box button {
            background-color: gold;
            color: #120136;
            font-weight: bold;
            cursor: pointer;
        }

        /* Right Side Number Animation with Moving Boxes */
        @keyframes moveBoxes {
            0% { transform: translateX(-10px); }
            50% { transform: translateX(10px); }
            100% { transform: translateX(-10px); }
        }
        .progress-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            text-align: center;
            margin-bottom: 15px;
            position: relative;
            animation: moveBoxes 3s ease-in-out infinite;
        }
        .number {
            font-size: 24px;
            font-weight: bold;
            color: gold;
        }
        .progress-line {
            width: 100%;
            height: 5px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 5px;
            margin-top: 10px;
            overflow: hidden;
            position: relative;
        }
        .progress-fill {
            height: 100%;
            background: gold;
            width: 0;
            border-radius: 5px;
            transition: width 2s ease-in-out;
        }
    </style>
</head>
<body>
    <!-- Contact Form & Client Reviews Section -->
    <section class="animated-bg">
        <div class="container">
            <div class="row">
                <!-- Left Column: Minimized Contact Form -->
                <div class="col-md-6 col-sm-12">
                    <div class="contact-box">
                        <h3 style="color: gold; text-align: center; font-family: 'math sans bold italic'">Contact Us</h3>
                        <form>
                            <input type="text" name="name" placeholder="Name" required>
                            <input type="email" name="email" placeholder="Email" required>
                            <input type="tel" name="phone" placeholder="Phone Number" required>
                            <input type="date" name="date" required>
                            <input type="text" name="place" placeholder="Enter Your Place" required>
                            <textarea name="message" placeholder="Message" rows="3" required></textarea>
                            <button type="submit">Submit</button>
                        </form>
                    </div>
                </div>
<br>
                <!-- Right Column: Animated Numbers with Moving Boxes -->
                <div class="col-md-6 col-sm-12">
                    <div class="progress-box">
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Client Satisfaction</h4>
                        <span class="number" data-target="95">0</span>%
                        <div class="progress-line"><div class="progress-fill" data-target="95"></div></div>
                    </div>
                    <div class="progress-box">
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Success Rate</h4>
                        <span class="number" data-target="90">0</span>%
                        <div class="progress-line"><div class="progress-fill" data-target="90"></div></div>
                    </div>
                    <div class="progress-box">
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Returning Clients</h4>
                        <span class="number" data-target="85">0</span>%
                        <div class="progress-line"><div class="progress-fill" data-target="85"></div></div>
                    </div>
                    <div class="progress-box">
                        <h4 style="color: gold; font-family: 'math sans bold italic'">Successful Marriages</h4>
                        <span class="number" data-target="88">0</span>%
                        <div class="progress-line"><div class="progress-fill" data-target="88"></div></div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const counters = document.querySelectorAll(".number");
            const progressBars = document.querySelectorAll(".progress-fill");
            
            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute("data-target");
                    const count = +counter.innerText;
                    const increment = target / 100;
                    if (count < target) {
                        counter.innerText = Math.ceil(count + increment);
                        setTimeout(updateCount, 30);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
            });
            
            progressBars.forEach(bar => {
                const target = bar.getAttribute("data-target");
                setTimeout(() => {
                    bar.style.width = target + "%";
                }, 500);
            });
        });
    </script>

    <?php include('locations.php'); ?>
    <?php include('footer.php'); ?>
</body>
</html>
