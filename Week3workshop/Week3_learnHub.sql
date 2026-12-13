-- 1. CREATE TABLES

CREATE TABLE CourseLevel (
    LevelID INT AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE Category (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    Description TEXT,
    Image VARCHAR(255),
    AltText VARCHAR(150),
    DurationWeeks INT,
    LevelID INT NOT NULL,
    CategoryID INT NOT NULL,
    FOREIGN KEY (LevelID) REFERENCES CourseLevel(LevelID),
    FOREIGN KEY (CategoryID) REFERENCES Category(CategoryID)
) ENGINE=InnoDB;

CREATE TABLE Resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    ResourceTitle VARCHAR(150) NOT NULL,
    ResourceType VARCHAR(50) NOT NULL,
    ResourceURL VARCHAR(255),
    CourseID INT NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Courses(CourseID)
) ENGINE=InnoDB;


-- 2. INSERT COURSE LEVELS

INSERT INTO CourseLevel (LevelName)
VALUES ('Beginner'), ('Intermediate'), ('Advanced');


-- 3. INSERT CATEGORIES

INSERT INTO Category (CategoryName)
VALUES ('Technology'), ('Programming'), ('Database');


-- 4. INSERT COURSES

INSERT INTO Courses
(Title, Description, Image, AltText, DurationWeeks, LevelID, CategoryID)
VALUES
('Machine Learning',
 'Learn the basics of machine learning and how computers learn from data.',
 'assets/machine-learning.jpg',
 'Machine Learning Course', 6, 1, 1),

('Programming',
 'Learn programming concepts and develop coding skills.',
 'assets/programming.jpg',
 'Programming Course', 8, 1, 2),

('Database Systems',
 'Learn database design, SQL queries and database management.',
 'assets/database.jpg',
 'Database Systems Course', 5, 2, 3);


-- 5. INSERT RESOURCES

INSERT INTO Resources
(ResourceTitle, ResourceType, ResourceURL, CourseID)
VALUES
('Introduction to Machine Learning', 'Video', 'media/learning-video.mp4', 1),
('Machine Learning Notes', 'PDF', 'resources/ml-notes.pdf', 1),
('Programming Tutorial', 'Video', 'resources/programming-video.mp4', 2),
('Programming Audio Lesson', 'Audio', 'media/study-audio.mp3', 2);


-- 6. DISPLAY TABLE DATA

SELECT * FROM CourseLevel;
SELECT * FROM Category;
SELECT * FROM Courses;
SELECT * FROM Resources;


-- 7. INNER JOIN

SELECT
    Courses.Title,
    Resources.ResourceTitle,
    Resources.ResourceType
FROM Courses
INNER JOIN Resources
ON Courses.CourseID = Resources.CourseID;


-- 8. LEFT JOIN

SELECT
    Courses.Title,
    Resources.ResourceTitle,
    Resources.ResourceType
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID;


-- 9. CREATE VIEW

CREATE VIEW CourseResourceView AS
SELECT
    Courses.Title,
    Resources.ResourceTitle,
    Resources.ResourceType
FROM Courses
INNER JOIN Resources
ON Courses.CourseID = Resources.CourseID;


-- 10. DISPLAY VIEW

SELECT * FROM CourseResourceView;


-- 11. AGGREGATION AND GROUP BY

SELECT
    Courses.Title,
    COUNT(Resources.ResourceID) AS TotalResources
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID
GROUP BY Courses.CourseID, Courses.Title;


-- 12. COMMON TABLE EXPRESSION (CTE)

WITH ResourceCounts AS (
    SELECT
        CourseID,
        COUNT(*) AS TotalResources
    FROM Resources
    GROUP BY CourseID
)
SELECT
    Courses.Title,
    COALESCE(ResourceCounts.TotalResources, 0) AS TotalResources
FROM Courses
LEFT JOIN ResourceCounts
ON Courses.CourseID = ResourceCounts.CourseID;