-- Week 3 Workshop: LearnHub (Student Learning Resource Platform)
-- Run in phpMyAdmin inside YOUR OWN project database (select it first; no CREATE DATABASE here).

DROP VIEW  IF EXISTS course_resources;
DROP TABLE IF EXISTS Resource;
DROP TABLE IF EXISTS Module;
DROP TABLE IF EXISTS ResourceType;
DROP TABLE IF EXISTS Course;
DROP TABLE IF EXISTS Level;

-- Level: 3NF - LevelName is stored once, not repeated per course.
CREATE TABLE Level (
  LevelID   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  LevelName VARCHAR(30)  NOT NULL UNIQUE,
  PRIMARY KEY (LevelID)
) ENGINE=InnoDB;

CREATE TABLE Course (
  CourseID    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  CourseName  VARCHAR(100) NOT NULL,
  Description VARCHAR(255) NOT NULL,
  LengthWeeks TINYINT UNSIGNED NOT NULL,   -- atomic number (1NF), not "8 weeks" text
  ImagePath   VARCHAR(150) NULL,
  LevelID     INT UNSIGNED NOT NULL,
  PRIMARY KEY (CourseID),
  CONSTRAINT fk_course_level FOREIGN KEY (LevelID) REFERENCES Level (LevelID)
) ENGINE=InnoDB;

CREATE TABLE Module (
  ModuleID     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  CourseID     INT UNSIGNED NOT NULL,
  ModuleNumber TINYINT UNSIGNED NOT NULL,
  ModuleTitle  VARCHAR(100) NOT NULL,
  PRIMARY KEY (ModuleID),
  UNIQUE KEY uq_course_module (CourseID, ModuleNumber),
  CONSTRAINT fk_module_course FOREIGN KEY (CourseID) REFERENCES Course (CourseID)
) ENGINE=InnoDB;

CREATE TABLE ResourceType (
  TypeID   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  TypeName VARCHAR(50)  NOT NULL UNIQUE,
  PRIMARY KEY (TypeID)
) ENGINE=InnoDB;

CREATE TABLE Resource (
  ResourceID INT UNSIGNED NOT NULL AUTO_INCREMENT,
  Title      VARCHAR(150) NOT NULL,
  Url        VARCHAR(255) NULL,
  CourseID   INT UNSIGNED NOT NULL,
  TypeID     INT UNSIGNED NOT NULL,
  PRIMARY KEY (ResourceID),
  CONSTRAINT fk_resource_course FOREIGN KEY (CourseID) REFERENCES Course (CourseID),
  CONSTRAINT fk_resource_type   FOREIGN KEY (TypeID)   REFERENCES ResourceType (TypeID)
) ENGINE=InnoDB;
