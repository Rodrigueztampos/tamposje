<?php
// Portfolio of Jesril Tampos
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jesril Tampos | Portfolio</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: #0f172a;
            color: white;
            overflow-x: hidden;
        }

        nav {
            width: 100%;
            background: #1e293b;
            padding: 15px 20px;
            display: flex;
            justify-content: center;
            gap: 40px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        nav a {
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #6366f1;
        }

        section {
            display: none;
            padding: 50px 20px;
            text-align: center;
            min-height: 80vh;
        }

        .active {
            display: block;
        }

        /* Avatar */
        .avatar {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 5px solid #6366f1;
            object-fit: cover;
            margin-bottom: 20px;
        }

        /* Typing text */
        .typing {
            font-size: 26px;
            font-weight: 600;
            color: #a5b4fc;
            height: 40px;
        }

        /* My Photos Grid */
        .photo-grid {
            max-width: 900px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .photo-grid img {
            width: 100%;
            height: auto; /* Fix: allow full image height */
            object-fit: contain; /* Show full image without cropping */
            border-radius: 12px;
            border: 3px solid #475569;
            background: #1e293b;
        }

        @media (max-width: 600px) {
            .typing {
                font-size: 20px;
            }
            .avatar {
                width: 140px;
                height: 140px;
            }
        }
    </style>
</head>
<body>

    <nav>
        <a href="#" onclick="showSection('home')">Home</a>
        <a href="#" onclick="showSection('about')">About</a>
        <a href="#" onclick="showSection('photos')">My Photos</a>
        <a href="#" onclick="showSection('contact')">Contact</a>
    </nav>

    <!-- HOME -->
    <section id="home" class="active">
        <img id="avatarImg" class="avatar" src="YOUR_AVATAR_URL_HERE">
        <div class="typing" id="typing"></div>
    </section>

    <!-- ABOUT -->
    <section id="about">
        <h1>About Me</h1>
        <p style="max-width:700px;margin:auto;margin-top:20px;line-height:1.7;font-size:18px;">
            I am <strong>Jesril Tampos</strong>, an aspiring <strong>IT Specialist</strong> with a strong focus on
            <strong>Computer Networking, System Troubleshooting, Hardware Setup, and Technical Support</strong>.
            Passionate about solving technical problems and improving system performance.
        </p>
    </section>

    <!-- MY PHOTOS -->
    <section id="photos">
        <h1>My Photos</h1>
        <p style="margin-bottom:20px;">All images display fully without cropping.</p>

        <div class="photo-grid">
            <img src="YOUR_PHOTO_LINK_1">
            <img src="YOUR_PHOTO_LINK_2">
            <img src="YOUR_PHOTO_LINK_3">
            <img src="YOUR_PHOTO_LINK_4">
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact">
        <h1>Contact Me</h1>
        <p>Email: jesriltampos@gmail.com</p>
        <p>Facebook: facebook.com/jesriltampos</p>
    </section>

    <!-- SCRIPT -->
    <script>
        function showSection(id) {
            document.querySelectorAll("section").forEach(sec => sec.classList.remove("active"));
            document.getElementById(id).classList.add("active");
        }

        // Typing animation
        const text = "Hi, I'm Jesril Tampos — IT Specialist & Networking";
        let i = 0;

        function type() {
            if (i < text.length) {
                document.getElementById("typing").innerHTML += text.charAt(i);
                i++;
                setTimeout(type, 100);
            }
        }
        type();
    </script>

</body>
</html>
