#!/bin/bash
set -e

# Start MariaDB service
service mariadb start

# Wait for MariaDB to start
sleep 2

# Create database and user
mysql -e "CREATE DATABASE IF NOT EXISTS bus_display;"
mysql -e "CREATE USER IF NOT EXISTS 'admin'@'localhost' IDENTIFIED BY 'admin123';"
mysql -e "GRANT ALL PRIVILEGES ON bus_display.* TO 'admin'@'localhost';"
mysql -e "FLUSH PRIVILEGES;"

# Create table and insert initial data with CORRECT COLORS
mysql bus_display <<EOF
CREATE TABLE IF NOT EXISTS bus_status (
    name VARCHAR(255) PRIMARY KEY,
    color VARCHAR(20) DEFAULT 'red',
    display_order INT DEFAULT 0
);
INSERT IGNORE INTO bus_status (name, color, display_order) VALUES
('Churchill', '#aa3339', 0),
('Johnson', '#2E5A88', 0),
('LEE', '#800000', 0),
('MacArthur', '#005ca8', 0),
('Madison', '#c26b13', 0),
('Reagan', '#008000', 0),
('Roosevelt', '#aa3339', 0);
EOF

# Start Apache in the foreground
apache2-foreground
