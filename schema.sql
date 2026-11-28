CREATE DATABASE IF NOT EXISTS dolphin_crm;

USE dolphin_crm;

CREATE TABLE Users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(32) NOT NULL,
    lastname VARCHAR(32) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    role VARCHAR(32) NOT NULL DEFAULT 'Member',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Contacts(
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(32),
    firstname VARCHAR(32),
    lastname VARCHAR(32),
    email VARCHAR(255),
    telephone VARCHAR(32),
    company VARCHAR(255),
    type VARCHAR(32) NOT NULL DEFAULT 'Support',
    assigned_to INT NOT NULL,
    created_by INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(assigned_to) REFERENCES Users(id),
    FOREIGN KEY(created_by) REFERENCES Users(id)

);

CREATE TABLE Notes(
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_id INT,
    comment TEXT NOT NULL,
    created_by INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(created_by) REFERENCES Users(id)
);

INSERT INTO Users (firstname, lastname, email, password, role)
VALUES(
    'Admin',
    'User',
    'admin@project2.com',
    '$2y$10$ZqCyxjMl2vUDIh9oHK07JuiIetFvbFLSFOM9qHdPkqPQ8L21ROGPG',
    'Admin'
);