<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
                /* --- GLOBAL & BACKGROUND --- */
        body {
            margin: 0;
            font-family: system-ui, sans-serif;
            background: radial-gradient(circle at center, #3b1e1e, #2a0f0f);
            background-attachment: fixed;
            background-size: cover;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-x: hidden;
        }

        /* --- LAYOUT CONTAINER --- */
        .main-wrapper {
            width: 100%;
            max-width: 1200px;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* --- HEADER SECTION --- */
        .title-container {
            text-align: center;
            margin-bottom: 40px;
            opacity: 0;
            animation: fadeInDown 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        .title {
            font-size: 3rem;
            margin: 0 0 10px 0;
            background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 5px 15px rgba(0,0,0,0.5);
        }

        .detail {
            font-size: 1.2rem;
            color: #b89494;
            font-weight: 300;
        }

        /* --- SEAT MAP CONTAINER --- */
        .seat-map-container {
            background: rgba(59, 30, 30, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            position: relative;
            
            /* Entrance Animation */
            opacity: 0;
            transform: translateY(40px);
            animation: fadeInUp 1s cubic-bezier(0.25, 1, 0.5, 1) forwards 0.3s;
        }

        /* --- LEGEND --- */
        .legend {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            animation: fadeIn 1s ease forwards 1s; /* Delay appearance */
            opacity: 0;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #cbd5e1;
        }

        .legend-box {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }

        .legend-available { background: #d4af37; box-shadow: 0 0 10px rgba(212, 175, 55, 0.4); }
        .legend-sold { background: #553333; border: 1px solid #475569; }
        .legend-selected { background: #22c55e; box-shadow: 0 0 10px rgba(34, 197, 94, 0.4); border: 1px solid #fff; }

        /* --- ROWS & SEATS --- */
        .seat-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
            width: 100%;
        }

        .row-label {
            width: 30px;
            font-weight: bold;
            color: #8b6464;
            text-align: center;
            font-size: 1.1rem;
        }

        /* BUTTON BASE STYLE */
        .seat-btn {
            width: 50px;
            height: 45px;
            font-size: 14px;
            font-weight: bold;
            border: none;
            border-radius: 8px 8px 12px 12px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            font-family: system-ui, sans-serif;
            
            /* Initial State for Animation */
            opacity: 0;
            transform: scale(0.5);
            animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        /* Staggered Delay (ทำให้ปุ่มเด้งขึ้นมาไม่พร้อมกัน ดูเป็นคลื่น) */
        .seat-btn:nth-child(2n) { animation-delay: 0.1s; }
        .seat-btn:nth-child(3n) { animation-delay: 0.15s; }
        .seat-btn:nth-child(4n) { animation-delay: 0.2s; }
        .seat-btn:nth-child(5n) { animation-delay: 0.25s; }

        /* Available Seat */
        .seat-btn.available {
            background: linear-gradient(135deg, #d4af37, #b38728);
            color: #1a0f00;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            border-top: 2px solid #fcf6ba;
            cursor: default;
        }

        .seat-btn.available:hover {
            transform: translateY(-8px) scale(1.1);
            background: #fcf6ba;
            box-shadow: 0 0 25px rgba(212, 175, 55, 0.8);
            z-index: 10;
        }
        
        .seat-btn.available:active {
            transform: scale(0.95);
        }

        /* Sold Seat */
        .seat-btn.sold {
            background-color: #553333;
            color: #8b6464;
            cursor: not-allowed;
            border: 1px solid #694747;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.5);
        }

        /* Selected State (สำหรับ JS) */
        .seat-btn.selected {
            background: #22c55e !important; /* สีเขียว */
            color: white !important;
            border-color: #fff !important;
            box-shadow: 0 0 15px rgba(34, 197, 94, 0.6) !important;
            transform: translateY(-5px) scale(1.05) !important;
            animation: pulseSelect 0.4s ease-in-out;
        }

        /* --- STAGE INDICATOR --- */
        .stage {
            margin-top: 40px;
            width: 80%;
            height: 40px;
            background: linear-gradient(to bottom, #3b1e1e, transparent);
            border-top: 4px solid #d4af37;
            border-radius: 50% 50% 0 0 / 20px 20px 0 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d4af37;
            font-weight: bold;
            letter-spacing: 3px;
            opacity: 0.8;
            box-shadow: 0 -10px 30px rgba(212, 175, 55, 0.1);
            position: relative;
            overflow: hidden;
        }

        /* Shimmer Effect บนเวที */
        .stage::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 50%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: skewX(-20deg);
            animation: shimmer 3s infinite;
        }

        /* --- KEYFRAME ANIMATIONS --- */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        @keyframes popIn {
            0% { opacity: 0; transform: scale(0) translateY(20px); }
            70% { transform: scale(1.1) translateY(-5px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        @keyframes shimmer {
            0% { left: -100%; }
            50% { left: 200%; }
            100% { left: 200%; }
        }
        
        @keyframes pulseSelect {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1.05); }
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .seat-btn { width: 40px; height: 35px; font-size: 11px; }
            .seat-row { gap: 8px; }
            .seat-map-container { padding: 20px 10px; }
        }
    </style>
</head>

<body>
    @yield('content')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const seats = document.querySelectorAll('.seat-btn.available');
            
            seats.forEach(seat => {
                seat.addEventListener('click', function(e) {
                    // ถ้าเป็นปุ่ม Submit หรือ Link ไม่ต้องทำอะไร
                    if(this.tagName === 'A' || this.type === 'submit') return;

                    // Toggle Selected Class
                    this.setAttribute('aria-pressed', String(this.classList.toggle('selected')));
                });
            });
        });
    </script>
</body>
</html>