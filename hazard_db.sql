-- 1. Create Database and Select it
CREATE DATABASE IF NOT EXISTS hazard_tracker;
USE hazard_tracker;

-- 2. Create Table Structure
CREATE TABLE IF NOT EXISTS hazards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location_name VARCHAR(255) NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    hazard_type ENUM('landslide', 'flood', 'road_closure', 'other') NOT NULL,
    reporter_name VARCHAR(100) NOT NULL,
    report_date DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Insert Sample Data (Kedah & Perlis Regions)

-- === RECENT HAZARDS (Will appear in JSON API / Last 36 Hours) ===

INSERT INTO hazards (location_name, latitude, longitude, hazard_type, reporter_name, report_date) VALUES 
('Jalan Kangar-Alor Setar (Near Ayer Hitam)', 6.310000, 100.260000, 'flood', 'Ahmad Faizal', NOW() - INTERVAL 2 HOUR),
('Gurun, Kedah (Kaki Gunung Jerai)', 5.816000, 100.470000, 'landslide', 'Siti Sarah', NOW() - INTERVAL 5 HOUR),
('Taman Sri Wang, Sungai Petani', 5.630000, 100.500000, 'flood', 'R. Muthu', NOW() - INTERVAL 8 HOUR),
('Wang Kelian Viewpoint, Perlis', 6.660000, 100.180000, 'landslide', 'Tourist Info Ctr', NOW() - INTERVAL 12 HOUR),
('Jalan Tun Abdul Razak, Alor Setar', 6.120000, 100.370000, 'road_closure', 'Traffic Police HQ', NOW() - INTERVAL 15 HOUR),
('Kuala Perlis Ferry Terminal', 6.400000, 100.130000, 'other', 'Marine Dept', NOW() - INTERVAL 20 HOUR),
('Changlun Highway (Near UUM)', 6.450000, 100.430000, 'road_closure', 'PLUS Ronda', NOW() - INTERVAL 25 HOUR),
('Padang Besar Market Area', 6.660000, 100.320000, 'flood', 'Local Merchant', NOW() - INTERVAL 30 HOUR),
('Tasik Melati, Perlis', 6.480000, 100.210000, 'other', 'Park Ranger', NOW() - INTERVAL 34 HOUR);

-- === OLDER HAZARDS (Will NOT appear in JSON API / Older than 36 Hours) ===

INSERT INTO hazards (location_name, latitude, longitude, hazard_type, reporter_name, report_date) VALUES 
('Jalan Baling-Pengkalan Hulu', 5.670000, 100.950000, 'landslide', 'JKR Baling', NOW() - INTERVAL 2 DAY),
('Pekan Rabu, Alor Setar', 6.118000, 100.365000, 'flood', 'City Council', NOW() - INTERVAL 3 DAY),
('Arau Royal Station', 6.430000, 100.270000, 'road_closure', 'KTM Berhad', NOW() - INTERVAL 5 DAY),
('Jalan Pantai Cenang, Langkawi', 6.290000, 99.730000, 'flood', 'Hotel Assn', NOW() - INTERVAL 1 WEEK),
('Bukit Kayu Hitam Checkpoint', 6.510000, 100.410000, 'other', 'Customs Officer', NOW() - INTERVAL 10 DAY),
('Chuping Sugarcane Plantation', 6.550000, 100.300000, 'road_closure', 'Farm Manager', NOW() - INTERVAL 2 WEEK),
('Jitra Main Road', 6.260000, 100.420000, 'flood', 'Civil Defense', NOW() - INTERVAL 1 MONTH),
('Sik, Kedah (Jalan Weng)', 5.820000, 100.750000, 'landslide', 'Villager', NOW() - INTERVAL 1 MONTH),
('Timah Tasoh Dam, Perlis', 6.580000, 100.230000, 'flood', 'Drainage Dept', NOW() - INTERVAL 2 MONTH),
('Kulim Hi-Tech Park', 5.430000, 100.580000, 'road_closure', 'Security', NOW() - INTERVAL 3 MONTH),
('Yan Kechil, Kedah', 5.850000, 100.380000, 'landslide', 'Eco Park Staff', NOW() - INTERVAL 4 MONTH);