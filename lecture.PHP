<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>KGASC - AI & Technology Guest Lecture</title>
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
    />
    <style>
      :root {
        --primary-color: #003366;
        --secondary-color: #e74c3c;
        --tech-blue: #00a8ff;
        --tech-purple: #9c88ff;
      }

      body {
        background-color: #f8f9fa;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      }

      .lecture-header {
        background: linear-gradient(135deg, var(--primary-color), #0066cc);
        color: white;
        padding: 60px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
      }

      .lecture-header h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
      }

      .lecture-header p {
        font-size: 1.2rem;
        max-width: 800px;
        margin: 0 auto;
      }

      .tech-particles {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 0;
      }

      .particle {
        position: absolute;
        background-color: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        animation: float 15s infinite linear;
      }

      @keyframes float {
        0% {
          transform: translateY(0) rotate(0deg);
          opacity: 1;
        }
        100% {
          transform: translateY(-1000px) rotate(720deg);
          opacity: 0;
        }
      }

      .main-image-container {
        position: relative;
        margin: 50px auto;
        max-width: 900px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        border: 10px solid white;
      }

      .main-image {
        width: 100%;
        display: block;
        transition: transform 0.5s;
      }

      .touch-screen {
        position: absolute;
        width: 35%;
        height: 50%;
        background-color: rgba(0, 168, 255, 0.7);
        border-radius: 20px;
        top: 30%;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        font-weight: bold;
        text-align: center;
        padding: 20px;
        opacity: 0;
        transition: opacity 0.5s;
        border: 3px solid white;
        box-shadow: 0 0 20px rgba(0, 168, 255, 0.7);
      }

      .main-image-container:hover .touch-screen {
        opacity: 1;
      }

      .main-image-container:hover .main-image {
        transform: scale(1.03);
      }

      .touch-screen i {
        font-size: 2.5rem;
        margin-bottom: 15px;
        animation: pulse 2s infinite;
      }

      @keyframes pulse {
        0% {
          transform: scale(1);
        }
        50% {
          transform: scale(1.2);
        }
        100% {
          transform: scale(1);
        }
      }

      .lecture-content {
        max-width: 900px;
        margin: 0 auto;
        padding: 40px 20px;
      }

      .tech-card {
        background-color: white;
        border-radius: 10px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        border-left: 5px solid var(--tech-blue);
        transition: transform 0.3s;
      }

      .tech-card:hover {
        transform: translateY(-5px);
      }

      .tech-card h3 {
        color: var(--primary-color);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
      }

      .tech-card h3 i {
        margin-right: 15px;
        color: var(--tech-blue);
      }

      .speaker-profile {
        display: flex;
        align-items: center;
        background-color: white;
        border-radius: 10px;
        padding: 30px;
        margin: 50px 0;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      }

      .speaker-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid var(--tech-purple);
        margin-right: 30px;
      }

      .speaker-info h2 {
        color: var(--primary-color);
        margin-bottom: 10px;
      }

      .speaker-title {
        color: var(--tech-blue);
        font-weight: bold;
        margin-bottom: 15px;
      }

      .register-btn {
        background: linear-gradient(
          135deg,
          var(--tech-blue),
          var(--tech-purple)
        );
        border: none;
        padding: 15px 40px;
        font-size: 1.1rem;
        font-weight: bold;
        color: white;
        border-radius: 50px;
        margin: 30px auto;
        display: block;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0, 168, 255, 0.4);
      }

      .register-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 168, 255, 0.6);
        color: white;
      }

      .tech-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin: 40px 0;
      }

      .tech-item {
        background-color: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
      }

      .tech-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      }

      .tech-item i {
        font-size: 2.5rem;
        color: var(--tech-blue);
        margin-bottom: 15px;
      }

      @media (max-width: 768px) {
        .lecture-header h1 {
          font-size: 2.5rem;
        }

        .speaker-profile {
          flex-direction: column;
          text-align: center;
        }

        .speaker-image {
          margin-right: 0;
          margin-bottom: 20px;
        }

        .touch-screen {
          width: 60%;
          height: 40%;
        }
      }
    </style>
  </head>

  <body>
    <!-- Header Section -->
    <header class="lecture-header">
      <div class="tech-particles" id="particles"></div>
      <div class="container" style="position: relative; z-index: 1">
        <h1>AI & TECHNOLOGY GUEST LECTURE</h1>
        <p>
          Exploring the Future of Human-Robot Interaction and Visual Touch
          Interfaces
        </p>
      </div>
    </header>

    <!-- Main Image with Touch Screen Effect -->
    <div class="container">
      <div class="main-image-container">
        <img
          src="https://img.freepik.com/free-photo/robot-human-handshaking_53876-94868.jpg"
          alt="Human and Robot Interaction"
          class="main-image"
        />
        <div class="touch-screen">
          <i class="fas fa-hand-pointer"></i>
          <h4>INTERACTIVE TOUCH INTERFACE</h4>
          <p>Experience next-gen visual touch technology</p>
        </div>
      </div>
    </div>

    <!-- Lecture Content -->
    <div class="lecture-content">
      <div class="tech-card">
        <h3><i class="fas fa-robot"></i> ABOUT THE LECTURE</h3>
        <p>
          Join us for an enlightening guest lecture on the cutting-edge
          developments in artificial intelligence and human-robot interaction
          technologies. This session will showcase revolutionary visual touch
          screen interfaces that are transforming how humans communicate with
          machines.
        </p>
        <p>
          Discover how these technologies are being applied in education,
          healthcare, and industry, and what the future holds for human-machine
          collaboration.
        </p>
      </div>

      <!-- Speaker Profile -->
      <div class="speaker-profile">
        <img
          src="https://img.freepik.com/free-photo/portrait-smart-young-scientist_23-2148988543.jpg"
          alt="Guest Speaker"
          class="speaker-image"
        />
        <div class="speaker-info">
          <h2>Dr. Sarah Chen</h2>
          <div class="speaker-title">Lead AI Researcher | MIT Robotics Lab</div>
          <p>
            Dr. Chen is a pioneer in human-robot interaction technologies with
            over 15 years of experience developing innovative touch interfaces.
            Her work has been featured in Nature Robotics and IEEE Transactions
            on Human-Machine Systems.
          </p>
        </div>
      </div>

      <!-- Technology Highlights -->
      <h3
        style="
          text-align: center;
          color: var(--primary-color);
          margin: 50px 0 30px;
        "
      >
        KEY TECHNOLOGY TOPICS
      </h3>
      <div class="tech-grid">
        <div class="tech-item">
          <i class="fas fa-brain"></i>
          <h4>Neural Interfaces</h4>
          <p>Direct brain-computer communication systems</p>
        </div>
        <div class="tech-item">
          <i class="fas fa-hand-paper"></i>
          <h4>Haptic Feedback</h4>
          <p>Advanced tactile response technology</p>
        </div>
        <div class="tech-item">
          <i class="fas fa-eye"></i>
          <h4>Computer Vision</h4>
          <p>AI-powered visual recognition systems</p>
        </div>
        <div class="tech-item">
          <i class="fas fa-project-diagram"></i>
          <h4>AI Integration</h4>
          <p>Machine learning in human-robot interaction</p>
        </div>
      </div>

      <!-- Lecture Details -->
      <div class="tech-card">
        <h3><i class="far fa-calendar-alt"></i> EVENT DETAILS</h3>
        <div class="row">
          <div class="col-md-6">
            <p>
              <strong><i class="far fa-clock"></i> Date & Time:</strong><br />
              March 15, 2024 | 2:00 PM - 4:30 PM
            </p>
          </div>
          <div class="col-md-6">
            <p>
              <strong><i class="fas fa-map-marker-alt"></i> Location:</strong
              ><br />
              KGASC Main Auditorium, Karambakkudi
            </p>
          </div>
        </div>
        <p>
          <strong><i class="fas fa-users"></i> Who Should Attend:</strong><br />
          Computer Science, Physics, and Engineering students, faculty members,
          and technology enthusiasts
        </p>
      </div>

      <button class="register-btn">REGISTER FOR THE LECTURE</button>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
      // Create tech particles
      function createParticles() {
        const container = document.getElementById("particles");
        const particleCount = 30;

        for (let i = 0; i < particleCount; i++) {
          const particle = document.createElement("div");
          particle.classList.add("particle");

          // Random properties
          const size = Math.random() * 10 + 5;
          const posX = Math.random() * 100;
          const delay = Math.random() * 15;
          const duration = Math.random() * 10 + 10;

          particle.style.width = `${size}px`;
          particle.style.height = `${size}px`;
          particle.style.left = `${posX}%`;
          particle.style.bottom = `-${size}px`;
          particle.style.animationDelay = `${delay}s`;
          particle.style.animationDuration = `${duration}s`;

          container.appendChild(particle);
        }
      }

      // Initialize on load
      window.onload = function () {
        createParticles();

        // Touch screen interaction
        const touchScreen = document.querySelector(".touch-screen");
        const mainImage = document.querySelector(".main-image-container");

        mainImage.addEventListener("click", function () {
          touchScreen.style.opacity = "1";
          setTimeout(() => {
            touchScreen.style.opacity = "0";
          }, 2000);
        });
      };
    </script>
  </body>
</html>
