-- Admin Table
CREATE TABLE Admin (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    Name VARCHAR(50) NOT NULL,
    Password VARCHAR(100) NOT NULL,
    Emailid VARCHAR(50) NOT NULL,
    Contact VARCHAR(100) NOT NULL
);

-- User Table
CREATE TABLE Users (
    User_id INT PRIMARY KEY,
    UserName VARCHAR(50) NOT NULL,
    Password VARCHAR(100) NOT NULL,
    Email VARCHAR(50) NOT NULL,
    Contact VARCHAR(100) NOT NULL
);

-- Cakes Table
CREATE TABLE Cakes (
    cakeId INT PRIMARY KEY,
    cakeName VARCHAR(100) NOT NULL,
    cakePrice DECIMAL(10,2) NOT NULL,
    cakePicture VARCHAR(255)
);

