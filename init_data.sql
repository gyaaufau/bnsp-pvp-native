-- ==================================================
-- SEED DATA FOR SEKOLAH MEMASAK PRIMA DATABASE
-- ==================================================
-- File: init_data.sql
-- Description: Initial seed data for cooking school database
-- Usage: Import this file after creating the database schema (table_schema.sql)
-- ==================================================

-- INSERT USERS (Admin, Chef, Student)
-- ==================================================
INSERT INTO User (name, email, password, role, bio, profilePicture) VALUES
-- Admin user (password: admin123)
('Administrator Prima', 'admin@cookingschool.com', 'admin123', 'ADMIN', 'Experienced administrator.', '/assets/images/profiles/admin.jpg'),
-- Chef instructors (password: chef123)
('Chef Mario Rossi', 'mario@cookingschool.com', 'chef123', 'CHEF', 'Master Chef with 15 years experience.', '/assets/images/profiles/chef-mario.jpg'),
('Chef Sarah Johnson', 'sarah@cookingschool.com', 'chef123', 'CHEF', 'International pastry chef.', '/assets/images/profiles/chef-sarah.jpg'),
('Chef David Kim', 'david@cookingschool.com', 'chef123', 'CHEF', 'Asian cuisine specialist.', '/assets/images/profiles/chef-david.jpg'),
-- Student users (password: student123)
('Lisa Permata', 'lisa@cookingschool.com', 'student123', 'STUDENT', 'Eager to learn about Italian cuisine.', '/assets/images/profiles/author-lisa.jpg'),
('Andi Prasetyo', 'andi@cookingschool.com', 'student123', 'STUDENT', 'Beginner cook looking to master the basics.', '/assets/images/profiles/author-andi.jpg');

-- ==================================================
-- INSERT CATEGORIES
-- ==================================================
INSERT INTO Category (name, slug) VALUES
('Italian Cuisine', 'italian-cuisine'),
('Asian Fusion', 'asian-fusion'),
('French Patisserie', 'french-patisserie'),
('Japanese Cuisine', 'japanese-cuisine'),
('Baking & Desserts', 'baking-desserts'),
('Healthy Cooking', 'healthy-cooking');

-- ==================================================
-- INSERT ACTIVITIES (Cooking Classes)
-- ==================================================
INSERT INTO Activity (title, slug, description, schedule, price, imageUrl, chefId, categoryId, quota) VALUES
('Authentic Pasta Making Workshop', 'authentic-pasta-making', 'Learn to make fresh pasta from scratch.', '2025-02-20 09:00:00', 450000, '/assets/images/activities/pasta-making.jpg', 2, 1, 15),
('Pizza Masterclass', 'pizza-masterclass', 'Master the art of authentic Italian pizza.', '2025-02-22 10:00:00', 550000, '/assets/images/activities/pizza-workshop.jpg', 2, 1, 12),
('Modern Asian Fusion Techniques', 'modern-asian-fusion', 'Explore contemporary Asian cuisine.', '2025-02-21 14:00:00', 500000, '/assets/images/activities/asian-fusion.jpg', 4, 2, 10);

-- ==================================================
-- INSERT ENROLLMENTS
-- ==================================================
INSERT INTO `Enrollment` (`studentId`, `activityId`) VALUES
(5, 1), -- Lisa enrolled in Pasta Making
(6, 1), -- Andi enrolled in Pasta Making
(6, 3); -- Andi also enrolled in Asian Fusion

-- ==================================================
-- INSERT NEWS ARTICLES
-- ==================================================
INSERT INTO NewsArticle (title, slug, content, imageUrl, authorId, categoryId) VALUES
('Grand Opening Sekolah Memasak Prima', 'grand-opening-sekolah-memasak-prima', 'Sekolah Memasak Prima dengan bangga mengumumkan grand opening...', '/assets/images/news/grand-opening.jpg', 1, 6),
('Tips Memilih Pisau Chef yang Tepat', 'tips-memilih-pisau-chef', 'Pisau chef adalah tools paling penting...', '/assets/images/articles/knife-selection.jpg', 2, 6);

-- ==================================================
-- INSERT CONTACT SUBMISSIONS
-- ==================================================
INSERT INTO ContactSubmission (name, email, message, status) VALUES
('Sari Indah', 'sari.indah@email.com', 'Halo, saya tertarik dengan program Italian Cuisine.', 'PENDING'),
('Budi Santoso', 'budi.santoso@gmail.com', 'Kami ingin mengadakan corporate training.', 'REPLIED');

-- DATA INSERTION COMPLETED
