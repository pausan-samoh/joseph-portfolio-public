<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Joseph King of Dreams</title>

    <style>
                /* --- Global Reset --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, sans-serif;

            background-color: #181818;
            background-size: cover;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* --- Intro Overlay (Scene Opener) --- */
        .intro-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #2a0f0fde; /* สีพื้นหลังตอนโหลด */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 1.2s ease-in-out, visibility 1.2s;
        }

        .intro-title {
            font-size: clamp(2rem, 7vw, 3.75rem);
            font-weight: 600;
            text-align: center;
            filter: drop-shadow(0 0 20px rgba(212, 175, 55, 0.6)); /* เรืองแสงสีทอง */
            margin-bottom: 20px;
            animation: pulse 3s infinite ease-in-out;
        }

        .subtitle {
            font-size: 2.5rem;
            color: #d4af37; /* สีทอง */
            margin-bottom: 10px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .detail {
            font-size: 1.2rem;
            color: #aaa;
            font-weight: 300;
        }

        /* --- Main Layout --- */
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
            position: relative;
            z-index: 1;
        }

        .title {
            text-align: center;
            margin-bottom: 60px;
            animation: fadeInDown 1.5s ease;
        }

        .title h1 {
            font-size: 4rem;
            background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728); /* Gradient ทอง */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
            text-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .title p {
            font-size: 1.2rem;
            color: #e2e8f0;
            letter-spacing: 1px;
            opacity: 0.8;
        }

        /* --- Card Grid System --- */
        .card-container {
            display: flex;
            flex-wrap: wrap; /* ให้ตกบรรทัดเมื่อจอเล็ก */
            justify-content: center;
            gap: 40px;
            width: 100%;
            max-width: 1200px;
            perspective: 1000px;
        }

        /* --- Flip Card Styling --- */
        .card {
            width: 300px;
            height: 420px;
            background-color: transparent;
            cursor: pointer;
            opacity: 0; /* ซ่อนก่อนเล่น Animation */
            animation: fadeInUp 1s forwards;
        }
        
        /* Staggered Animation delays */
        .card:nth-child(1) { animation-delay: 0.5s; }
        .card:nth-child(2) { animation-delay: 0.7s; }
        .card:nth-child(3) { animation-delay: 0.9s; }

        .card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform-style: preserve-3d;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            border-radius: 20px;
        }

        .card:hover .card-inner,
        .card:focus-within .card-inner {
            transform: rotateY(180deg);
        }

        /* Common Front & Back Styles */
        .card-front, .card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Front styling */
        .card-front {
            background: rgba(20, 20, 20, 0.6); /* สีดำโปร่งแสง */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 4px solid #d4af37; /* ขอบล่างสีทอง */
        }

        

        .card-front h2 {
            font-size: 1.5rem;
            color: #fff;
            margin-top: 10px;
        }

        /* Back Styling (Solid Premium Look) */
        .card-back {
            background: linear-gradient(135deg, #3b1e1e, #2a0f0f);
            color: white;
            transform: rotateY(180deg);
            border: 1px solid #d4af37;
        }

        .card-back h3 {
            font-size: 1.8rem;
            color: #d4af37;
            margin-bottom: 15px;
        }

        .card-back p {
            font-size: 1rem;
            color: #cbd5e1;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        /* Button Styling */
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: transparent;
            color: #d4af37;
            text-decoration: none;
            border: 2px solid #d4af37;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn:hover {
            background: #d4af37;
            color: #000;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.6);
            transform: translateY(-3px);
        }

        /* --- Animations --- */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }

        /* --- Responsive Design --- */
        @media (max-width: 768px) {
            .title h1 { font-size: 2.5rem; }
            .subtitle { font-size: 1.5rem; }
            .detail { font-size: 1rem; }
            .card-container { gap: 30px; }
            .card { width: 100%; max-width: 340px; height: 400px; }
        }
    </style>
</head>

<body>

    <div class="intro-bg">
        <p class="intro-title">Joseph: King of Dreams</p>
        <h2 class="subtitle">ยินดีต้อนรับสู่ดินแดนแห่งความฝัน</h2>
        <h3 class="detail">เว็บไซต์ตัวอย่างสำหรับพอร์ตโฟลิโอ</h3>
    </div>

    <div class="container">
        <div class="title">
            <h1>Joseph: King of Dreams</h1>
            <p>สัมผัสเรื่องราวแห่งศรัทธา การให้อภัย และความฝันอันยิ่งใหญ่</p>
        </div>

        <div class="card-container">

            <div class="card">
                <div class="card-inner">
                    <div class="card-front">
                        <h2>ประวัติชมรม</h2>
                    </div>
                    <div class="card-back">
                        <h3>OUR HISTORY</h3>
                        <p>เส้นทางการเดินทางของชมรม<br>ตั้งแต่อดีตจนถึงปัจจุบัน</p>
                        <a href="{{ route('history') }}" class="btn">เข้าสู่ไทม์ไลน์</a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-inner">
                    <div class="card-front">
                        <h2>ตัวละคร</h2>
                    </div>
                    <div class="card-back">
                        <h3>CHARACTERS</h3>
                        <p>ทำความรู้จักกับ Joseph<br>และเหล่าพี่น้องของเขา</p>
                        <a href="{{ route('charecter') }}" class="btn">ทำความรู้จัก</a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-inner">
                    <div class="card-front">
                        <h2>ผังที่นั่งตัวอย่าง</h2>
                    </div>
                    <div class="card-back">
                        <h3>TICKET & ZONE</h3>
                        <p>เช็คที่นั่งว่างและโซนที่นั่ง<br>สำหรับการแสดงสุดพิเศษ</p>
                        <a href="{{ route('zone') }}" class="btn">เช็คตำแหน่งที่นั่ง</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const introBg = document.querySelector('.intro-bg');

        /* ---------- ควบคุมหน้า Intro ---------- */
        window.addEventListener('load', () => {
            setTimeout(() => {
                introBg.style.opacity = '0';
                introBg.style.visibility = 'hidden'; // ใช้ visibility เพื่อกันการคลิกโดนตอนซ่อนแล้ว
            }, 250); // รอ 0.25 วินาทีแล้วค่อยเฟดออก
        });
    </script>
</body>
</html>