INSERT INTO Level (LevelID, LevelName) VALUES
(1,'Beginner'),(2,'Intermediate'),(3,'Advanced');

INSERT INTO Course (CourseID, CourseName, Description, LengthWeeks, ImagePath, LevelID) VALUES
(1,'Web Development Basics','HTML, CSS and responsive design from scratch.',8,'images/web.svg',1),
(2,'Intro to Data Analysis','Collect, clean and visualise data with spreadsheets.',6,'images/data.svg',1),
(3,'UI/UX Design','Learn layout, colour and usability principles.',5,'images/design.svg',2),
(4,'Mathematics for Computing','Logic, algebra and discrete maths for programmers.',7,'images/math.svg',3);

INSERT INTO Module (ModuleID, CourseID, ModuleNumber, ModuleTitle) VALUES
(1,1,1,'HTML Structure'),(2,1,2,'CSS Styling'),(3,1,3,'Responsive Layouts'),
(4,2,1,'Spreadsheet Basics'),(5,2,2,'Cleaning Data'),
(6,3,1,'Layout and Colour');

INSERT INTO ResourceType (TypeID, TypeName) VALUES
(1,'Study Guide'),(2,'Tutorial'),(3,'Past Paper'),(4,'Reading');

-- Course 4 (Mathematics for Computing) has NO resources on purpose: INNER vs LEFT JOIN demo.
INSERT INTO Resource (ResourceID, Title, Url, CourseID, TypeID) VALUES
(1,'HTML reference (MDN)','https://developer.mozilla.org/en-US/docs/Web/HTML',1,1),
(2,'CSS reference (MDN)','https://developer.mozilla.org/en-US/docs/Web/CSS',1,1),
(3,'A complete guide to Flexbox','https://css-tricks.com/snippets/css/a-guide-to-flexbox/',1,1),
(4,'A complete guide to Grid','https://css-tricks.com/snippets/css/complete-guide-grid/',1,1),
(5,'Build a page layout',NULL,1,2),
(6,'Style with Flexbox',NULL,1,2),
(7,'Go responsive',NULL,1,2),
(8,'Spreadsheet formulas cheat sheet',NULL,2,1),
(9,'Data Analysis Past Paper 2024',NULL,2,3),
(10,'Usability principles reading',NULL,3,4);
