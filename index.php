<?php
include "../PERSONAL WEBSITE PORTOFOLIO/config.php";

if (isset($_POST['submit'])) {
    $username = $_POST['name'];
    $email = $_POST['email'];
    $send_message = $_POST['pesan'];

    $sql = "INSERT INTO contact (name, email, pesan) VALUES ('$username', '$email', '$send_message')";

    if ($conn->query($sql)) {
        echo "Berhasil";
    } else {
        echo "gagal";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Fabia Deshya Anandhya</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <nav id="desktop-nav">
        <div class="logo">.fabiyyee</div>
        <div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#educations">Educations & Skills</a></li>
                <li><a href="#portofolio">Portofolio</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>
    <section id="profile">
        <div class="section_pic-container">
            <img src="./asset/bia fp.jpg" alt="Fabia Deshya profile">
        </div>
        <div class="section_text">
            <p class="section_text_p1">Hello I'm</p>
            <h1 class="title">Fabia Deshya</h1>
            <p class="section_text_p2">I'm Student at SMK Telkom Purwokerto</p>
            <div class="socials-container">
                <a href="//linkedin.com/in/fabiad" target="_blank">
                <img src="./asset/linkedin-logo-24.png" alt="My linkedin Profile"
                class="icon">
                </a>
                <a href="//instagram.com/biaadshya" target="_blank">
                <img src="./asset/instagram-logo-24.png" alt="My instagram Profile"
                class="icon">
                </a>
                <a href="//x.com/abbeyyhathaway" target="_blank">
                <img src="./asset/twitter-logo-24.png" alt="My twitter Profile"
                class="icon">
                </a>
            </div>
        </div>
    </section>

    <section id="about">
        <h1 class="title1">About Me</h1>
        <div class="section-container">
            <div class="section_pic-container2">
                <img src="./asset/fabiaaa.jpg" alt="profile picture"
                class="about-pic">
            </div>
        <section class="about-text">
        <p>
            Perkenalkan nama saya Fabia Deshya Anandhya, atau biasa dipanggil Fabia, bia.
            Saya lahir pada tanggal 25 November 2008, di Banyumas, Jawa Tengah.
            Saya anak pertama kembar dari 3 bersaudara, yaitu kembaran cowo dan adik perempuan.
            Funfact tentang saya, saya suka bermain game online yaitu Free Fire hehe...
            selain itu saya suka bermain volly bersama teman rumah.
        </p>
        </div>
        </section>
    </section>

    <section class="education-skills">
        <div class="educations" id="educations">
            <h2 class="heading">Educations</h2>
            <div class="timeline-items">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <img src="./asset/min1bms.jpg" alt="Elementary School" class="school-image">
                        <div>
                            <h3>Elementary School</h3>
                            <p>MI Negeri 1 Banyumas<br>2015 - 2021</p>
                        </div>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <img src="./asset/andls.jpg" alt="Junior High School" class="school-image">
                        <div>
                            <h3>Junior High School</h3>
                            <p>MTs Andalusia Banjarnegara<br>2021 - 2024</p>
                        </div>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <img src="./asset/telkom.jpeg" alt="Senior High School" class="school-image">
                        <div>
                            <h3>Senior High School</h3>
                            <p>SMK Telkom Purwokerto<br>2024 - present</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <section class="skills" id="educations">
            <h2 class="heading">Skills</h2>
            <div class="skills-area">
                <div class="skill">
                    <div class="skill-title">HTML</div>
                    <div class="skill-bar">
                        <div class="skill-fill" style="width: 65%;" data-percent="65%"></div>
                    </div>
                </div>
                <div class="skill">
                    <div class="skill-title">CSS</div>
                    <div class="skill-bar">
                        <div class="skill-fill" style="width: 30%;" data-percent="30%"></div>
                    </div>
                </div>
                <div class="skill">
                    <div class="skill-title">JavaScript</div>
                    <div class="skill-bar">
                        <div class="skill-fill" style="width: 15%;" data-percent="15%"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="portofolio" id="portofolio">
            <h2 class="heading">Portfolio</h2>
            <div class="projects-grid">
                <div class="portfolio-card">
                    <img src="./asset/andls.jpg" alt="Project Image">
                    <h3>Projek PTS Ganjil</h3>
                    <p>Deskripsi singkat tentang proyek ini...</p>
                    <a href="#" class="btn">Open Figma</a>
                </div>
        
                <div class="portfolio-card">
                    <img src="./asset/andls.jpg" alt="Project Image">
                    <h3>Projek PTS Ganjil</h3>
                    <p>Deskripsi singkat tentang proyek ini...</p>
                    <a href="#" class="btn">Open Figma</a>
                </div>
        
                <div class="portfolio-card">
                    <img src="./asset/andls.jpg" alt="Project Image">
                    <h3>Projek PTS Ganjil</h3>
                    <p>Deskripsi singkat tentang proyek ini...</p>
                    <a href="#" class="btn">Open Figma</a>
                </div>
        
                <div class="portfolio-card">
                    <img src="./asset/andls.jpg" alt="Project Image">
                    <h3>Projek PTS Ganjil</h3>
                    <p>Deskripsi singkat tentang proyek ini...</p>
                    <a href="#" class="btn">Open Website</a>
                </div>
            </div>
        </section>
        
        <section class="contact" id="contact">
            <div class="container">
                <div class="contact-container">
                    <h2>Contact Me</h2>
                    <input type="text" id="subject" placeholder="Subject" required>
                    <textarea id="message" placeholder="Your Message" rows="4" required></textarea>
                    <button onclick="sendEmail()">Send</button>
                </div>
            </div>
        </section>

        <footer>
            <div class="footer-container">
                <p2>&copy; 2025 Fabia Deshya Anandhya. All Rights Reserved.</p2>
                <div class="footer-socials">
                    <a href="//instagram.com/biaadshya" class="social-icon"><img src="./asset/instagram-logo-24.png" alt="Instagram"></a>
                    <a href="//x.com/abbeyyhathaway" class="social-icon"><img src="./asset/twitter-logo-24.png" alt="Twitter"></a>
                    <a href="//linkedin.com/in/fabiad" class="social-icon"><img src="./asset/linkedin-logo-24.png" alt="LinkedIn"></a>
                </div>
            </div>
        </footer>

    <script src="script.js"></script>
</body>
</html>