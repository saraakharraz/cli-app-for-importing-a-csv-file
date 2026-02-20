DROP DATABASE IF EXISTS csv_import;

CREATE DATABASE csv_import
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE csv_import;

CREATE TABLE customers(
    id INT AUTO_INCREMENT PRIMARY KEY 
    COMMENT 'db record id',

    csv_index INT UNIQUE COMMENT 'id from csv file',

    customer_id VARCHAR(50) UNIQUE NOT NULL
    COMMENT 'customer id',

    first_name VARCHAR(100)  NOT NULL
    COMMENT 'customer first name',

    last_name VARCHAR(100) NOT NULL
    COMMENT 'customer last name',

    company VARCHAR(255) COMMENT 'customer company name',

    city VARCHAR(100) COMMENT 'customer city',

    country VARCHAR(100) COMMENT 'customer country name',
    phone_1 VARCHAR(50) COMMENT 'phone number 1',
     phone_2 VARCHAR(50) COMMENT 'phone number 2',
     email VARCHAR(255) UNIQUE NOT NULL COMMENT 'customer email',
     subscription_date DATE COMMENT 'date customer subscribed',
     website VARCHAR(255) COMMENT 'customer website url',
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
     updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
     COMMENT 'last modification time',

     INDEX idx_customer_id (customer_id) COMMENT 'filter by customer id',
     INDEX idx_email (email) COMMENT 'filer by email',
     INDEX idx_country (country) COMMENT 'filter by country',
     INDEX idx_subscription_date (subscription_date) COMMENT 'filter by subscription date'
    

)ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;
