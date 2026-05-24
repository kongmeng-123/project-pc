<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เกี่ยวกับเรา - About Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            overflow-x: hidden;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0 80px;
            position: relative;
        }
        .hero-section h1 {
            font-size: 56px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .hero-section p {
            font-size: 20px;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }
        .about-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 20px;
        }
        .section-title {
            font-size: 42px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }
        .section-subtitle {
            font-size: 18px;
            color: #6c757d;
            text-align: center;
            margin-bottom: 60px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        .story-card {
            background-color: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        .story-card h3 {
            color: #667eea;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .story-card p {
            color: #555;
            font-size: 16px;
            line-height: 1.8;
        }
        .stats-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 0;
            color: white;
        }
        .stat-item {
            text-align: center;
            margin-bottom: 30px;
        }
        .stat-item i {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .stat-item h3 {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .stat-item p {
            font-size: 18px;
            opacity: 0.9;
        }
        .values-section {
            background-color: #f8f9fa;
            padding: 80px 0;
        }
        .value-card {
            background-color: white;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .value-card i {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 20px;
        }
        .value-card h4 {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .value-card p {
            color: #6c757d;
            font-size: 15px;
            line-height: 1.7;
        }
        .team-section {
            padding: 80px 0;
        }
        .team-member {
            text-align: center;
            margin-bottom: 40px;
        }
        .team-member-img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
            color: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .team-member h4 {
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .team-member .position {
            color: #667eea;
            font-size: 16px;
            margin-bottom: 15px;
        }
        .team-member p {
            color: #6c757d;
            font-size: 14px;
            max-width: 280px;
            margin: 0 auto;
        }
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        .cta-section h2 {
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .cta-section p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.95;
        }
        .btn-cta {
            background-color: white;
            color: #667eea;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 18px;
            transition: all 0.3s;
        }
        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255,255,255,0.3);
            color: #667eea;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container text-center">
            <h1>เกี่ยวกับเรา</h1>
            <p>เราคือแพลตฟอร์มการศึกษาที่มุ่งมั่นพัฒนาทักษะและความรู้ให้กับเด็กๆ ด้วยหลักสูตรที่ทันสมัย</p>
        </div>
    </div>

    <!-- Our Story Section -->
    <div class="about-container">
        <h2 class="section-title">เรื่องราวของเรา</h2>
        <p class="section-subtitle">การเริ่มต้นที่มุ่งมั่นสร้างการเปลี่ยนแปลงในวงการการศึกษา</p>
        
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="story-card">
                    <h3><i class="bi bi-lightbulb-fill me-2"></i>วิสัยทัศน์</h3>
                    <p>เราเชื่อว่าทุกเด็กมีศักยภาพที่จะเรียนรู้และพัฒนาตนเองได้อย่างไม่จำกัด ด้วยเครื่องมือและแนวทางที่เหมาะสม เราจึงสร้างแพลตฟอร์มที่ช่วยให้ครู ผู้ปกครอง และนักเรียนสามารถทำงานร่วมกันได้อย่างมีประสิทธิภาพ เพื่อสร้างอนาคตที่ดีกว่าให้กับเด็กๆ ทุกคน</p>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="story-card">
                    <h3><i class="bi bi-bullseye me-2"></i>พันธกิจ</h3>
                    <p>พัฒนาระบบการจัดการเรียนการสอนที่ทันสมัย ง่ายต่อการใช้งาน และตอบโจทย์ความต้องการของสถานศึกษาในยุคดิจิทัล เราให้ความสำคัญกับการพัฒนาทักษะที่จำเป็นสำหรับศตวรรษที่ 21 และสร้างประสบการณ์การเรียนรู้ที่น่าสนใจและมีส่วนร่วม</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <i class="bi bi-mortarboard-fill"></i>
                        <h3>5,000+</h3>
                        <p>นักเรียนที่ใช้งาน</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <i class="bi bi-book-fill"></i>
                        <h3>200+</h3>
                        <p>คอร์สเรียน</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <i class="bi bi-people-fill"></i>
                        <h3>150+</h3>
                        <p>ครูผู้สอน</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <i class="bi bi-trophy-fill"></i>
                        <h3>98%</h3>
                        <p>ความพึงพอใจ</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <div class="values-section">
        <div class="container">
            <h2 class="section-title">ค่านิยมของเรา</h2>
            <p class="section-subtitle">หลักการที่เรายึดถือในการดำเนินงานและพัฒนาแพลตฟอร์ม</p>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <i class="bi bi-heart-fill"></i>
                        <h4>ใส่ใจทุกรายละเอียด</h4>
                        <p>เราใส่ใจในทุกความต้องการของผู้ใช้งาน และพัฒนาฟีเจอร์ที่ตอบโจทย์การใช้งานจริง</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <i class="bi bi-shield-check"></i>
                        <h4>ความปลอดภัย</h4>
                        <p>ระบบความปลอดภัยระดับสูง ปกป้องข้อมูลของนักเรียนและสถานศึกษาอย่างเข้มงวด</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <i class="bi bi-rocket-takeoff-fill"></i>
                        <h4>นวัตกรรม</h4>
                        <p>พัฒนาและปรับปรุงระบบอย่างต่อเนื่อง เพื่อให้ทันกับเทคโนโลยีและความต้องการที่เปลี่ยนไป</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <i class="bi bi-gem"></i>
                        <h4>คุณภาพ</h4>
                        <p>มุ่งมั่นส่งมอบบริการและเนื้อหาคุณภาพสูง ที่ช่วยยกระดับการเรียนการสอน</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <i class="bi bi-people-fill"></i>
                        <h4>ทำงานเป็นทีม</h4>
                        <p>เชื่อในพลังของการทำงานร่วมกัน ระหว่างครู นักเรียน และผู้ปกครอง</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <i class="bi bi-graph-up-arrow"></i>
                        <h4>พัฒนาอย่างต่อเนื่อง</h4>
                        <p>สนับสนุนการเรียนรู้ตลอดชีวิต และการพัฒนาตนเองอย่างไม่หยุดยั้ง</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="team-section">
        <div class="container">
            <h2 class="section-title">ทีมงานของเรา</h2>
            <p class="section-subtitle">ทีมผู้เชี่ยวชาญที่มุ่งมั่นสร้างสรรค์นวัตกรรมทางการศึกษา</p>
            
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="team-member">
                        <div class="team-member-img">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h4>สมชาย ใจดี</h4>
                        <p class="position">ผู้ก่อตั้ง & CEO</p>
                        <p>ผู้นำทีมที่มีวิสัยทัศน์ในการพัฒนาการศึกษาด้วยเทคโนโลยี</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="team-member">
                        <div class="team-member-img">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h4>สุดา มานะ</h4>
                        <p class="position">หัวหน้าทีมพัฒนา</p>
                        <p>ผู้เชี่ยวชาญด้านการพัฒนาซอฟต์แวร์และระบบ</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="team-member">
                        <div class="team-member-img">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h4>วิชัย ปัญญา</h4>
                        <p class="position">ที่ปรึกษาด้านการศึกษา</p>
                        <p>อดีตครูที่มีประสบการณ์มากกว่า 20 ปี</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="team-member">
                        <div class="team-member-img">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h4>นภา รักษ์</h4>
                        <p class="position">หัวหน้าฝ่ายดูแลลูกค้า</p>
                        <p>ผู้ดูแลให้บริการและสนับสนุนผู้ใช้งาน</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="cta-section">
        <div class="container">
            <h2>พร้อมที่จะเริ่มต้นกับเราหรือยัง?</h2>
            <p>เข้าร่วมกับเราวันนี้ เพื่อประสบการณ์การเรียนรู้ที่ดีกว่า</p>
            <button class="btn btn-cta">
                <i class="bi bi-rocket-takeoff-fill me-2"></i>เริ่มต้นใช้งาน
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll for CTA button
        document.querySelector('.btn-cta').addEventListener('click', function() {
            alert('ขอบคุณที่สนใจ! กรุณาติดต่อเราเพื่อเริ่มต้นใช้งาน');
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.value-card, .team-member, .story-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease-out';
            observer.observe(el);
        });
    </script>
</body>
</html>