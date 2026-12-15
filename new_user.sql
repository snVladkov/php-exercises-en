-- Create the user
CREATE USER IF NOT EXISTS 'laptops_user'@'localhost' IDENTIFIED BY '123456';

-- Grant full privileges on that specific database
GRANT ALL PRIVILEGES ON `laptops`.* TO 'laptops_user'@'localhost';

-- Apply the privilege changes
FLUSH PRIVILEGES;
