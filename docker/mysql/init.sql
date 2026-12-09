CREATE DATABASE IF NOT EXISTS foodorder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS foodorder_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'foodorder_app'@'%' IDENTIFIED BY 'FoodOrderApp2026!';
CREATE USER IF NOT EXISTS 'foodorder_app'@'localhost' IDENTIFIED BY 'FoodOrderApp2026!';
CREATE USER IF NOT EXISTS 'foodorder_app'@'127.0.0.1' IDENTIFIED BY 'FoodOrderApp2026!';

GRANT ALL PRIVILEGES ON foodorder.* TO 'foodorder_app'@'%';
GRANT ALL PRIVILEGES ON foodorder_test.* TO 'foodorder_app'@'%';
GRANT ALL PRIVILEGES ON foodorder.* TO 'foodorder_app'@'localhost';
GRANT ALL PRIVILEGES ON foodorder_test.* TO 'foodorder_app'@'localhost';
GRANT ALL PRIVILEGES ON foodorder.* TO 'foodorder_app'@'127.0.0.1';
GRANT ALL PRIVILEGES ON foodorder_test.* TO 'foodorder_app'@'127.0.0.1';
FLUSH PRIVILEGES;
