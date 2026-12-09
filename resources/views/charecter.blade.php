<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Character - Joseph King of Dreams</title>
    

    <style>
        :root {
            --primary-bg: #0f0505;
            --secondary-bg: #1a0808;
            --accent-gold: #d4af37;
            --accent-red: #c0392b;
            --neon-red: #fc6666;
            --text-light: #f4f4f4;
            --text-dim: #ccc;
        }

        /* --- Base Styles --- */
        body {
            margin: 0;
            padding: 0;
            background-color: #100b0b;
            font-family: system-ui, sans-serif;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* --- Language Switcher (Updated Style) --- */
        .lang-switch-container {
            position: fixed; /* เปลี่ยนเป็น fixed เพื่อให้ลอยตามเวลาเลื่อนหน้าจอ */
            top: 20px;
            right: 20px;
            z-index: 1000;
            background: rgba(0, 0, 0, 0.7);
            border: 2px solid var(--neon-red); /* ใช้สีแดงนีออนตามธีมหน้านี้ */
            border-radius: 30px;
            padding: 5px 10px;
            display: flex;
            align-items: center;
            gap: 5px;
            backdrop-filter: blur(5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }

        .lang-btn {
            background: transparent;
            border: none;
            color: #888; /* สีตอนยังไม่เลือก */
            font-family: system-ui, sans-serif;
            font-weight: bold;
            font-size: 1rem;
            padding: 5px 12px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .lang-btn:hover {
            color: #fff;
        }

        /* ปุ่มที่ถูกเลือก (Active) */
        .lang-btn.active {
            background-color: var(--neon-red);
            color: white;
            box-shadow: 0 0 10px rgba(252, 102, 102, 0.6);
        }

        .lang-divider {
            color: var(--neon-red);
            opacity: 0.5;
            font-size: 0.8rem;
        }

        /* --- Header --- */
        header {
            text-align: center;
            margin: 60px 0 30px;
            z-index: 2;
            opacity: 0;
            animation: fadeInUp 1s ease forwards 0.2s;
            position: relative;
        }

        header h1 {
            font-size: 3rem;
            color: var(--neon-red);
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 0 20px rgba(252, 102, 102, 0.6);
            margin-bottom: 10px;
            background: linear-gradient(to right, #fc6666, #ff9999, #fc6666);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
            animation: shine 3s linear infinite;
        }

        header p {
            color: #c5c6c7;
            font-size: 1.1rem;
        }

        /* --- Container --- */
        .roster-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            max-width: 1400px;
            gap: 25px;
            padding: 20px;
            padding-bottom: 80px;
        }

        /* --- Character Card --- */
        .char-card {
            position: relative;
            width: 280px;
            height: 420px;
            background: #1f2833;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.5);
            cursor: pointer;
            border: 2px solid transparent;
            opacity: 0;
            animation: fadeInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        /* Staggered Animation Delays */
        .char-card:nth-child(1) { animation-delay: 0.1s; }
        .char-card:nth-child(2) { animation-delay: 0.2s; }
        .char-card:nth-child(3) { animation-delay: 0.3s; }
        .char-card:nth-child(4) { animation-delay: 0.4s; }
        .char-card:nth-child(5) { animation-delay: 0.5s; }
        .char-card:nth-child(6) { animation-delay: 0.6s; }
        .char-card:nth-child(7) { animation-delay: 0.7s; }
        .char-card:nth-child(8) { animation-delay: 0.8s; }
        .char-card:nth-child(9) { animation-delay: 0.9s; }
        .char-card:nth-child(10) { animation-delay: 1.0s; }
        .char-card:nth-child(11) { animation-delay: 1.1s; }

        /* Images */
        .char-initial {
            position: absolute;
            inset: 32px 0 auto;
            color: #f8b0a5;
            text-align: center;
            font-size: 6rem;
        }

        /* Overlay */
        .char-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 10%, rgba(0, 0, 0, 0.4) 60%, transparent 100%);
            opacity: 0.7;
            transition: all 0.4s ease;
        }

        /* Info Section */
        .char-info {
            position: absolute;
            bottom: 25px;
            left: 20px;
            right: 20px;
            transform: translateY(30px);
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .char-name {
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0;
            color: #fff;
            text-transform: uppercase;
            border-left: 4px solid #a24545;
            padding-left: 10px;
            margin-bottom: 5px;
            position: relative;
            overflow: hidden;
        }

        .char-name::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(252, 102, 102, 0.4), transparent);
            transition: left 0.6s ease;
        }

        .char-role {
            font-size: 1.1rem;
            color: var(--neon-red);
            margin-bottom: 10px;
            font-weight: 400;
            letter-spacing: 1px;
            display: block;
            opacity: 0.9;
            transition: opacity 0.3s;
        }

        .char-desc {
            font-size: 0.9rem;
            color: #c5c6c7;
            line-height: 1.4;
            opacity: 0;
            transform: translateY(15px);
            transition: all 0.4s ease 0.1s;
            max-height: 0;
        }

        /* --- HOVER STATE --- */
        .char-card:is(:hover, :focus-visible) {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 25px 50px rgba(252, 102, 102, 0.3);
            border-color: rgba(252, 102, 102, 0.5);
            z-index: 10;
        }

        .char-card:is(:hover, :focus-visible) .char-overlay {
            opacity: 1;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 20%, rgba(0, 0, 0, 0.5) 80%);
        }
        .char-card:is(:hover, :focus-visible) .char-info { transform: translateY(0); }
        .char-card:is(:hover, :focus-visible) .char-name::after { left: 100%; }
        .char-card:is(:hover, :focus-visible) .char-role { opacity: 1; }
        .char-card:is(:hover, :focus-visible) .char-desc {
            opacity: 1;
            transform: translateY(0);
            max-height: 150px;
        }

        /* --- Footer --- */
        footer {
            background: linear-gradient(135deg, var(--secondary-bg), var(--primary-bg));
            border-top: 2px solid var(--accent-gold);
            width: 100%;
            padding: 60px 0;
            text-align: center;
            margin-top: 80px;
            box-shadow: 0 -10px 30px rgba(212, 175, 55, 0.1);
            position: relative;
            overflow: hidden;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent-gold), transparent);
        }

        footer a { color: #d4af37; }

        /* --- Keyframe Animations --- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .char-card { width: 90%; height: 380px; }
            header h1 { font-size: 2.2rem; }
            .lang-switch-container { top: 10px; right: 10px; }
        }
    </style>
</head>

<body>

    <div class="lang-switch-container">
        <button class="lang-btn active" onclick="setLanguage('th')" id="btn-th">TH</button>
        <div class="lang-divider">|</div>
        <button class="lang-btn" onclick="setLanguage('en')" id="btn-en">EN</button>
    </div>

    <header>
        <h1 id="header-title">The Eleven Characters</h1>
        <p id="header-desc">แนะนำสมาชิกหลักของเรื่องราว</p>
    </header>

    <div class="roster-container">

        <div class="char-card" tabindex="0" id="card-joseph">
            <span class="char-initial" aria-hidden="true">J</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Joseph</h2>
                <span class="char-role">โจเซฟ</span>
                <p class="char-desc">บุตรคนสุดท้องของเจคอบ ผู้ได้รับพรทำนายฝันจากพระเจ้า</p>
            </div>
        </div>

        <div class="char-card" tabindex="0" id="card-asenath">
            <span class="char-initial" aria-hidden="true">A</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Asenath</h2>
                <span class="char-role">อาเซนาท</span>
                <p class="char-desc">หลานของโพทิฟาร์และซูเลย์คาผู้ยึดมั่นในมนุษยธรรมและความถูกต้อง</p>
            </div>
        </div>

        <div class="char-card" tabindex="0" id="card-potiphar">
            <span class="char-initial" aria-hidden="true">P</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Potiphar</h2>
                <span class="char-role">โพทิฟาร์</span>
                <p class="char-desc">หัวหน้าราชองค์รักษ์ของฟาโรห์ผู้เถรตรงและยึดมั่นในเกียรติยศ</p>
            </div>
        </div>

        <div class="char-card" tabindex="0" id="card-zuleikha">
            <span class="char-initial" aria-hidden="true">Z</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Zuleikha</h2>
                <span class="char-role">ซูเลย์คา</span>
                <p class="char-desc">ภรรยาทรงเสน่ห์ของโพทิฟาร์ผู้มากด้วยกลมารยา</p>
            </div>
        </div>

         <div class="char-card" tabindex="0" id="card-jacob">
            <span class="char-initial" aria-hidden="true">J</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Jacob</h2>
                <span class="char-role">เจคอบ</span>
                <p class="char-desc">บิดาของโจเซฟและผู้นำชนเผ่าเคนัน</p>
            </div>
        </div>

        <div class="char-card" tabindex="0" id="card-rachel">
            <span class="char-initial" aria-hidden="true">R</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Rachel</h2>
                <span class="char-role">เรเชล</span>
                <p class="char-desc">มารดาผู้อารีของโจเซฟ</p>
            </div>
        </div>

        <div class="char-card" tabindex="0" id="card-judah">
            <span class="char-initial" aria-hidden="true">J</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Judah</h2>
                <span class="char-role">จูดาห์</span>
                <p class="char-desc">พี่ชายคนโตผู้เป็นที่พึ่งพาของตระกูล</p>
            </div>
        </div>

        <div class="char-card" tabindex="0" id="card-reuben">
            <span class="char-initial" aria-hidden="true">R</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Reuben</h2>
                <span class="char-role">รูเบน</span>
                <p class="char-desc">พี่ชายต่างมารดาผู้ยโสและอารมณ์ร้อนของโจเซฟ</p>
            </div>
        </div>

        <div class="char-card" tabindex="0" id="card-dinah">
            <span class="char-initial" aria-hidden="true">D</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Dinah</h2>
                <span class="char-role">ดีนา</span>
                <p class="char-desc">น้องสาวของโจเซฟผู้ถ่อมตัว</p>
            </div>
        </div>

        <div class="char-card" tabindex="0" id="card-butler">
            <span class="char-initial" aria-hidden="true">B</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Butler</h2>
                <span class="char-role">พ่อบ้าน</span>
                <p class="char-desc">ข้ารับใช้ผู้ซื่อสัตย์ต่อฟาโรห์</p>
            </div>
        </div>

        <div class="char-card" tabindex="0" id="card-pharaoh">
            <span class="char-initial" aria-hidden="true">P</span>
            <div class="char-overlay"></div>
            <div class="char-info">
                <h2 class="char-name">Pharaoh</h2>
                <span class="char-role">ฟาโรห์</span>
                <p class="char-desc">กษัตริยาผู้ทรงปัญญาแห่งอียิปต์</p>
            </div>
        </div>

    </div>

    <footer><p><a href="{{ route('home') }}">กลับหน้าแรก / Home</a></p></footer>

    <script>
        // Data Object containing all translations
        const contentData = {
            th: {
                headerDesc: "แนะนำสมาชิกหลักของเรื่องราว",
                characters: {
                    joseph: { role: "โจเซฟ", desc: "บุตรคนสุดท้องของเจคอบ ผู้ได้รับพรทำนายฝันจากพระเจ้า" },
                    asenath: { role: "อาเซนาท", desc: "หลานของโพทิฟาร์และซูเลย์คาผู้ยึดมั่นในมนุษยธรรมและความถูกต้อง" },
                    potiphar: { role: "โพทิฟาร์", desc: "หัวหน้าราชองค์รักษ์ของฟาโรห์ผู้เถรตรงและยึดมั่นในเกียรติยศ" },
                    zuleikha: { role: "ซูเลย์คา", desc: "ภรรยาทรงเสน่ห์ของโพทิฟาร์ผู้มากด้วยกลมารยา" },
                    jacob: { role: "เจคอบ", desc: "บิดาของโจเซฟและผู้นำชนเผ่าเคนัน" },
                    rachel: { role: "เรเชล", desc: "มารดาผู้อารีของโจเซฟ" },
                    judah: { role: "จูดาห์", desc: "พี่ชายคนโตผู้เป็นที่พึ่งพาของตระกูล" },
                    reuben: { role: "รูเบน", desc: "พี่ชายต่างมารดาผู้ยโสและอารมณ์ร้อนของโจเซฟ" },
                    dinah: { role: "ดีนา", desc: "น้องสาวของโจเซฟผู้ถ่อมตัว" },
                    butler: { role: "พ่อบ้าน", desc: "ข้ารับใช้ผู้ซื่อสัตย์ต่อฟาโรห์" },
                    pharaoh: { role: "ฟาโรห์", desc: "กษัตริยาผู้ทรงปัญญาแห่งอียิปต์" }
                }
            },
            en: {
                headerDesc: "Introducing the main cast of the story",
                characters: {
                    joseph: { role: "Joseph", desc: "Jacob’s youngest son, blessed by God with the gift of dream interpretation" },
                    asenath: { role: "Asenath", desc: "Potiphar and Zuleikha’s niece who stands for humanity and integrity" },
                    potiphar: { role: "Potiphar", desc: "The upright and honorable Captain of the Pharaoh’s Guard" },
                    zuleikha: { role: "Zuleikha", desc: "Potiphar’s seductive wife, a woman of many wiles" },
                    jacob: { role: "Jacob", desc: "Joseph’s father and the prophet of Canaanites" },
                    rachel: { role: "Rachel", desc: "Joseph’s kind-hearted mother" },
                    judah: { role: "Judah", desc: "The eldest brother, the pillar of the family" },
                    reuben: { role: "Reuben", desc: "The arrogant, hot-headed half-brother of Joseph" },
                    dinah: { role: "Dinah", desc: "Joseph's diffident and modest sister" },
                    butler: { role: "Butler", desc: "A loyal servant to Pharaoh" },
                    pharaoh: { role: "Pharaoh", desc: "The wise ruler of Egypt" }
                }
            }
        };

        function setLanguage(lang) {
            // Update Header
            document.getElementById('header-desc').textContent = contentData[lang].headerDesc;

            // Update Buttons State
            document.getElementById('btn-th').classList.remove('active');
            document.getElementById('btn-en').classList.remove('active');
            document.getElementById(`btn-${lang}`).classList.add('active');

            // Update Characters
            const chars = contentData[lang].characters;
            for (const [key, value] of Object.entries(chars)) {
                const card = document.getElementById(`card-${key}`);
                if (card) {
                    // Update Role (Red Text)
                    const roleElem = card.querySelector('.char-role');
                    if (roleElem) roleElem.textContent = value.role;

                    // Update Description (Grey Text)
                    const descElem = card.querySelector('.char-desc');
                    if (descElem) descElem.textContent = value.desc;
                }
            }
        }
    </script>

</body>
</html>