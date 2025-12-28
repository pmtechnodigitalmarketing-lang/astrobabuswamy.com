
	<section class="faq-section">
    <div class="faq-container">
        <h2 class="faq-title" style="color: gold;">Frequently Asked Questions</h2>

        <div class="faq-list">
            <!-- First FAQ is open by default -->
            <div class="faq-item open">
                <input type="checkbox" id="faq1" checked>
                <label for="faq1" class="faq-question">
                    <span class="faq-icon">🔮</span> How do astrologers help?
                </label>
                <div class="faq-answer">
                    <p style=" font-family: 'math sans bold italic' ;">Astrologers analyze celestial movements to reveal insights about personality, relationships, and life decisions, guiding individuals toward clarity, success, and a deeper understanding of their destiny.</p>
                </div>
            </div>

            <div class="faq-item">
                <input type="checkbox" id="faq2">
                <label for="faq2" class="faq-question">
                    <span class="faq-icon">🌙</span> How does astrology impact human life?
                </label>
                <div class="faq-answer">
                    <p style=" font-family: 'math sans bold italic' ;">Astrology deciphers planetary alignments to reveal insights into emotions, decisions, and self-growth, helping individuals navigate life with clarity, confidence, and a deeper understanding of their true path.</p>
                </div>
            </div>

            <div class="faq-item">
                <input type="checkbox" id="faq3">
                <label for="faq3" class="faq-question">
                    <span class="faq-icon">💫</span> Can astrology predict marriage?
                </label>
                <div class="faq-answer">
                    <p style=" font-family: 'math sans bold italic' ;">Astrology examines planetary alignments to determine marriage timing, compatibility, and relationship dynamics, offering insights that guide individuals toward a harmonious and fulfilling marital life.</p>
                </div>
            </div>

            <div class="faq-item">
                <input type="checkbox" id="faq4">
                <label for="faq4" class="faq-question">
                    <span class="faq-icon">🔮</span> How accurate are Pandit Babu Swamy Ji’s readings?
                </label>
                <div class="faq-answer">
                    <p style=" font-family: 'math sans bold italic' ;">Pandit Babu Swamy Ji, with 25+ years of experience, provides deep insights and personalized astrology readings, helping individuals navigate love, career, relationships, and life challenges with accuracy and guidance.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Background with Floating Orbs */
.faq-section {
    padding: 80px 20px;
    background: linear-gradient(135deg, #2a2a40, #1b1b2b);
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
}

/* Floating Orbs Animation */
.faq-section::before, .faq-section::after {
    content: "";
    position: absolute;
    width: 150px;
    height: 150px;
    background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(0,0,0,0) 80%);
    border-radius: 50%;
    animation: floating 5s infinite alternate ease-in-out;
}

.faq-section::before {
    top: 10%;
    left: 20%;
}

.faq-section::after {
    bottom: 15%;
    right: 20%;
}

@keyframes floating {
    from { transform: translateY(-10px); }
    to { transform: translateY(10px); }
}

/* FAQ Title */
.faq-title {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 40px;
    text-transform: uppercase;
    animation: fadeIn 1s ease-in-out;
    font-family: 'math sans bold italic' ;
}

/* FAQ List */
.faq-list {
    max-width: 800px;
    margin: auto;
    text-align: left;
}

/* FAQ Item */
.faq-item {
    margin-bottom: 15px;
    border-radius: 10px;
    overflow: hidden;
}

/* FAQ Questions */
.faq-question {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    font-size: 2rem;
    font-weight: bold;
    background: linear-gradient(135deg, #ff9f9f, #ff6b6b);
    color: white;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 0 15px rgba(255, 99, 132, 0.5);
    position: relative;
    transform: scale(1);
    font-family: 'math sans bold italic' ;
}

.faq-question:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px rgba(255, 99, 132, 0.7);
}

/* Icon Bounce Animation */
.faq-icon {
    display: inline-block;
    font-size: 2.5rem;
    animation: bounce 1.5s infinite alternate ease-in-out;
}

@keyframes bounce {
    from { transform: translateY(0px); }
    to { transform: translateY(-5px); }
}

/* FAQ Answer */
.faq-answer {
    background: white;
    padding: 20px;
    font-size: 1.8rem;
    border-radius: 0 0 10px 10px;
    color: #ffbedb;
    display: none;
    animation: slideIn 0.5s ease-in-out;
    font-family: 'math sans bold italic' ;
}

/* First FAQ is open by default */
.faq-item input:checked + .faq-question {
    background: linear-gradient(135deg, #ff758c, #ff3c83);
}

.faq-item.open .faq-answer {
    display: block;
}

/* Checkbox Trick for Toggle */
.faq-item input {
    display: none;
}

.faq-item input:checked + .faq-question + .faq-answer {
    display: block;
}

/* Animation Keyframes */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>