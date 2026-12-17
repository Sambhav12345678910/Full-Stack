-- 5. INNER JOIN: only resources that have a course (4 courses -> 3 appear)
SELECT r.Title, c.CourseName, t.TypeName
FROM Resource r
INNER JOIN Course c       ON r.CourseID = c.CourseID
INNER JOIN ResourceType t ON r.TypeID   = t.TypeID
ORDER BY c.CourseName, r.Title;

-- 5. LEFT JOIN: every course, even with no resources
-- "Mathematics for Computing" appears with NULL under Title (INNER JOIN drops it)
SELECT c.CourseName, r.Title
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
ORDER BY c.CourseName;

-- 6. VIEW
CREATE VIEW course_resources AS
SELECT c.CourseName, l.LevelName, t.TypeName, r.Title, r.Url
FROM Resource r
INNER JOIN Course c       ON r.CourseID = c.CourseID
INNER JOIN Level l        ON c.LevelID  = l.LevelID
INNER JOIN ResourceType t ON r.TypeID   = t.TypeID;

SELECT * FROM course_resources;

-- 7. Aggregation + GROUP BY: resources per course (0 for Mathematics)
SELECT c.CourseName, COUNT(r.ResourceID) AS ResourceCount
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.CourseName
ORDER BY ResourceCount DESC;

-- 8. CTE: courses with more resources than the average course
WITH ResourceCounts AS (
  SELECT c.CourseID, c.CourseName, COUNT(r.ResourceID) AS ResourceCount
  FROM Course c
  LEFT JOIN Resource r ON c.CourseID = r.CourseID
  GROUP BY c.CourseID, c.CourseName
)
SELECT CourseName, ResourceCount
FROM ResourceCounts
WHERE ResourceCount > (SELECT AVG(ResourceCount) FROM ResourceCounts);
