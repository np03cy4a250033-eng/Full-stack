-- Task 3: Create the Tables in phpMyAdmin
CREATE TABLE WS3_Course (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseTitle VARCHAR(100) NOT NULL,
    Description TEXT NOT NULL,
    Level VARCHAR(50) NOT NULL,
    DurationWeeks INT
);

CREATE TABLE WS3_Resource (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NOT NULL,
    ResourceTitle VARCHAR(150) NOT NULL,
    Description TEXT NOT NULL,
    Category VARCHAR(50) NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES WS3_Course(CourseID)
);
-- Task 4: Insert Sample Data
INSERT INTO WS3_Course (CourseTitle, Description, Level, DurationWeeks) VALUES
('C++ Programming', 'Learn variables, loops, functions and object-oriented programming.', 'Beginner', 6),
('Python Programming', 'Learn Python data types, conditions, loops and practice projects.', 'Beginner', 5),
('Computer Networking', 'Understand IP addresses, routers, switches and the OSI model.', 'Intermediate', 8),
('Web Development', 'Build web pages using HTML and CSS.', 'Popular', 6),
('Database Basics', 'Learn tables, queries and the SQL language.', 'Popular', 4);
 INSERT INTO WS3_Resource (CourseID, ResourceTitle, Description, Category) VALUES
(1, 'C++ Syntax & Variables Cheat Sheet', 'Quick reference guide covering C++ data types, variables, and operators.', 'Notes'),
(1, 'Object-Oriented Programming in C++', 'Step-by-step tutorial on classes, objects, and inheritance.', 'Video'),
(2, 'Python Loops & Conditionals Practice', 'Hands-on coding exercises for if-else statements, for loops, and while loops.', 'Exercise'),
(2, 'Python Data Structures Guide', 'Detailed notes on lists, tuples, dictionaries, and sets with examples.', 'Notes'),
(3, 'OSI Model & IP Addressing Diagram', 'Visual breakdown of the 7 OSI layers and IPv4 subnetting basics.', 'Diagram'),
(3, 'Configuring Routers & Switches Lab', 'Step-by-step lab guide for basic network configuration.', 'Lab'),
(4, 'HTML & CSS Responsive Layout Guide', 'Beginner guide to semantic HTML tags and CSS Flexbox layouts.', 'Notes');
-- 1. INNER JOIN: 
SELECT c.CourseTitle, c.Level, r.ResourceTitle, r.Category
FROM WS3_Resource r
INNER JOIN WS3_Course c ON r.CourseID = c.CourseID;
-- LEFT JOIN
SELECT c.CourseTitle, c.Level, r.ResourceTitle, r.Category
FROM WS3_Course c
LEFT JOIN WS3_Resource r ON c.CourseID = r.CourseID;
-- 1. Create a reusable view from the INNER JOIN query
CREATE VIEW WS3_CourseResources AS
SELECT c.CourseTitle, c.Level, r.ResourceTitle, r.Category
FROM WS3_Course c
INNER JOIN WS3_Resource r ON c.CourseID = r.CourseID;

-- Question: How many learning resources are available for each course?
SELECT c.CourseID, c.CourseTitle, COUNT(r.ResourceID) AS TotalResources
FROM WS3_Course c
LEFT JOIN WS3_Resource r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.CourseTitle;
 -- Create a view displaying courses with two or more learning resources
CREATE VIEW WS3_TopCourseResources AS
WITH ResourceCounts AS (
    SELECT CourseID, COUNT(*) AS ResourceCount
    FROM WS3_Resource
    GROUP BY CourseID
)
SELECT c.CourseID, c.CourseTitle, c.Level, rc.ResourceCount
FROM WS3_Course c
INNER JOIN ResourceCounts rc ON c.CourseID = rc.CourseID
WHERE rc.ResourceCount >= 2;