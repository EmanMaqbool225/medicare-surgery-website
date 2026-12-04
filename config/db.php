<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'ar';
$DIR  = $LANG === 'en' ? 'ltr' : 'rtl';

function t(string $ar, string $en): string {
    global $LANG;
    return $LANG === 'en' ? $en : $ar;
}

$DB_HOST = 'mysql-eman-pro.alwaysdata.net';
$DB_USER = 'eman-pro';
$DB_PASS = '';
$DB_NAME = 'eman-pro_medicare-surgery_db';

try {
    $pdoRoot = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(150) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            phone VARCHAR(60) DEFAULT '',
            blood_type VARCHAR(10) DEFAULT 'O+',
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS hero_slides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            subtitle_ar TEXT,
            subtitle_en TEXT,
            badge_ar VARCHAR(120) DEFAULT 'رعاية طبية وجراحية متقدمة',
            badge_en VARCHAR(120) DEFAULT 'ADVANCED SURGICAL CARE',
            btn_ar VARCHAR(100) DEFAULT 'احجز استشارة جراحية',
            btn_en VARCHAR(100) DEFAULT 'Book Surgical Consultation',
            button_link VARCHAR(255) DEFAULT 'appointment.php',
            image_path VARCHAR(255) NOT NULL,
            sort_order INT DEFAULT 1,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS departments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            dept_code VARCHAR(30) NOT NULL UNIQUE,
            name_ar VARCHAR(200) NOT NULL,
            name_en VARCHAR(200) NOT NULL,
            category VARCHAR(80) NOT NULL,
            procedures_ar TEXT,
            procedures_en TEXT,
            summary_ar TEXT,
            summary_en TEXT,
            tech_highlight_ar VARCHAR(200),
            tech_highlight_en VARCHAR(200),
            image_url VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS doctors (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name_ar VARCHAR(150) NOT NULL,
            name_en VARCHAR(150) NOT NULL,
            specialty_ar VARCHAR(180) NOT NULL,
            specialty_en VARCHAR(180) NOT NULL,
            credentials_ar VARCHAR(200) NOT NULL,
            credentials_en VARCHAR(200) NOT NULL,
            experience_years INT DEFAULT 15,
            surgeries_count INT DEFAULT 1200,
            rating DECIMAL(2,1) DEFAULT 4.9,
            consultation_fee INT DEFAULT 300,
            avatar_url VARCHAR(255) NOT NULL,
            bio_ar TEXT,
            bio_en TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS medical_articles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            slug VARCHAR(80) NOT NULL UNIQUE,
            category_ar VARCHAR(100) NOT NULL,
            category_en VARCHAR(100) NOT NULL,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            read_minutes INT DEFAULT 5,
            author_name VARCHAR(150) NOT NULL,
            excerpt_ar TEXT,
            excerpt_en TEXT,
            tips_ar TEXT,
            tips_en TEXT,
            image_url VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS appointments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            booking_ref VARCHAR(30) NOT NULL UNIQUE,
            user_id INT NULL,
            patient_name VARCHAR(150) NOT NULL,
            patient_phone VARCHAR(60) NOT NULL,
            department_name VARCHAR(180) NOT NULL,
            doctor_name VARCHAR(180) NOT NULL,
            preferred_date DATE NOT NULL,
            preferred_time VARCHAR(40) NOT NULL,
            visit_type VARCHAR(60) DEFAULT 'Surgical Consultation',
            notes TEXT,
            status ENUM('confirmed', 'completed', 'cancelled') DEFAULT 'confirmed',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB;
    ");

    // Default Admin (admin / admin123)
    if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)")
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Chief Medical Director']);
    }

    // Demo Patient Account (patient@medicare-clinic.org / demo1234)
    $chkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkUser->execute(['patient@medicare-clinic.org']);
    $demoUserId = $chkUser->fetchColumn();
    if (!$demoUserId) {
        $pdo->prepare("INSERT INTO users (full_name, email, phone, blood_type, password_hash) VALUES (?, ?, ?, 'O+', ?)")
            ->execute(['عبدالله السالم — Abdullah Al-Salem', 'patient@medicare-clinic.org', '+966 50 412 8890', password_hash('demo1234', PASSWORD_DEFAULT)]);
        $demoUserId = (int)$pdo->lastInsertId();
    }

    // Seed 10 Auto-Rotating High-Resolution Medical & Surgical Hero Slides (Zero arrows, clean indicators)
    if ((int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn() === 0) {
        $insS = $pdo->prepare("INSERT INTO hero_slides (title_ar, title_en, subtitle_ar, subtitle_en, badge_ar, badge_en, btn_ar, btn_en, button_link, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $slidesSeed = [
            [
                'التميز في الجراحة الدقيقة والرعاية الطبية المتكاملة',
                'Precision Minimally Invasive Surgery & Comprehensive Medical Care',
                'غرف عمليات ذكية مجهزة بأحدث تقنيات المناظير والجراحة الروبوتية بإشراف نخبة من الاستشاريين المعتمدين دولياً.',
                'Smart digital operating suites equipped with robotic-assisted laparoscopy led by board-certified surgical consultants.',
                'مركز الجراحة المتقدمة • JCI معتمد', 'JCI ACCREDITED SURGICAL CENTER',
                'احجز موعد استشارة', 'Book Consultation',
                'appointment.php',
                'https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=1800&q=85',
                1
            ],
            [
                'جراحة القلب والأوعية الدموية والقسطرة التشخيصية',
                'Cardiovascular Surgery & Interventional Catheterization',
                'رعاية قلبية متكاملة على مدار الساعة تشمل جراحة الشرايين التاجية، إصلاح الصمامات، ووحدة العناية المركزة للقلب.',
                '24/7 cardiac care encompassing coronary bypass surgery, valve reconstruction, and dedicated coronary intensive care.',
                'قسم جراحة القلب', 'CARDIAC SURGERY INSTITUTE',
                'استكشف الأقسام الجراحية', 'Explore Departments',
                'departments.php',
                'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1800&q=85',
                2
            ],
            [
                'جراحة العظام والمفاصل والطب الرياضي بالمنظار',
                'Orthopedic Joint Reconstruction & Arthroscopic Sports Medicine',
                'استبدال المفاصل بمساعدة الحاسوب وإعادة تأهيل إصابات الملاعب للعودة السريعة إلى الحركة الطبيعية بدون ألم.',
                'Computer-navigated joint replacement and minimally invasive arthroscopy designed for rapid, pain-free mobility.',
                'مركز العظام والمفاصل', 'ORTHOPEDIC & SPINE CENTER',
                'تعرّف على الاستشاريين', 'Meet Our Surgeons',
                'doctors.php',
                'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1800&q=85',
                3
            ],
            [
                'موسوعة النصائح الطبية والإرشادات قبل وبعد العمليات الجراحية',
                'Evidence-Based Pre-Operative & Post-Surgical Recovery Guides',
                'دليلك الطبي الموثوق للتغذية العلاجية، التئام الجروح، الفحوصات الدورية، والوقاية من الأمراض المزمنة.',
                'Trusted clinical guidance on surgical preparation, wound healing nutrition, preventive screenings, and recovery.',
                'التثقيف الصحي والوقاية', 'CLINICAL ADVICE & GUIDES',
                'اقرأ النصائح الطبية', 'Read Medical Guides',
                'advice.php',
                'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1800&q=85',
                4
            ],
            [
                'جراحة المخ والأعصاب والعمود الفقري بالملاحة المجهرية',
                'Microsurgical Neurosurgery & Spine Navigation Suite',
                'عمليات دقيقة لاستئصال الأورام وعلاج الانزلاق الغضروفي بأقل تدخل جراحي وأعلى معدلات الأمان العصبي.',
                'High-precision microscopic brain and spine procedures utilizing intraoperative neuromonitoring for maximum safety.',
                'جراحة الأعصاب الدقيقة', 'NEUROSURGERY SUITE',
                'احجز تقييم عصبي', 'Schedule Evaluation',
                'appointment.php',
                'https://images.unsplash.com/photo-1581595220892-b0739db3ba8c?auto=format&fit=crop&w=1800&q=85',
                5
            ],
            [
                'التشخيص الإشعاعي والمختبرات الطبية عالية الدقة',
                '3-Tesla MRI, Low-Dose CT & Automated Clinical Diagnostics',
                'نتائج مخبرية وفحوصات تصويرية فورية بدقة متناهية لدعم القرار الجراحي والعلاجي السليم.',
                'Rapid high-resolution diagnostic imaging and automated pathology labs supporting accurate surgical planning.',
                'المختبرات والأشعة', 'DIAGNOSTIC IMAGING',
                'تصفح الخدمات الطبية', 'View Diagnostics',
                'departments.php',
                'https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1800&q=85',
                6
            ],
            [
                'طب وجراحة العيون وتصحيح الإبصار بالليزر',
                'Ophthalmic Microsurgery & Femto-LASIK Vision Correction',
                'جراحات المياه البيضاء والشبكية وتصحيح النظر بأحدث أجهزة الليزر بدون ألم وخلال دقائق معدودة.',
                'Bladeless Femto-LASIK, cataract phacoemulsification, and retinal microsurgery performed with micron precision.',
                'مركز طب العيون', 'OPHTHALMOLOGY CENTER',
                'احجز فحص النظر', 'Book Eye Exam',
                'appointment.php',
                'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1800&q=85',
                7
            ],
            [
                'وحدة العناية المركزة والطوارئ الجراحية 24/7',
                '24/7 Trauma Emergency & Surgical Intensive Care Unit',
                'فريق طبي متكامل جاهز على مدار الساعة للتعامل الفوري مع الحالات الحرجة والعمليات الطارئة.',
                'Round-the-clock multidisciplinary trauma surgeons and critical care specialists ready for immediate intervention.',
                'طوارئ على مدار الساعة', '24/7 CRITICAL CARE',
                'تواصل مع المركز', 'Contact Center',
                'appointment.php',
                'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1800&q=85',
                8
            ],
            [
                'الجراحة العامة وجراحة المناظير المتقدمة',
                'General & Advanced Laparoscopic Minimally Invasive Surgery',
                'استئصال المرارة والفتق وجراحات الجهاز الهضمي عبر فتحات مجهرية تضمن خروج المريض في نفس اليوم.',
                'Keyhole laparoscopic gallbladder, hernia, and gastrointestinal procedures enabling same-day discharge.',
                'جراحة المناظير', 'LAPAROSCOPIC SURGERY',
                'استكشف القسم', 'Explore Department',
                'departments.php',
                'https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1800&q=85',
                9
            ],
            [
                'بوابة المرضى الرقمية ومتابعة الملف الطبي والمواعيد',
                'Digital Patient Portal & Seamless Appointment Management',
                'احجز موعدك، راجع توصيات طبيبك الجراح، وتابع خطة التعافي خطوة بخطوة بكل سهولة وأمان.',
                'Schedule consultations, access pre-op checklists, and track your surgical recovery milestones seamlessly.',
                'رعاية متمحورة حول المريض', 'PATIENT-FIRST CARE',
                'دخول بوابة المريض Demo', 'Launch Patient Demo',
                'login.php?demo=1',
                'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1800&q=85',
                10
            ]
        ];
        foreach ($slidesSeed as $sl) {
            $insS->execute($sl);
        }
    }

    // Seed 8 Comprehensive Medical & Surgical Departments
    if ((int)$pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn() === 0) {
        $insD = $pdo->prepare("INSERT INTO departments (dept_code, name_ar, name_en, category, procedures_ar, procedures_en, summary_ar, summary_en, tech_highlight_ar, tech_highlight_en, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $depts = [
            [
                'SURG-GEN', 'قسم الجراحة العامة والمناظير', 'General & Laparoscopic Surgery', 'Surgery',
                'استئصال المرارة بالمنظار • إصلاح الفتق الإربي والجداري • جراحات الغدة الدرقية • جراحات الجهاز الهضمي',
                'Laparoscopic Cholecystectomy • Inguinal & Ventral Hernia Repair • Thyroid Surgery • GI Oncology',
                'يقدم القسم أحدث تقنيات الجراحة طفيفة التوغل التي تقلل الألم بعد العملية وتسرّع عودة المريض لحياته الطبيعية خلال أيام.',
                'Delivering minimally invasive keyhole surgical techniques that minimize post-operative discomfort and accelerate recovery.',
                'منظار جراحي رباعي الأبعاد 4K UHD', '4K Ultra-HD 3D Laparoscopy',
                'https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'SURG-CRD', 'مركز جراحة القلب والأوعية الدموية', 'Cardiovascular & Thoracic Surgery', 'Surgery',
                'جراحة مجازة الشريان التاجي • إصلاح واستبدال صمامات القلب • القسطرة القلبية التداخلية • علاج دوالي الأوردة بالليزر',
                'Coronary Artery Bypass (CABG) • Heart Valve Repair • Interventional Catheterization • Endovenous Laser',
                'رعاية قلبية متكاملة تجمع بين الخبرة الجراحية العالمية وأحدث غرف القسطرة الهجينة ووحدات العناية القلبية الفائقة.',
                'Comprehensive cardiac care uniting world-class surgical expertise with hybrid catheterization suites and cardiac ICU.',
                'غرفة عمليات قلبية هجينة (Hybrid OR)', 'Hybrid Cardiac Operating Suite',
                'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'SURG-ORT', 'قسم جراحة العظام والمفاصل والعمود الفقري', 'Orthopedics, Joints & Spine Surgery', 'Surgery',
                'استبدال مفصل الركبة والورك • منظار الكتف والرباط الصليبي • جراحة العمود الفقري بالمنظار • علاج الكسور المعقدة',
                'Total Knee & Hip Arthroplasty • ACL & Shoulder Arthroscopy • Endoscopic Spine Surgery • Trauma Reconstruction',
                'حلول جراحية وتأهيلية متكاملة لاستعادة الحركة الطبيعية وعلاج خشونة المفاصل وإصابات الرياضيين بأعلى دقة.',
                'Integrated surgical and rehabilitation solutions restoring natural mobility and treating joint degeneration and sports injuries.',
                'الملاحة الجراحية الرقمية للمفاصل', 'Computer-Assisted Joint Navigation',
                'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'SURG-NEU', 'قسم جراحة المخ والأعصاب الدقيقة', 'Microsurgical Neurosurgery', 'Surgery',
                'استئصال أورام الدماغ بالملاحة العصبية • علاج الانزلاق الغضروفي العنقي والقطني • جراحة الأعصاب الطرفية',
                'Neuronavigation Tumor Resection • Cervical & Lumbar Disc Microsurgery • Peripheral Nerve Decompression',
                'تُجرى العمليات تحت المجهر الجراحي الرقمي مع مراقبة مستمرة لوظائف الأعصاب لضمان أعلى مستويات الأمان.',
                'Procedures performed under digital surgical microscopes with continuous intraoperative neuromonitoring.',
                'المجهر الجراحي العصبي الرقمي', 'Digital Neurosurgical Microscope',
                'https://images.unsplash.com/photo-1581595220892-b0739db3ba8c?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'MED-INT', 'قسم الطب الباطني والغدد الصماء والسكري', 'Internal Medicine & Endocrinology', 'Medicine',
                'علاج السكري واضطرابات الغدة الدرقية • ارتفاع ضغط الدم والكوليسترول • أمراض الجهاز الهضمي والكبد • الفحص الشامل',
                'Diabetes & Thyroid Management • Hypertension & Lipid Care • Hepatology & GI • Executive Health Checkups',
                'خطط علاجية ووقائية مخصصة لكل مريض للتحكم في الأمراض المزمنة وتحسين جودة الحياة على المدى الطويل.',
                'Personalized preventive and therapeutic care plans to manage chronic conditions and optimize long-term wellness.',
                'مراقبة الجلوكوز والقلب الرقمية', 'Continuous Digital Biomarker Tracking',
                'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'SURG-OPH', 'مركز طب وجراحة العيون والليزك', 'Ophthalmology & Laser Vision Center', 'Surgery',
                'تصحيح الإبصار بالفيمتو ليزك • إزالة المياه البيضاء بالموجات فوق الصوتية • جراحة الشبكية والجسم الزجاجي',
                'Femto-LASIK Vision Correction • Phacoemulsification Cataract Surgery • Vitreoretinal Microsurgery',
                'استعادة حدة الإبصار بأحدث تقنيات الليزر بدون شفرات جراحية مع فحص قرنية ثلاثي الأبعاد قبل العملية.',
                'Restoring crystal-clear vision using bladeless laser systems and 3D corneal topography mapping.',
                'ليزر الفيمتو ثانية عالي الدقة', 'Ultra-Fast Femtosecond Laser',
                'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'MED-RAD', 'مركز الأشعة التشخيصية والرنين المغناطيسي', 'Diagnostic Radiology & 3T MRI', 'Diagnostics',
                'الرنين المغناطيسي 3 تسلا • الأشعة المقطعية منخفضة الإشعاع • الموجات فوق الصوتية الرباعية • تصوير الأوعية',
                '3-Tesla MRI Scans • Low-Dose Multi-Slice CT • 4D Doppler Ultrasound • CT Angiography',
                'تصوير تشخيصي فائق الوضوح يتيح للأطباء والجراحين رؤية أدق التفاصيل التشريحية قبل التدخل العلاجي.',
                'Ultra-high-resolution diagnostic imaging enabling clinicians to visualize fine anatomical structures accurately.',
                'جهاز رنين مغناطيسي 3 تسلا صامت', 'Silent 3-Tesla Wide-Bore MRI',
                'https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'SURG-ENT', 'قسم جراحة الأنف والأذن والحنجرة', 'ENT & Head-Neck Microsurgery', 'Surgery',
                'جراحة الجيوب الأنفية بالمنظار • تجميل الحاجز الأنفي الوظيفي • زراعة القوقعة • جراحات الأحبال الصوتية',
                'Functional Endoscopic Sinus Surgery • Septoplasty • Cochlear Implantation • Laryngeal Microsurgery',
                'علاج مشاكل التنفس والسمع والجيوب الأنفية المزمنة بأحدث المناظير الدقيقة وبدون حشوات مؤلمة.',
                'Treating chronic sinus, breathing, and hearing disorders using micro-endoscopic instruments.',
                'مناظير الجيوب الأنفية عالية الدقة', 'HD Endoscopic Sinus Navigation',
                'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1000&q=85'
            ]
        ];
        foreach ($depts as $d) {
            $insD->execute($d);
        }
    }

    // Seed 6 Senior Surgeons & Medical Consultants
    if ((int)$pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn() === 0) {
        $insDoc = $pdo->prepare("INSERT INTO doctors (name_ar, name_en, specialty_ar, specialty_en, credentials_ar, credentials_en, experience_years, surgeries_count, rating, consultation_fee, avatar_url, bio_ar, bio_en) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $docs = [
            [
                'أ.د. طارق المنصوري', 'Prof. Dr. Tariq Al-Mansouri',
                'استشاري الجراحة العامة وجراحة المناظير المتقدمة', 'Consultant General & Laparoscopic Surgeon',
                'الزمالة البريطانية في الجراحة (FRCS) — لندن', 'Fellow of the Royal College of Surgeons (FRCS), London',
                22, 3400, 4.9, 350,
                'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=700&q=85',
                'خبرة تمتد لأكثر من 22 عاماً في جراحات الجهاز الهضمي والغدد الصماء والفتق بالمنظار بأقل تدخل جراحي.',
                'Over 22 years of surgical excellence specializing in minimally invasive gastrointestinal, thyroid, and hernia procedures.'
            ],
            [
                'د. سلمى الهاشمي', 'Dr. Salma Al-Hashimi',
                'استشارية جراحة القلب والأوعية الدموية', 'Consultant Cardiovascular Surgeon',
                'البورد الأوروبي في جراحة القلب — زيورخ', 'European Board of Cardiothoracic Surgery, Zurich',
                18, 1950, 5.0, 400,
                'https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&w=700&q=85',
                'متخصصة في جراحات ترميم صمامات القلب والشرايين التاجية والقسطرة الهجينة الدقيقة.',
                'Specializing in minimally invasive heart valve reconstruction, coronary bypass, and hybrid cardiac interventions.'
            ],
            [
                'د. خالد الدوسري', 'Dr. Khalid Al-Dosari',
                'استشاري جراحة العظام والمفاصل الصناعية والطب الرياضي', 'Consultant Orthopedic & Joint Replacement Surgeon',
                'الزمالة الكندية في جراحة المفاصل — تورونتو', 'Canadian Fellowship in Arthroplasty & Sports Medicine, Toronto',
                16, 2600, 4.9, 320,
                'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=700&q=85',
                'رائد في عمليات استبدال مفصل الركبة والورك بالملاحة الحاسوبية وإصلاح الرباط الصليبي بالمنظار.',
                'Pioneer in computer-navigated knee and hip replacement and arthroscopic sports ligament reconstruction.'
            ],
            [
                'د. نادية الشامسي', 'Dr. Nadia Al-Shamsi',
                'استشارية الطب الباطني والغدد الصماء والسكري', 'Consultant Internal Medicine & Endocrinology',
                'البورد الأمريكي في الطب الباطني والغدد الصماء', 'American Board of Internal Medicine & Endocrinology',
                15, 4800, 4.9, 280,
                'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=700&q=85',
                'متخصصة في تقييم المرضى قبل العمليات الجراحية، ضبط السكري وضغط الدم، وبرامج الطب الوقائي.',
                'Expert in pre-operative medical optimization, diabetes and thyroid disorders, and preventive longevity medicine.'
            ],
            [
                'د. عمر الزهراني', 'Dr. Omar Al-Zahrani',
                'استشاري جراحة المخ والأعصاب والعمود الفقري', 'Consultant Neurosurgeon & Spine Specialist',
                'الزمالة الألمانية في الجراحة المجهرية للأعصاب — ميونخ', 'German Fellowship in Microsurgical Neurosurgery, Munich',
                19, 1780, 4.9, 380,
                'https://images.unsplash.com/photo-1537368910025-700350fe46c2?auto=format&fit=crop&w=700&q=85',
                'متخصص في جراحات العمود الفقري بالمنظار واستئصال أورام الدماغ باستخدام الملاحة العصبية.',
                'Dedicated to endoscopic spine procedures and neuronavigation-guided cranial microsurgery.'
            ],
            [
                'د. ليلى القحطاني', 'Dr. Layla Al-Qahtani',
                'استشارية طب وجراحة العيون وتصحيح الإبصار', 'Consultant Ophthalmic & Laser Surgeon',
                'الزمالة البريطانية في طب وجراحة العيون (FRCOphth)', 'Fellow of the Royal College of Ophthalmologists (FRCOphth)',
                14, 5200, 5.0, 290,
                'https://images.unsplash.com/photo-1651008376811-b90baee60c1f?auto=format&fit=crop&w=700&q=85',
                'متخصصة في تصحيح النظر بالفيمتو ليزك، زراعة العدسات الذكية، وعلاج اعتلال الشبكية السكري.',
                'Specializing in Femto-LASIK refractive surgery, premium intraocular lens implants, and diabetic retinal care.'
            ]
        ];
        foreach ($docs as $doc) {
            $insDoc->execute($doc);
        }
    }

    // Seed 6 Comprehensive Medical & Surgical Advice Articles (Rich Clinical Tips!)
    if ((int)$pdo->query("SELECT COUNT(*) FROM medical_articles")->fetchColumn() === 0) {
        $insArt = $pdo->prepare("INSERT INTO medical_articles (slug, category_ar, category_en, title_ar, title_en, read_minutes, author_name, excerpt_ar, excerpt_en, tips_ar, tips_en, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $articles = [
            [
                'pre-surgery-checklist',
                'التحضير للعمليات الجراحية', 'Pre-Operative Preparation',
                'الدليل الطبي الشامل للاستعداد الآمن قبل أي عملية جراحية',
                'Complete Clinical Checklist for Safe Pre-Operative Preparation',
                6, 'Prof. Dr. Tariq Al-Mansouri',
                'خطوات طبية أساسية يجب اتباعها قبل موعد الجراحة بـ 7 أيام لضمان استقرار المؤشرات الحيوية وسرعة التعافي.',
                'Essential medical steps to follow 7 days prior to surgery to stabilize vital signs and accelerate post-op recovery.',
                "1. الصيام عن الطعام الصلب لمدة 8 ساعات وعن السوائل الصافية لمدة ساعتين قبل التخدير حسب تعليمات طبيب التخدير.\n2. إبلاغ الجراح بجميع الأدوية المميعة للدم (مثل الأسبرين) أو المكملات العشبية قبل أسبوع من العملية.\n3. إحضار كافة الفحوصات المخبرية وصور الأشعة الحديثة وبطاقة الهوية والتأمين الطبي.\n4. التوقف التام عن التدخين قبل الجراحة بأسبوعين على الأقل لتحسين تروية الأنسجة والتئام الجرح.\n5. ارتداء ملابس قطنية فضفاضة ومريحة وترك المجوهرات والساعات في المنزل.",
                "1. Fast from solid foods for 8 hours and clear liquids for 2 hours prior to anesthesia as instructed.\n2. Inform your surgeon about all blood thinners, aspirin, or herbal supplements at least 7 days in advance.\n3. Bring recent laboratory reports, imaging scans, and identification documents on admission day.\n4. Refrain from smoking for at least 2 weeks before surgery to optimize tissue oxygenation and wound healing.\n5. Wear loose, comfortable cotton clothing and leave valuables at home.",
                'https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'post-op-nutrition-healing',
                'التغذية والتعافي بعد الجراحة', 'Post-Surgical Recovery',
                'أهم 6 نصائح غذائية وطبية لتسريع التئام الجروح بعد العمليات',
                '6 Evidence-Based Nutritional & Wound-Care Tips After Surgery',
                5, 'Dr. Nadia Al-Shamsi',
                'كيف يساعد البروتين، فيتامين C، والزنك، والحركة المبكرة في بناء الأنسجة ومنع المضاعفات بعد الجراحة.',
                'How lean protein, vitamin C, zinc, and early mobilization rebuild tissue and prevent post-surgical complications.',
                "1. التركيز على البروتينات عالية الجودة (السمك، الدجاج، البيض، البقوليات) لأنها حجر الأساس لبناء الأنسجة الجديدة.\n2. تناول الأطعمة الغنية بفيتامين C والزنك (البرتقال، الفلفل الرومي، المكسرات) لتحفيز إنتاج الكولاجين.\n3. شرب 8 إلى 10 أكواب من الماء يومياً لتنشيط الدورة الدموية وتجنب الإمساك الناتج عن المسكنات.\n4. المشي الخفيف داخل الغرفة منذ اليوم الأول (بعد موافقة الجراح) للوقاية من الجلطات الوريدية.\n5. الحفاظ على جفاف ونظافة ضماد الجرح ومراجعة الطبيب فوراً عند ملاحظة أي احمرار أو ارتفاع في الحرارة.",
                "1. Prioritize lean proteins (fish, poultry, eggs, legumes) as essential building blocks for tissue regeneration.\n2. Include Vitamin C and Zinc-rich foods (citrus, bell peppers, nuts) to stimulate collagen synthesis.\n3. Drink 8–10 glasses of water daily to support circulation and prevent medication-induced constipation.\n4. Begin gentle short walks on day one (once cleared by your surgeon) to prevent deep vein thrombosis.\n5. Keep surgical dressings clean and dry, and contact your care team immediately if fever or redness occurs.",
                'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'heart-health-prevention',
                'صحة القلب والشرايين', 'Cardiovascular Wellness',
                'كيف تحمي قلبك وشرايينك من التصلب؟ 5 عادات يومية يوصي بها أطباء القلب',
                'Protecting Your Heart: 5 Daily Habits Recommended by Cardiac Surgeons',
                7, 'Dr. Salma Al-Hashimi',
                'إرشادات عملية للوقاية من ارتفاع ضغط الدم وتصلب الشرايين والحفاظ على كفاءة عضلة القلب في جميع الأعمار.',
                'Practical clinical strategies to prevent hypertension, arterial plaque buildup, and maintain lifelong cardiac strength.',
                "1. ممارسة المشي السريع أو السباحة لمدة 150 دقيقة أسبوعياً لتقوية عضلة القلب وتحسين مرونة الأوعية الدموية.\n2. تقليل الصوديوم والدهون المتحولة واستبدالها بزيت الزيتون البكر والمكسرات النيئة وأحماض أوميغا-3.\n3. إجراء فحص دوري لضغط الدم ومستوى الكوليسترول الضار (LDL) والسكر التراكمي مرة كل 6 أشهر.\n4. الحصول على 7 إلى 8 ساعات من النوم العميق ليلاً لتنظيم هرمونات التوتر وضغط الدم.\n5. عدم إهمال أي ألم ضاغط في الصدر أو ضيق تنفس أثناء المجهود ومراجعة استشاري القلب فوراً.",
                "1. Engage in 150 minutes of brisk walking or swimming weekly to strengthen myocardium and vascular elasticity.\n2. Replace trans fats and excess sodium with extra-virgin olive oil, raw nuts, and Omega-3 fatty acids.\n3. Monitor blood pressure, LDL cholesterol, and HbA1c levels every 6 months.\n4. Maintain 7–8 hours of restorative sleep nightly to regulate cortisol and arterial pressure.\n5. Never ignore exertional chest tightness or shortness of breath—seek immediate cardiac evaluation.",
                'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'spine-joint-protection',
                'صحة العظام والعمود الفقري', 'Orthopedic & Spine Care',
                'الوقاية من آلام أسفل الظهر والانزلاق الغضروفي أثناء العمل المكتبي',
                'Preventing Lower Back Pain & Disc Herniation During Desk Work',
                5, 'Dr. Khalid Al-Dosari',
                'نصائح هندسية وطبية لحماية فقرات الرقبة والظهر والمفاصل من الإجهاد المزمن وتقوية العضلات الداعمة.',
                'Ergonomic and orthopedic techniques to protect cervical and lumbar discs from chronic strain.',
                "1. ضبط ارتفاع شاشة الحاسوب لتكون في مستوى النظر مباشرة لتجنب انحناء الفقرات العنقية.\n2. تطبيق قاعدة 30-30: الوقوف والتمدد لمدة دقيقتين كل 30 دقيقة من الجلوس المتواصل.\n3. تقوية عضلات البطن وأسفل الظهر (Core Muscles) لتخفيف الضغط الميكانيكي عن الغضاريف.\n4. تجنب رفع الأوزان الثقيلة مع انحناء الظهر، والاعتماد دائماً على ثني الركبتين.\n5. الحفاظ على مستوى فيتامين D والكالسيوم ضمن المعدلات الطبيعية لحماية كثافة العظام.",
                "1. Position your computer monitor at eye level to prevent forward head posture and cervical strain.\n2. Follow the 30-2 rule: stand and stretch for 2 minutes after every 30 minutes of seated work.\n3. Strengthen core abdominal and lumbar muscles to offload mechanical pressure from spinal discs.\n4. Lift heavy objects by bending your knees rather than flexing your lower spine.\n5. Maintain optimal Vitamin D and calcium levels to preserve bone mineral density.",
                'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'laparoscopic-vs-open-surgery',
                'تقنيات الجراحة الحديثة', 'Minimally Invasive Surgery',
                'الفرق بين جراحة المناظير والجراحة التقليدية: متى نختار المنظار؟',
                'Laparoscopic vs. Open Surgery: Benefits of Keyhole Procedures',
                6, 'Prof. Dr. Tariq Al-Mansouri',
                'تعرف على مزايا جراحة المناظير الحديثة من حيث تقليل الندبات الجراحية، قصر فترة الإقامة بالمستشفى، ودقة الرؤية.',
                'Understand how 4K laparoscopic surgery reduces scarring, shortens hospital stays, and enhances surgical precision.',
                "1. تعتمد جراحة المناظير على فتحات صغيرة لا تتجاوز 0.5 إلى 1 سم بدلاً من الشق الجراحي الكبير.\n2. توفر الكاميرات عالية الدقة تكبيراً يصل إلى 15 ضعفاً مما يمنح الجراح رؤية أوضح للأنسجة والأوعية الدقيقة.\n3. ينخفض فقدان الدم ومعدل التهاب الجروح بشكل كبير مقارنة بالجراحة التقليدية.\n4. يتمكن معظم المرضى من مغادرة المستشفى خلال 24 ساعة والعودة للعمل خلال أسبوع واحد.",
                "1. Laparoscopic surgery utilizes tiny 5–10 mm keyhole incisions rather than large open incisions.\n2. High-definition optical cameras provide up to 15x magnification of delicate tissues and vessels.\n3. Intraoperative blood loss and surgical site infection rates are substantially lower.\n4. Most patients discharge within 24 hours and return to normal daily routines within a week.",
                'https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'digital-eye-strain-care',
                'صحة العيون والإبصار', 'Ophthalmic Care',
                'حماية العين من إجهاد الشاشات الرقمية وجفاف القرنية',
                'Protecting Your Eyes from Digital Screen Fatigue & Dry Eye Syndrome',
                4, 'Dr. Layla Al-Qahtani',
                'إرشادات أطباء العيون للحفاظ على رطوبة القرنية وتجنب الصداع البصري الناتج عن استخدام الهواتف والحواسيب.',
                'Clinical advice from ophthalmic surgeons to prevent corneal dryness and digital eye strain.',
                "1. اتباع قاعدة 20-20-20: كل 20 دقيقة انظر إلى جسم يبعد 20 قدماً لمدة 20 ثانية لإراحة عضلات العين.\n2. استخدام قطرات الترطيب الخالية من المواد الحافظة عند العمل لفترات طويلة في أماكن مكيفة.\n3. عدم فرك العينين مطلقاً لتجنب إضعاف القرنية، وإجراء فحص قاع العين السنوي خاصة لمرضى السكري.",
                "1. Practice the 20-20-20 rule: every 20 minutes, look at an object 20 feet away for 20 seconds.\n2. Use preservative-free lubricating eye drops during prolonged screen work in air-conditioned rooms.\n3. Avoid rubbing your eyes to protect corneal integrity, and schedule annual retinal exams.",
                'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1100&q=85'
            ]
        ];
        foreach ($articles as $art) {
            $insArt->execute($art);
        }
    }

    // Seed Sample Appointment for Demo Patient
    if ((int)$pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn() === 0) {
        $tomorrow = date('Y-m-d', strtotime('+2 days'));
        $pdo->prepare("INSERT INTO appointments (booking_ref, user_id, patient_name, patient_phone, department_name, doctor_name, preferred_date, preferred_time, visit_type, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute(['MED-4012', $demoUserId, 'عبدالله السالم', '+966 50 412 8890', 'قسم الجراحة العامة والمناظير', 'أ.د. طارق المنصوري', $tomorrow, '10:30 AM', 'استشارة جراحية — Surgical Consultation', 'مراجعة نتائج الأشعة الصوتية قبل تحديد موعد المنظار', 'confirmed']);
    }

    $defaults = [
        'site_name' => 'MediCare Surgical & Medical Center',
        'slider_interval_ms' => '4500'
    ];
    $setStmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setStmt->execute([$k, $v]);
    }

} catch (PDOException $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}

function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? (string)$val : $default;
}
