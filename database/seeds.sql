-- Kocluk Platformu - Test Data Seeds
-- Run after schema.sql

USE coaching_platform;

-- Admin user (password: admin123)
INSERT INTO users (email, password_hash, name, role, is_active, is_premium) VALUES
('admin@kocluk.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'admin', TRUE, TRUE);

-- Sample students (password: password)
INSERT INTO users (email, password_hash, name, role, is_active, is_premium) VALUES
('ali@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ali Yilmaz', 'ogrenci', TRUE, FALSE),
('ayse@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ayse Demir', 'ogrenci', TRUE, TRUE);

-- Sample coaches (password: password)
INSERT INTO users (email, password_hash, name, role, is_active, is_premium) VALUES
('mehmet@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mehmet Koc', 'koc', TRUE, TRUE),
('fatma@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fatma Ogretmen', 'koc', TRUE, TRUE);

-- Student profiles
INSERT INTO student_profiles (user_id, school_name, grade, target_department, strengths, weaknesses, study_preferences) VALUES
(2, 'Ankara Fen Lisesi', 11, 'Bilgisayar Muhendisligi', 'Matematik, Fizik', 'Turkce, Tarih', '{"daily_hours": 4, "preferred_time": "evening"}'),
(3, 'Istanbul Anadolu Lisesi', 12, 'Tip', 'Biyoloji, Kimya', 'Matematik', '{"daily_hours": 6, "preferred_time": "morning"}');

-- Coach profiles
INSERT INTO coach_profiles (user_id, bio, expertise, hourly_rate, is_approved, rating, total_sessions) VALUES
(4, 'Istanbul Universitesi Matematik bolumu mezunuyum. 5 yildir YKS ogrencilerine kocluk yapiyorum.', 'Matematik, TYT, AYT Matematik, Geometri', 200.00, TRUE, 4.8, 150),
(5, 'Hacettepe Universitesi Biyoloji bolumu mezunuyum. Fen bilimleri alaninda uzmanim.', 'Biyoloji, Kimya, AYT Fen', 180.00, TRUE, 4.5, 95);

-- Coach availability
INSERT INTO coach_availability (coach_id, day_of_week, start_time, end_time) VALUES
(4, 1, '14:00', '20:00'),
(4, 2, '14:00', '20:00'),
(4, 3, '14:00', '20:00'),
(4, 4, '14:00', '20:00'),
(4, 5, '14:00', '20:00'),
(4, 6, '10:00', '18:00'),
(5, 1, '09:00', '15:00'),
(5, 3, '09:00', '15:00'),
(5, 5, '09:00', '15:00'),
(5, 6, '10:00', '16:00');

-- Sample study plan
INSERT INTO study_plans (student_id, title, plan_data, start_date, end_date, ai_generated) VALUES
(2, 'Haftalik Matematik Plani', '{"focus": "TYT Matematik"}', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), FALSE);

INSERT INTO study_plan_tasks (plan_id, title, description, due_date, is_completed, sort_order) VALUES
(1, 'Temel sayi kavramlari tekrar', 'Dogal sayilar, tam sayilar, rasyonel sayilar', CURDATE(), TRUE, 0),
(1, 'Carpanlar ve katlar', 'EBOB-EKOK problemleri cozmek', DATE_ADD(CURDATE(), INTERVAL 1 DAY), TRUE, 1),
(1, 'Oranli orantili problemler', '20 problem cozmek', DATE_ADD(CURDATE(), INTERVAL 2 DAY), FALSE, 2),
(1, 'Denklem sistemleri', 'Birinci derece denklemler', DATE_ADD(CURDATE(), INTERVAL 3 DAY), FALSE, 3),
(1, 'Esitsizlikler', 'Birinci derece esitsizlikler', DATE_ADD(CURDATE(), INTERVAL 4 DAY), FALSE, 4),
(1, 'Fonksiyon kavramlari', 'Tanim ve deger kumesi', DATE_ADD(CURDATE(), INTERVAL 5 DAY), FALSE, 5),
(1, 'Genel tekrar ve test', 'Haftalik konu testi cozmek', DATE_ADD(CURDATE(), INTERVAL 6 DAY), FALSE, 6);
