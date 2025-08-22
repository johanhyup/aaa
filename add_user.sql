USE trading_bot;

-- Add user jkcorp5005 with password 1234 (hashed)
INSERT INTO users (username, password, email, full_name) VALUES 
('jkcorp5005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'jkcorp5005@example.com', 'JK Corporation User');

-- Verify the user was added
SELECT id, username, email, created_at FROM users WHERE username = 'jkcorp5005';
