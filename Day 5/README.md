# MySQL and phpMyAdmin Basics – Notice Board Database

## Project Description

This project is developed as part of my PHP Developer Internship.

The main objective of this task is to design and manage a Notice Board Database using MySQL and phpMyAdmin.

The database contains three main tables: Users, Notices, and Categories. These tables are connected using Primary Keys and Foreign Keys to maintain proper relationships between the data.

This project demonstrates basic SQL operations such as CREATE, INSERT, SELECT, UPDATE, DELETE, and JOIN.

## Technologies Used

- MySQL
- phpMyAdmin
- XAMPP
- SQL
- Git
- GitHub

## Database Name

`notice_board`

## Database Tables

### 1. Users Table

Stores information about registered users.

- user_id (Primary Key)
- name
- email
- password
- created_at

### 2. Categories Table

Stores different categories of notices.

- category_id (Primary Key)
- category_name
- description

### 3. Notices Table

Stores notice information.

- notice_id (Primary Key)
- title
- description
- user_id (Foreign Key)
- category_id (Foreign Key)
- created_at

## Database Relationships

- One user can create multiple notices.
- One category can contain multiple notices.
- Each notice belongs to one user and one category.
- Foreign Keys are used to establish relationships between tables.

## SQL Queries Implemented

### 1. CREATE
Created the database and three tables using SQL CREATE statements.

### 2. INSERT
Inserted sample users, categories, and notices into the database.

### 3. SELECT
Retrieved and displayed records from all three tables.

### 4. UPDATE
Updated existing user details, category names, and notice information.

### 5. DELETE
Deleted selected records from the database.

### 6. JOIN
Used INNER JOIN and LEFT JOIN to retrieve related information from multiple tables.

## How to Run the Project

1. Install XAMPP on your computer.
2. Open XAMPP Control Panel.
3. Start Apache and MySQL.
4. Open your browser.
5. Visit `http://localhost/phpmyadmin`.
6. Create a database named `notice_board`, or select it if already created.
7. Click on the Import tab.
8. Select the `notice_board.sql` file.
9. Click Go to import the SQL file.
10. Check the Users, Categories, and Notices tables.
11. Open the SQL tab to execute and test the queries.

- **notice_board.sql:** Contains database creation, table creation, sample data, and all SQL queries.
- **README.md:** Contains project documentation and instructions.
- **ER_Diagram.png:** Shows the database tables and their relationships.

## Learning Outcomes

- Learned how to create and manage databases using MySQL.
- Understood Primary Keys and Foreign Keys.
- Learned one-to-many database relationships.
- Practiced CREATE, INSERT, SELECT, UPDATE, and DELETE queries.
- Learned INNER JOIN and LEFT JOIN operations.
- Gained practical experience with phpMyAdmin.
- Learned how to export and manage SQL database files.

## Author
**Mit Khandala**
