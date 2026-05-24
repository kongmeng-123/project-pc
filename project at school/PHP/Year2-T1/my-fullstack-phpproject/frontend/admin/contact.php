<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ติดต่อเรา - Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
            font-family: 'Sarabun', sans-serif;
        }
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .contact-header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        .contact-header h1 {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .contact-header p {
            font-size: 18px;
            opacity: 0.9;
        }
        .contact-card {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .contact-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 40px;
        }
        .contact-info h3 {
            font-size: 28px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .contact-info p {
            margin-bottom: 30px;
            opacity: 0.9;
        }
        .contact-item {
            display: flex;
            align-items: start;
            margin-bottom: 25px;
        }
        .contact-item i {
            font-size: 24px;
            margin-right: 15px;
            margin-top: 5px;
        }
        .contact-item-content h5 {
            font-size: 16px;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .contact-item-content p {
            margin: 0;
            opacity: 0.9;
        }
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .social-links a {
            width: 45px;
            height: 45px;
            background-color: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            transition: all 0.3s;
        }
        .social-links a:hover {
            background-color: white;
            color: #667eea;
            transform: translateY(-3px);
        }
        .contact-form {
            padding: 50px 40px;
        }
        .contact-form h3 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: bold;
        }
        .contact-form .subtitle {
            color: #6c757d;
            margin-bottom: 30px;
        }
        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 40px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .map-container {
            margin-top: 40px;
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .map-container iframe {
            width: 100%;
            height: 400px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="contact-container">
        <!-- Header -->
        <div class="contact-header">
            <h1>ติดต่อเรา</h1>
            <p>เรายินดีที่จะรับฟังความคิดเห็นจากคุณ</p>
        </div>

        <!-- Contact Card -->
        <div class="row g-0 contact-card">
            <!-- Contact Information -->
            <div class="col-lg-5">
                <div class="contact-info h-100">
                    <h3>ข้อมูลติดต่อ</h3>
                    <p>กรอกแบบฟอร์มด้านขาง หรือติดต่อเราผ่านช่องทางด้านล่าง</p>
                    
                    <div class="contact-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <div class="contact-item-content">
                            <h5>ที่อยู่</h5>
                            <p>123 ถนนหลวง เวียงจันทน์<br>สาธารณรัฐประชาธิปไตยประชาชนลาว</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <div class="contact-item-content">
                            <h5>โทรศัพท์</h5>
                            <p>+856 20 1234 5678</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="bi bi-envelope-fill"></i>
                        <div class="contact-item-content">
                            <h5>อีเมล</h5>
                            <p>info@kidsgoals.com</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="bi bi-clock-fill"></i>
                        <div class="contact-item-content">
                            <h5>เวลาทำการ</h5>
                            <p>จันทร์ - ศุกร์: 8:00 - 17:00<br>เสาร์: 9:00 - 15:00</p>
                        </div>
                    </div>

                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-line"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form">
                    <h3>ส่งข้อความถึงเรา</h3>
                    <p class="subtitle">กรอกข้อมูลด้านล่าง แล้วเราจะติดต่อกลับโดยเร็วที่สุด</p>

                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">ชื่อ *</label>
                                <input type="text" class="form-control" id="firstName" placeholder="กรอกชื่อ" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">นามสกุล *</label>
                                <input type="text" class="form-control" id="lastName" placeholder="กรอกนามสกุล" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">อีเมล *</label>
                                <input type="email" class="form-control" id="email" placeholder="example@email.com" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">โทรศัพท์</label>
                                <input type="tel" class="form-control" id="phone" placeholder="020-1234-5678">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">หัวข้อ *</label>
                            <select class="form-select" id="subject" required>
                                <option value="">เลือกหัวข้อ</option>
                                <option value="general">สอบถามข้อมูลทั่วไป</option>
                                <option value="course">สอบถามเกี่ยวกับคอร์สเรียน</option>
                                <option value="payment">ปัญหาการชำระเงิน</option>
                                <option value="support">ขอความช่วยเหลือทางเทคนิค</option>
                                <option value="other">อื่นๆ</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="message" class="form-label">ข้อความ *</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="เขียนข้อความของคุณที่นี่..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-send-fill me-2"></i>ส่งข้อความ
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3746.989378448843!2d102.60999031495474!3d17.97552948793424!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31245d864112ba39%3A0x4e0d5d5f5c5d5d5d!2sVientiane%2C%20Laos!5e0!3m2!1sen!2sth!4v1234567890123!5m2!1sen!2sth" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form submission handler
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('ขอบคุณที่ติดต่อเรา! เราจะติดต่อกลับโดยเร็วที่สุด');
            this.reset();
        });
    </script>
</body>
</html>