CREATE DATABASE IF NOT EXISTS sportchallenge_db;
CREATE USER IF NOT EXISTS 'sportchallenge_user'@'localhost' IDENTIFIED BY 'SportChall3ng3!';
GRANT ALL PRIVILEGES ON sportchallenge_db.* TO 'sportchallenge_user'@'localhost';
FLUSH PRIVILEGES;
