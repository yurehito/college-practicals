### imp things

I) Installation of required packages

i) Open the VS Code terminal and install Apache, PHP, MariaDB and the PHP MySQL extension.

```bash
sudo dnf install httpd php php-mysqlnd mariadb-server -y
```

ii) Start and enable Apache and MariaDB services.

```bash
sudo systemctl enable --now httpd
sudo systemctl enable --now mariadb
```

iii) Check whether the services are running.

```bash
systemctl status httpd
systemctl status mariadb
```

iv) Check PHP installation.

```bash
php -v
```

v) Check whether the MySQL extension is installed.

```bash
php -m | grep mysqli

Expected output: mysqli
```

II) Database creation and configuration

i) Open the MariaDB console.

```bash
sudo mariadb
```

ii) Create a database.

```sql
CREATE DATABASE mydatabase;
```

iii) Create a separate user for PHP.

```sql
CREATE USER 'phpuser'@'localhost' IDENTIFIED BY 'php123';
```

iv) Grant database permissions to the user.

```sql
GRANT ALL PRIVILEGES ON mydatabase.* TO 'phpuser'@'localhost';
```

v) Select the database.

```sql
USE mydatabase;
```

vi) Create the students table (Question 23).

```sql
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);
```

vii) Create the users table (Question 24).

```sql
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);
```

viii) Create the notices table (Question 25).

```sql
CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

ix) Display the available tables to verify their creation.

```sql
SHOW TABLES;

Expected tables:
    a) students
    b) users
    c) notices
```

x) Exit MariaDB.

```sql
EXIT;
```