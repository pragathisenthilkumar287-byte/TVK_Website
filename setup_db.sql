CREATE DATABASE IF NOT EXISTS tvk_db;

USE tvk_db;

-- Example table (edit as needed)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(100)
);
    CREATE DATABASE tvk_db;
END
GO
USE tvk_db;
GO
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'user')
BEGIN
    CREATE TABLE [user] (
        id INT IDENTITY(1,1) PRIMARY KEY,
        name VARCHAR(100),
        username VARCHAR(100) UNIQUE,
        password VARCHAR(255),
        flag VARCHAR(255)
    );
END
GO
