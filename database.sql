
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
