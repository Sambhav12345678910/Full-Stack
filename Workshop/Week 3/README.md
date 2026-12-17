# Week 3 Workshop – LearnHub database

Run in phpMyAdmin (SQL tab) inside your own project database, in order:
1. `01_schema.sql` – tables and foreign keys
2. `02_insert.sql` – sample data
3. `03_queries.sql` – INNER/LEFT JOIN, view, GROUP BY, CTE (run one statement at a time to see each result)

## Design
Level 1—* Course 1—* Module; Course 1—* Resource *—1 ResourceType.

## Normalization
- **1NF**: "8 weeks" became numeric `LengthWeeks`; each resource is its own row (no Resource1/2/3 columns).
- **2NF**: all tables use single-column keys, so there are no partial dependencies (Module's `(CourseID, ModuleNumber)` is a unique key only).
- **3NF**: level name and resource type name moved to `Level` and `ResourceType` instead of repeating per row.

Expected: INNER JOIN omits *Mathematics for Computing* (no resources); LEFT JOIN shows it with NULL.
