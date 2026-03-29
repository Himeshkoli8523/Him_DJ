CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);

CREATE TABLE djs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(100),
    genre VARCHAR(100),
    description TEXT,
    package_includes TEXT,
    price DECIMAL(10,2),
    available BOOLEAN DEFAULT TRUE,
    image VARCHAR(255)
);

INSERT INTO djs (name, city, genre, description, package_includes, price, available, image) VALUES
('DJ Aria Pulse', 'Bangalore', 'EDM, Bollywood', 'High-energy DJ set ideal for weddings and premium private events with crowd-engaging transitions and curated playlists.', '4-hour live set|Pro mixing console|Basic sound check|Custom playlist consult', 18000.00, 1, 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=900&q=80'),
('DJ Neon Vibe', 'Mumbai', 'Tech House, Commercial', 'Club-style performance focused on dancefloor momentum, modern remixes, and smooth genre blending.', '3-hour set|Controller + mixer|MC support for announcements|Venue coordination', 22000.00, 1, 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=900&q=80'),
('DJ Bassline Raja', 'Delhi', 'Punjabi, Hip-Hop', 'Wedding and sangeet specialist delivering high-impact transitions and family-friendly party programming.', '5-hour set|Wireless mic support|Special entry tracks|Pre-event planning call', 26000.00, 1, 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=900&q=80'),
('DJ Aurora Beats', 'Hyderabad', 'House, Deep House', 'Stylish lounge-to-party progression for corporate and premium social events with a polished vibe.', '4-hour set|Ambient + peak-hour blocks|Backup USB library|On-site setup assist', 20000.00, 1, 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=900&q=80'),
('DJ Nightowl', 'Chennai', 'Pop, Retro, EDM', 'Versatile all-age event DJ combining retro favorites with modern chart hits for broad audience appeal.', '4-hour set|Family-friendly edits|Request queue support|Dancefloor warmup segment', 17000.00, 1, 'https://images.unsplash.com/photo-1461783436728-0a9217714694?auto=format&fit=crop&w=900&q=80'),
('DJ Echo Storm', 'Pune', 'Techno, Progressive', 'Underground-inspired set design with deep grooves and long-form transitions for music-first events.', '3-hour set|Extended progressive mix|Custom BPM arc|Audio-level balancing', 24000.00, 1, 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=900&q=80');


CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dj_id INT NOT NULL,
    booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    booked_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    event_type VARCHAR(50) NULL,
    event_date DATE NULL,
    event_time TIME NULL,
    duration_hours INT NULL,
    special_request TEXT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (dj_id) REFERENCES djs(id)
);



CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    rating INT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    subject VARCHAR(255),
    message TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
