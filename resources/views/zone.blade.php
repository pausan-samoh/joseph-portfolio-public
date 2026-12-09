<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Select Zone - Joseph King of Dreams</title>
  <style>
        /* --- GLOBAL RESET --- */
    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
      font-family: system-ui, sans-serif;

      background-color: #181818;

      color: #fff;
      overflow: hidden;
      perspective: 1000px; /* เพิ่มมิติ */
    }

    /* --- [NEW] PARTICLES (ละอองแสงแห่งความฝัน) --- */
    #particles {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        z-index: -1; /* ให้อยู่หลังสุด */
        pointer-events: none;
        overflow: hidden;
    }

    .particle {
        position: absolute;
        bottom: -10px;
        background: radial-gradient(circle, #ffd700, transparent);
        border-radius: 50%;
        opacity: 0;
        animation: floatUp linear infinite;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
    }

    /* --- PRELOADER --- */
    .preloader {
      position: fixed;
      top: 0; left: 0; width: 100%; height: 100%;
      background: #1a0505;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      transition: opacity 0.8s ease;
    }

    .loader-text {
      font-size: 24px;
      color: #d4af37;
      letter-spacing: 2px;
      margin-top: 20px;
      animation: pulse 1.5s infinite;
      text-transform: uppercase;
    }

    /* --- MAIN CONTAINER (SVG WRAPPER) --- */
    svg {
      width: 95%;
      max-width: 1200px;
      height: 65vh;
      margin: auto;
      display: block;
      /* Glassmorphism ที่สวยขึ้น */
      background: rgba(30, 10, 10, 0.3);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6); /* เงาลึกขึ้น */
      border: 1px solid rgba(212, 175, 55, 0.2);
      border-radius: 20px;
      overflow: hidden;
    }

    /* --- TITLE --- */
    .title-container {
      margin: 10px 0;
      text-align: center;
      position: relative;
      z-index: 10;
    }

    .title {
      font-size: 3rem;
      background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin: 0;
      text-transform: uppercase;
      letter-spacing: 2px;
      text-shadow: 0 10px 20px rgba(0,0,0,0.5);
    }

    .sub-title {
      color: #cbbaba;
      font-size: 1.2rem;
      font-weight: 300;
      text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }

    /* --- ZOOM VIEWPORT --- */
    #viewport {
      transition: transform 1s cubic-bezier(0.25, 1, 0.5, 1);
      transform-origin: center center;
    }

    /* --- MAP ELEMENTS --- */
    .zone_not_available {
      fill: rgba(255, 255, 255, 0.05);
      stroke: #553333;
      stroke-width: 1;
      pointer-events: none;
    }

    .zone_available {
      fill: rgba(212, 175, 55, 0.15);
      stroke: #d4af37;
      stroke-width: 2;
      cursor: pointer;
      transition: all 0.4s ease;
      filter: drop-shadow(0 0 5px rgba(212, 175, 55, 0.2));
    }

    .zone_available:hover {
      fill: rgba(212, 175, 55, 0.4);
      stroke: #fff;
      stroke-width: 3;
      filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.6));
      transform: scale(1.01);
      transform-origin: center;
    }

    .stadium {
      fill: #150505; /* พื้นเวทีเข้มขึ้นเพื่อให้ตัดกับแสง */
      stroke: #d4af37;
      stroke-width: 4;
      filter: drop-shadow(0 0 10px rgba(0,0,0,0.5));
    }

    .stage-text {
      fill: #d4af37;
      font-size: 24px;
      font-weight: bold;
      text-anchor: middle;
      opacity: 0.6;
      letter-spacing: 2px;
    }

    /* --- SEATS --- */
    .seats {
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.4s ease 0.3s;
    }

    .show-seats {
      opacity: 1;
      pointer-events: auto;
    }

    /* Standard Seat */
    .seat-standard polygon {
      fill: #553333;
      stroke: #694747;
      stroke-width: 1;
      transition: all 0.3s;
    }
    .seat-standard:hover polygon {
      fill: #f63b3b;
      stroke: #fff;
      filter: drop-shadow(0 0 8px #f63b3b);
    }
    .seat-standard text {
      fill: #cbd5e1;
      font-weight: 300;
      pointer-events: none;
    }

    /* VIP Seat */
    .seat-vip polygon {
      fill: #5c4002;
      stroke: #d4af37;
      stroke-width: 1.5;
      transition: all 0.3s;
    }
    .seat-vip:hover polygon {
      fill: #ffd700;
      stroke: #fff;
      filter: drop-shadow(0 0 10px #ffd700);
    }
    .seat-vip text {
      fill: #fff;
      font-weight: bold;
      pointer-events: none;
    }

    .seat-vip:hover text, .seat-standard:hover text {
        fill: #000;
    }

    /* --- BACK BUTTON --- */
    button#backBtn {
      position: fixed;
      bottom: 40px;
      left: 50%;
      transform: translateX(-50%) translateY(100px);
      padding: 12px 35px;
      font-size: 1.2rem;
      cursor: pointer;
      color: #d4af37;
      background: rgba(30, 10, 10, 0.9);
      border: 2px solid #d4af37;
      border-radius: 50px;
      opacity: 0;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: system-ui, sans-serif;
      z-index: 100;
    }

    button#backBtn.visible {
      transform: translateX(-50%) translateY(0);
      opacity: 1;
    }

    button#backBtn:hover {
      background: #d4af37;
      color: #000;
      box-shadow: 0 0 30px rgba(212, 175, 55, 0.8);
    }

    /* --- ANIMATIONS --- */
    @keyframes pulse {
      0% { opacity: 0.5; }
      50% { opacity: 1; }
      100% { opacity: 0.5; }
    }

    /* [NEW] Animation สำหรับละอองแสง */
    @keyframes floatUp {
        0% {
            transform: translateY(0) scale(0.5);
            opacity: 0;
        }
        20% {
            opacity: 0.8;
        }
        100% {
            transform: translateY(-100vh) scale(1.2);
            opacity: 0;
        }
    }

    @media (max-width: 768px) {
        .title { font-size: 2rem; }
        svg { height: 50vh; }
    }
  </style>
</head>

<body>

  <div id="particles"></div>

  <div class="preloader">
    <div class="loader-text">LOADING MAP...</div>
  </div>

  <div class="title-container">
    <h2 id="title" class="title">SELECT ZONE</h2>
    <div class="sub-title">Choose a zone to explore sample seats</div>
  </div>

  <svg viewBox="0 0 1200 600" id="svgRoot"> <g id="viewport">

      <polygon class="stadium" id="stadium"
        points="80,510 1120,510 1120,600 80,600" />
       <text x="600" y="565" class="stage-text">STAGE</text>

      <polygon class="zone_not_available" id="zoneA" points="200,80 300,80 300,220 80,220" />
      <polygon class="zone_not_available" id="zoneB" points="350,80 850,80 700,220 500,220" />
      <polygon class="zone_not_available" id="zoneC" points="900,80 1000,80 1120,220 900,220" />
      <polygon class="zone_not_available" id="zoneD" points="80,365 100,270 300,270 300,470 100,470" />
      <polygon class="zone_not_available" id="zoneG" points="900,270 1100,270 1120,375 1100,470 900,470" />

      <g id="zoneGroupE">
          <polygon class="zone_available" id="zoneE" points="350,270 575,270 575,470 400,470" />
          <text x="460" y="380" fill="#d4af37" font-size="40" font-weight="bold" opacity="0.3" pointer-events="none">E</text>
      </g>

      <g id="zoneGroupF">
          <polygon class="zone_available" id="zoneF" points="625,270 850,270 800,470 625,470" />
          <text x="710" y="380" fill="#d4af37" font-size="40" font-weight="bold" opacity="0.3" pointer-events="none">F</text>
      </g>

      <g class="seats" id="seatsE">
        <a href="{{ route('seat.standard1') }}" class="seat-standard">
          <polygon points="365,280 565,280 565,360 385,360" />
          <text x="475" y="325" font-size="16" text-anchor="middle">Standard Zone</text>
        </a>
        <a href="{{ route('seat.vip1') }}" class="seat-vip">
          <polygon points="387,370 565,370 565,460 410,460" />
          <text x="482" y="420" font-size="16" text-anchor="middle">VIP Zone</text>
        </a>
      </g>

      <g class="seats" id="seatsF">
        <a href="{{ route('seat.standard2') }}" class="seat-standard">
          <polygon points="635,280 835,280 815,360 635,360" />
          <text x="727" y="325" font-size="16" text-anchor="middle">Standard Zone</text>
        </a>
        <a href="{{ route('seat.vip2') }}" class="seat-vip">
          <polygon points="635,370 812,370 790,460 635,460" />
          <text x="715" y="420" font-size="16" text-anchor="middle">VIP Zone</text>
        </a>
      </g>

    </g>
  </svg>

  <button id="backBtn">
      <span>❮</span> Back to Map
  </button>

  <script>
    const viewport = document.getElementById('viewport');
    const title = document.getElementById('title');
    const subTitle = document.querySelector('.sub-title');
    const backBtn = document.getElementById('backBtn');
    const svgRoot = document.getElementById('svgRoot');

    /* ---------- [NEW] สร้างละอองแสง (Particles) ---------- */
    function createParticles() {
        const container = document.getElementById('particles');
        const particleCount = 20; // จำนวนละอองแสง

        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');

            // สุ่มตำแหน่งและขนาด
            const size = Math.random() * 5 + 2; // ขนาด 2-7px
            const posX = Math.random() * 100; // 0-100% width
            const delay = Math.random() * 5;  // delay 0-5s
            const duration = Math.random() * 10 + 10; // ลอยนาน 10-20s

            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            particle.style.left = `${posX}%`;
            particle.style.animationDelay = `${delay}s`;
            particle.style.animationDuration = `${duration}s`;

            container.appendChild(particle);
        }
    }

    // เรียกใช้ฟังก์ชันสร้าง Particle
    createParticles();

    /* ---------- Preloader ---------- */
    window.addEventListener('load', () => {
      const preloader = document.querySelector('.preloader');
      preloader.style.opacity = '0';
      setTimeout(() => {
        preloader.style.display = 'none';
      }, 500);
    });

    /* ---------- Zoom Logic ---------- */
    const zoomConfig = {
      zoneE: { x: 70, y: 170, scale: 3.0, seats: 'seatsE' },
      zoneF: { x: 320, y: 170, scale: 3.0, seats: 'seatsF' },
    };

    function calculateTransform(targetX, targetY, scale) {
        const centerX = 600;
        const centerY = 300;
        const tx = centerX - (targetX * scale);
        const ty = centerY - (targetY * scale);
        return `translate(${tx}px, ${ty}px) scale(${scale})`;
    }

    ['zoneE', 'zoneF'].forEach(id => {
      const element = document.getElementById(id);
      element.addEventListener('click', () => {
        const config = zoomConfig[id];

        // Zoom in
        viewport.style.transform = calculateTransform(config.x, config.y, config.scale);

        // Hide other zones
        document.querySelectorAll('.zone_available, .zone_not_available').forEach(el => {
            if(el.id !== id) el.style.opacity = '0.1';
        });

        // Show Seats
        document.querySelectorAll('.seats').forEach(s => s.classList.remove('show-seats'));
        setTimeout(() => {
          document.getElementById(config.seats).classList.add('show-seats');
        }, 600);

        // Update UI
        title.innerText = 'SELECT SEAT';
        subTitle.innerText = 'Choose your preferred seat type';
        backBtn.classList.add('visible');

        // Darken Background
        svgRoot.style.backgroundColor = 'rgba(20, 5, 5, 0.4)';
        svgRoot.style.transition = 'background-color 1s ease';
      });
    });

    /* ---------- Back Logic ---------- */
    backBtn.onclick = () => {
      viewport.style.transform = 'translate(0,0) scale(1)';
      document.querySelectorAll('.seats').forEach(s => s.classList.remove('show-seats'));
      document.querySelectorAll('.zone_available, .zone_not_available').forEach(el => {
          el.style.opacity = '1';
      });

      title.innerText = 'SELECT ZONE';
      subTitle.innerText = 'Choose a zone to explore sample seats';
      backBtn.classList.remove('visible');
      svgRoot.style.backgroundColor = 'rgba(30, 10, 10, 0.3)';
    };

  </script>

</body>
</html>