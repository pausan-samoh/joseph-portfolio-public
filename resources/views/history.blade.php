<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - English Drama Club at WU</title>

    <style>
        /* --- 1. Fonts & Variables --- */
                :root {
            --primary-bg: #0f0505;
            --secondary-bg: #1a0808;
            --accent-gold: #d4af37;
            --accent-red: #c0392b;
            --text-light: #f4f4f4;
            --text-dim: #ccc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-light);
            line-height: 1.8;
            overflow-x: hidden;
        }

        /* --- 2. Utility Classes for Language --- */
        /* ซ่อนภาษาอังกฤษเป็นค่าเริ่มต้น */
        .lang-en {
            display: none;
        }

        /* เมื่อ Body มี class 'show-en' ให้ซ่อนไทย แสดงอังกฤษ */
        body.show-en .lang-th {
            display: none;
        }

        body.show-en .lang-en {
            display: block;
        }

        /* --- 3. Language Switcher Buttons (NEW STYLE) --- */
        .lang-switch-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background: rgba(0, 0, 0, 0.7);
            border: 2px solid var(--accent-gold);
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
            background-color: var(--accent-gold);
            color: #0f0505; /* ตัวหนังสือสีดำเพื่อให้ตัดกับพื้นหลังทอง */
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.4);
        }

        .lang-divider {
            color: var(--accent-gold);
            opacity: 0.5;
            font-size: 0.8rem;
        }

        /* --- 4. Header / Hero --- */
        header {
            position: relative;
            isolation: isolate;
            height: 85vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
            overflow: hidden;
        }

        .header-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            background-color: var(--secondary-bg);
            background-size: cover;
            background-position: center;
            z-index: -1;
            animation: kenBurns 25s infinite alternate ease-in-out;
        }

        header h1 {
            font-size: 3.5rem;
            color: var(--accent-gold);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.8);
            opacity: 0;
            animation: fadeInDown 1s forwards 0.5s;
        }

        header h2 {
            font-size: 1.5rem;
            font-weight: 300;
            color: white;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeInDown 1s forwards 0.8s;
        }

        /* --- 5. Intro Section --- */
        .intro {
            max-width: 900px;
            margin: -50px auto 80px;
            padding: 40px;
            background: rgba(26, 8, 8, 0.9);
            border: 1px solid var(--accent-gold);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            text-align: center;
            position: relative;
            z-index: 10;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .intro.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .intro h3 {
            color: var(--accent-gold);
            font-size: 2rem;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--accent-red);
            display: inline-block;
            padding-bottom: 10px;
        }

        /* --- 6. Timeline Layout --- */
        .timeline-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .timeline-block {
            display: flex;
            align-items: center;
            gap: 50px;
            margin-bottom: 100px;
            opacity: 0;
            transform: translateY(50px);
            transition: all 1s ease;
        }

        .timeline-block.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .timeline-block:nth-child(even) {
            flex-direction: row-reverse;
        }

        .timeline-period { flex: 1; }

        .year-badge {
            display: inline-block;
            background: var(--accent-red);
            padding: 8px 20px;
            font-weight: bold;
        }

        .timeline-content {
            flex: 1;
            background: rgba(255, 255, 255, 0.03);
            padding: 30px;
            border-radius: 12px;
            border-left: 4px solid var(--accent-gold);
        }

        .timeline-block:nth-child(even) .timeline-content {
            border-left: none;
            border-right: 4px solid var(--accent-gold);
            text-align: right;
        }

        .timeline-content h3 {
            font-size: 1.8rem;
            color: var(--accent-gold);
            margin-bottom: 15px;
        }

        /* --- 8. Footer --- */
        footer {
            background: linear-gradient(135deg, var(--secondary-bg), var(--primary-bg));
            border-top: 2px solid var(--accent-gold);
            width: 100%;
            padding: 60px 20px;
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

        /* --- Animations --- */
        @keyframes kenBurns {
            0% { transform: scale(1); }
            100% { transform: scale(1.1); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- Responsive --- */
        @media (max-width: 900px) {
            header h1 { font-size: 2.2rem; }

            .timeline-block { flex-direction: column; gap: 30px; }
            .timeline-block:nth-child(even) { flex-direction: column; }

            .timeline-block:nth-child(even) .timeline-content {
                text-align: left;
                border-right: none;
                border-left: 4px solid var(--accent-gold);
            }

            .year-badge {
                position: relative; top: 0; left: 0; right: 0;
                display: inline-block; margin-bottom: 10px;
            }

        }
    </style>
</head>

<body>

    <div class="lang-switch-container">
        <button id="btn-th" class="lang-btn active" onclick="setLanguage('th')">TH</button>
        <div class="lang-divider">|</div>
        <button id="btn-en" class="lang-btn" onclick="setLanguage('en')">EN</button>
    </div>

    <header>
        <div class="header-bg"></div>
        <h1>English Drama Club</h1>

        <h2 class="lang-th">มหาวิทยาลัยวลัยลักษณ์</h2>
        <h2 class="lang-en">Walailak University</h2>
    </header>

    <section class="intro">
        <div class="lang-th">
            <h3>จุดเริ่มต้น</h3>
            <p>
                ชมรมละครเวทีภาษาอังกฤษ มหาวิทยาลัยวลัยลักษณ์ (English Drama Club at WU) ก่อตั้งขึ้นเมื่อปี พ.ศ. 2557 (ค.ศ. 2014) เพื่อเปิดโอกาสให้นักศึกษาได้ใช้และเพิ่มพูนทักษะภาษาอังกฤษ ความรู้ด้านวรรณกรรม การละครและศิลปะแขนงต่าง ๆ และฝึกการทำงานร่วมกับผู้อื่นในสังคมผ่านกิจกรรมละครเวที
            </p>
        </div>
        <div class="lang-en">
            <h3>Our Origin</h3>
            <p>
                The English Drama Club at WU was established in 2014 by Kamkaew Maneeroj and Kamoltip Klaibanmai, lecturers from the English Program at School of Liberal Arts, Walailak University. Its mission is to provide students with opportunities to utilize and enhance their English language skills, gain knowledge in literature, drama, and various arts, and practice social collaboration through theatrical activities.
            </p>
        </div>
    </section>

    <div class="timeline-container">

        <div class="timeline-block">
            <div class="timeline-period">
                <span class="year-badge">2014 - 2020</span>
            </div>
            <div class="timeline-content">
                <div class="lang-th">
                    <p>English Drama Club at WU ประเดิมการแสดงละครเวทีครั้งแรกในปีการศึกษา 2557 กับอมตะนิทานเรื่อง <strong>Snow White and the Seven Dwarfs</strong> ตามด้วย <strong>My Neighbor Totoro</strong> ดัดแปลงจากแอนิเมชันชื่อดังจากญี่ปุ่นในปีถัดมา</p>
                    <p>หลังผ่านไปสองเรื่อง ชมรมต้องการที่จะนำเสนอละครเวทีในรูปแบบที่แตกต่างจากที่เคยทำมา ชมรมจึงเลือก <strong>The Sound of Music</strong> ละครเพลง (มิวสิคัล - Musical) ชื่อดังเป็นการแสดงละครเพลงเรื่องแรก ตามมาด้วย <strong>Beauty and the Beast</strong>, <strong>The Prince of Egypt</strong>, และส่งท้ายด้วย <strong>Sweeney Todd: the Demon Barber of the Fleet Street</strong> ก่อนที่ชมรมจะหยุดทำการแสดงในปีพ.ศ. 2563 (ค.ศ. 2020) เนื่องจากการระบาดของโคโรนาไวรัส (Covid-19)</p>
                </div>
                <div class="lang-en">
                    <p>The club made its debut in the 2014 academic year with the timeless tale <strong>Snow White and the Seven Dwarfs</strong>, followed the next year by <strong>My Neighbor Totoro</strong>, adapted from the famous Japanese animation.</p>
                    <p>Seeking to present something different after two productions, the club ventured into musicals. They began with the renowned <strong>The Sound of Music</strong>, followed by <strong>Beauty and the Beast</strong> and <strong>The Prince of Egypt</strong>, and concluded this era with <strong>Sweeney Todd: The Demon Barber of Fleet Street</strong>. The club then went on hiatus in 2020 due to the COVID-19 pandemic.</p>
                </div>
            </div>
        </div>

        <div class="timeline-block">
            <div class="timeline-period">
                <span class="year-badge">2023 - 2025</span>
            </div>
            <div class="timeline-content">
                <div class="lang-th">
                    <p>แต่จิตวิญญาณของศิลปะและการทำละครไม่เคยหายไปไหน English Drama Club at WU กลับมาเปิดการแสดงอีกครั้งในปีพ.ศ. 2566 (ค.ศ. 2023) กับละครแอ็บเสิร์ด (The Theatre of the Absurd) เรื่อง <strong>The Line</strong> เพื่อเสียดสีการแก่งแย่งชิงเด่นเป็นที่หนึ่งของมนุษย์ ต่อด้วย <strong>A Little Box of Oblivion</strong> ในปีถัดมาที่กล่าวถึงการเชื่อข่าวลวงและเรื่องราวโดยขาดการไตร่ตรองและพิจารณา</p>
                    <p>ชมรมยังคงท้าทายตัวเองกับการแสดงละครปรัชญาอย่าง <strong>Frankenstein</strong> เพื่อวิพากษ์ศีลธรรมและความเป็นมนุษย์</p>
                </div>
                <div class="lang-en">
                    <p>However, the spirit of art and theater never faded. The English Drama Club at WU returned to the stage in 2023 with a production from the Theatre of the Absurd with <strong>The Line</strong>, a satire on human competitiveness and the scramble to be number one, and <strong>A Little Box of Oblivion</strong> in the following year, addressing the issues of believing fake news and stories without critical thought.</p>
                    <p>In 2025, the club challenged themselves and the audience with <strong>Frankenstein</strong>, a critique on morality and humanity.</p>
                </div>
            </div>
        </div>

        <div class="timeline-block">
            <div class="timeline-period">
                <span class="year-badge" style="background-color: var(--accent-gold); color: black;">2026</span>
            </div>
            <div class="timeline-content">
                <div class="lang-th">
                    <p>เว็บไซต์ตัวอย่างนี้นำเสนอเรื่อง <strong>Joseph: King of Dreams</strong> พร้อมหน้าตัวละครและผังที่นั่งจำลอง</p>
                </div>
                <div class="lang-en">
                    <p>This portfolio demo features <strong>Joseph: King of Dreams</strong>, with a character guide and a sample seat map.</p>
                </div>
            </div>
        </div>

    </div>

    <footer><p><a href="{{ route('home') }}">กลับหน้าแรก / Home</a></p></footer>

    <script>
        // --- 1. Language Toggle Logic (Modified for 2 Buttons) ---
        function setLanguage(lang) {
            const body = document.body;
            const btnTh = document.getElementById('btn-th');
            const btnEn = document.getElementById('btn-en');

            if (lang === 'en') {
                // เปลี่ยนเป็นภาษาอังกฤษ
                body.classList.add('show-en');
                // ปรับสถานะปุ่ม
                btnEn.classList.add('active');
                btnTh.classList.remove('active');
            } else {
                // เปลี่ยนเป็นภาษาไทย
                body.classList.remove('show-en');
                // ปรับสถานะปุ่ม
                btnTh.classList.add('active');
                btnEn.classList.remove('active');
            }
        }

        // --- 2. Scroll Animation Logic ---
        document.addEventListener("DOMContentLoaded", function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                    }
                });
            }, {
                threshold: 0.2
            });

            const sections = document.querySelectorAll(".intro, .timeline-block");
            sections.forEach(section => {
                observer.observe(section);
            });
        });
    </script>

</body>

</html>
