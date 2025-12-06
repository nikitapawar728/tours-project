-- Modern Travel Booking Platform Database
-- Run this in phpMyAdmin to set up the complete database

CREATE DATABASE IF NOT EXISTS tours CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tours;

-- Users Table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  role ENUM('user', 'admin') DEFAULT 'user',
  profile_image VARCHAR(500),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email (email),
  INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tour Packages Table
CREATE TABLE packages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(250) UNIQUE,
  destination VARCHAR(150) NOT NULL,
  category ENUM('honeymoon', 'adventure', 'family', 'luxury', 'budget', 'international', 'domestic') DEFAULT 'domestic',
  price DECIMAL(10,2) NOT NULL,
  original_price DECIMAL(10,2),
  duration_days INT NOT NULL,
  duration_nights INT NOT NULL,
  rating DECIMAL(3,1) DEFAULT 4.5,
  total_reviews INT DEFAULT 0,
  featured_image VARCHAR(500),
  gallery_images TEXT,
  short_description TEXT,
  detailed_description TEXT,
  inclusions TEXT,
  exclusions TEXT,
  itinerary TEXT,
  max_people INT DEFAULT 20,
  available_seats INT DEFAULT 20,
  status ENUM('active', 'inactive') DEFAULT 'active',
  views INT DEFAULT 0,
  featured BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_destination (destination),
  INDEX idx_category (category),
  INDEX idx_status (status),
  INDEX idx_featured (featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bookings Table
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_reference VARCHAR(50) UNIQUE,
  user_id INT NOT NULL,
  package_id INT NOT NULL,
  travelers INT DEFAULT 1,
  total_amount DECIMAL(10,2) NOT NULL,
  payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
  booking_status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
  travel_date DATE,
  payment_method VARCHAR(50),
  payment_id VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
  INDEX idx_user (user_id),
  INDEX idx_package (package_id),
  INDEX idx_status (booking_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reviews Table
CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  package_id INT NOT NULL,
  rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
  title VARCHAR(200),
  comment TEXT,
  status ENUM('pending', 'approved') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
  INDEX idx_package (package_id),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Wishlist Table
CREATE TABLE wishlist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  package_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
  UNIQUE KEY unique_wishlist (user_id, package_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Custom Trip Inquiries
CREATE TABLE custom_trips (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  destination VARCHAR(200) NOT NULL,
  travel_date DATE,
  duration_days INT,
  travelers INT,
  budget VARCHAR(50),
  message TEXT,
  status ENUM('new', 'contacted', 'quoted', 'converted') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Admin User (email: admin@travelbooking.com, password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@travelbooking.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert Sample Packages
INSERT INTO packages (title, slug, destination, category, price, original_price, duration_days, duration_nights, featured_image, short_description, detailed_description, inclusions, featured, status) VALUES
('Romantic Goa Beach Honeymoon', 'romantic-goa-honeymoon', 'Goa', 'honeymoon', 15999.00, 19999.00, 4, 3, 
'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=800', 
'Perfect beach getaway for newlyweds with luxury resort, candlelight dinner & water sports',
'Experience the magic of Goa with your loved one. This package includes 3 nights in a beachfront 4-star resort, daily breakfast, one romantic candlelight dinner on the beach, complimentary water sports, and airport transfers. Explore the beautiful beaches of North Goa, visit historic churches, and enjoy the vibrant nightlife.',
'3N Beachfront Resort Stay, Daily Breakfast, Candlelight Dinner, Water Sports, Airport Transfers, Sightseeing', TRUE, 'active'),

('Manali Adventure & Snow Trek', 'manali-adventure-trek', 'Manali', 'adventure', 12999.00, 15999.00, 5, 4,
'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800',
'Thrilling Himalayan adventure with trekking, camping & adventure sports',
'Explore the majestic Himalayas with this action-packed adventure package. Includes guided treks to Solang Valley and Rohtang Pass, camping under the stars, paragliding, river rafting, and visits to ancient temples. Perfect for adventure enthusiasts!',
'4N Mountain Resort, All Meals, Trekking Guide, Adventure Activities (Paragliding, Rafting), Transport, Camping Equipment', TRUE, 'active'),

('Rajasthan Royal Heritage Tour', 'rajasthan-royal-heritage', 'Rajasthan', 'luxury', 45999.00, 55999.00, 7, 6,
'https://images.unsplash.com/photo-1599661046289-e31897846e41?w=800',
'Explore the royal palaces and forts of Rajasthan in luxury',
'Experience the grandeur of Rajasthan with visits to Jaipur (Pink City), Udaipur (City of Lakes), and Jodhpur (Blue City). Stay in heritage hotels, enjoy cultural shows, elephant rides, and royal Rajasthani cuisine. This is luxury travel at its finest!',
'6N Heritage Hotels, All Meals, Private AC Car, English Guide, Palace Entries, Cultural Shows, Camel Safari', TRUE, 'active'),

('Dubai Shopping & Sightseeing', 'dubai-shopping-festival', 'Dubai', 'international', 65999.00, 75999.00, 5, 4,
'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800',
'Luxury international trip with shopping, desert safari & Burj Khalifa',
'Experience the glamour of Dubai! Visit Burj Khalifa, enjoy desert safari with BBQ dinner, shop at Dubai Mall and Gold Souk, cruise on Dubai Marina, and stay in a 5-star hotel. Includes Dubai visa assistance and all transfers.',
'4N 5-Star Hotel, Daily Breakfast, Dubai Visa, Airport Transfers, Desert Safari, Burj Khalifa Tickets, City Tour', TRUE, 'active'),

('Kerala Backwaters Family Package', 'kerala-backwaters-family', 'Kerala', 'family', 22999.00, 27999.00, 6, 5,
'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=800',
'Peaceful houseboat cruise with family through God\'s Own Country',
'Discover the serene beauty of Kerala with your family. Cruise through the famous backwaters in a traditional houseboat, visit tea plantations in Munnar, enjoy Ayurvedic spa treatments, and explore wildlife at Periyar. Perfect for families seeking relaxation!',
'5N Accommodation (2N Houseboat + 3N Hotels), All Meals, Houseboat Cruise, Munnar Sightseeing, Ayurvedic Massage, Transfers', FALSE, 'active'),

('Ladakh Bike Trip Adventure', 'ladakh-bike-trip', 'Ladakh', 'adventure', 35999.00, 42999.00, 9, 8,
'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800',
'Epic motorcycle journey through the highest motorable roads',
'The ultimate adventure for biking enthusiasts! Ride through the world\'s highest motorable passes including Khardung La and Chang La. Visit Pangong Lake, Nubra Valley, and ancient monasteries. Includes Royal Enfield rental and experienced road captain.',
'8N Hotels/Camps, All Meals, Royal Enfield 350cc, Fuel, Permits, Road Captain, Support Vehicle, Mechanic', FALSE, 'active');
