# AWS Two-Tier Web Application – Student Management System

## 1. Project Overview

**Project Name:** AWS Two-Tier Web Application Using Apache, PHP and MySQL

**Project Type:** Cloud / AWS / Linux / Web Application

**Difficulty:** Intermediate

### Project Objective

The objective of this project is to deploy a Student Management System on AWS using a two-tier architecture.

The application runs on an Ubuntu EC2 instance with Apache and PHP. Student information is stored in an Amazon RDS MySQL database.

The web server is placed in a public subnet, while the database is placed in private subnets to improve security.

### Technologies Used

- AWS VPC
- Amazon EC2
- Amazon RDS MySQL
- Ubuntu Server 24.04
- Apache Web Server
- PHP
- MySQL
- Security Groups
- Internet Gateway
- Route Tables
- Linux
- Git and GitHub

---

## 2. Project Architecture

### Architecture Flow

User Browser
↓
Internet Gateway
↓
Public Subnet
↓
Ubuntu EC2 Instance
↓
Apache Web Server
↓
PHP Application
↓
Private Subnet
↓
Amazon RDS MySQL
↓
Student Database

### Architecture Explanation

**Tier 1 – Web/Application Tier**

- Ubuntu EC2 instance.
- Apache web server.
- PHP application.
- Public subnet.
- Security Group allows HTTP and restricted SSH access.

**Tier 2 – Database Tier**

- Amazon RDS MySQL.
- Private subnets.
- No public access.
- Port 3306 accessible only from the web server security group.

---

## 3. AWS Region and Resource Naming

**AWS Region:** Asia Pacific (Mumbai)
**Region Code:** ap-south-1

All project resources should be created in the same region.

### Resource Configuration

| Resource            | Name                      | Configuration          |
| ------------------- | ------------------------- | ---------------------- |
| VPC                 | two-tier-vpc              | 10.0.0.0/16            |
| Internet Gateway    | two-tier-igw              | Attached to VPC        |
| Public Subnet       | two-tier-public-subnet-1  | 10.0.1.0/24            |
| Private Subnet 1    | two-tier-private-subnet-1 | 10.0.2.0/24            |
| Private Subnet 2    | two-tier-private-subnet-2 | 10.0.3.0/24            |
| Public Route Table  | two-tier-public-rt        | Internet Gateway route |
| Private Route Table | two-tier-private-rt       | Local route only       |
| Web Security Group  | two-tier-web-sg           | SSH and HTTP           |
| DB Security Group   | two-tier-db-sg            | MySQL from web SG      |
| DB Subnet Group     | two-tier-db-subnet-group  | Two private subnets    |
| EC2 Instance        | two-tier-web-server       | Ubuntu                 |
| RDS Database        | two-tier-mysql-db         | MySQL                  |

---

# PHASE 1 – NETWORKING CONFIGURATION

## Step 1.1 – Create VPC

### What is VPC?

Amazon Virtual Private Cloud allows us to create an isolated virtual network in AWS.

### Why do we need it?

We need a separate network to host our web server and database securely.

### AWS Console Steps

1. Open AWS Management Console.
2. Search for VPC.
3. Open Your VPCs.
4. Click Create VPC.
5. Select VPC only.

### Configuration

| Field     | Value              |
| --------- | ------------------ |
| Name tag  | two-tier-vpc       |
| IPv4 CIDR | 10.0.0.0/16        |
| IPv6 CIDR | No IPv6 CIDR block |
| Tenancy   | Default            |

6. Click Create VPC.
7. Verify the VPC state is Available.

## Step 1.2 – Create Internet Gateway

### What is Internet Gateway?

An Internet Gateway allows communication between resources in a VPC and the internet when the routing and security configuration permits it.

### AWS Console Steps

1. Open VPC.
2. Select Internet Gateways.
3. Click Create internet gateway.
4. Enter the name:

`two-tier-igw`

5. Click Create internet gateway.
6. Select the newly created gateway.
7. Choose Actions → Attach to VPC.
8. Select `two-tier-vpc`.
9. Click Attach internet gateway.

### Verification

The state should show:

Attached

## Step 1.3 – Create Public Subnet

### What is a Public Subnet?

A public subnet is a subnet whose route table has a route to an Internet Gateway.

### AWS Console Steps

1. Open VPC.
2. Select Subnets.
3. Click Create subnet.
4. Select VPC: `two-tier-vpc`.

### Configuration

| Field             | Value                    |
| ----------------- | ------------------------ |
| Subnet name       | two-tier-public-subnet-1 |
| Availability Zone | ap-south-1a              |
| IPv4 CIDR         | 10.0.1.0/24              |

5. Click Create subnet.
6. Select the subnet.
7. Choose Actions → Edit subnet settings.
8. Enable Auto-assign public IPv4 address.
9. Save changes.

## Step 1.4 – Create Private Subnet 1

### What is a Private Subnet?

A private subnet does not have a direct route to an Internet Gateway.

### Configuration

| Field             | Value                     |
| ----------------- | ------------------------- |
| Subnet name       | two-tier-private-subnet-1 |
| Availability Zone | ap-south-1a               |
| IPv4 CIDR         | 10.0.2.0/24               |

Steps:

1. Open VPC → Subnets.
2. Click Create subnet.
3. Select `two-tier-vpc`.
4. Enter the above configuration.
5. Create subnet.
6. Keep auto-assign public IPv4 disabled.

## Step 1.5 – Create Private Subnet 2

### Configuration

| Field             | Value                     |
| ----------------- | ------------------------- |
| Subnet name       | two-tier-private-subnet-2 |
| Availability Zone | ap-south-1b               |
| IPv4 CIDR         | 10.0.3.0/24               |

Steps:

1. Open VPC → Subnets.
2. Click Create subnet.
3. Select `two-tier-vpc`.
4. Select a different Availability Zone from private subnet 1.
5. Enter the CIDR.
6. Create subnet.
7. Keep auto-assign public IPv4 disabled.

**Important:** If ap-south-1b is not available, use another available Mumbai Availability Zone. The two private subnets must be in different Availability Zones.

## Step 1.6 – Create Public Route Table

### What is a Route Table?

A route table controls where network traffic from a subnet is directed.

### AWS Console Steps

1. Open VPC → Route Tables.
2. Click Create route table.

### Configuration

| Field | Value              |
| ----- | ------------------ |
| Name  | two-tier-public-rt |
| VPC   | two-tier-vpc       |

3. Click Create route table.
4. Select the new route table.
5. Open Routes.
6. Click Edit routes.
7. Add this route:

| Destination | Target       |
| ----------- | ------------ |
| 0.0.0.0/0   | two-tier-igw |

8. Save changes.

AWS automatically creates the local route:

`10.0.0.0/16 → local`

### Associate Public Subnet

1. Open Subnet associations.
2. Click Edit subnet associations.
3. Select `two-tier-public-subnet-1`.
4. Save associations.

## Step 1.7 – Create Private Route Table

### Configuration

| Field | Value               |
| ----- | ------------------- |
| Name  | two-tier-private-rt |
| VPC   | two-tier-vpc        |

Steps:

1. Open VPC → Route Tables.
2. Click Create route table.
3. Enter the configuration.
4. Create route table.
5. Open Routes.

The private route table should contain only:

`10.0.0.0/16 → local`

Do not add an Internet Gateway route.

### Associate Private Subnets

1. Open Subnet associations.
2. Click Edit subnet associations.
3. Select:
   - `two-tier-private-subnet-1`
   - `two-tier-private-subnet-2`
4. Save associations.

**Why don't we use a NAT Gateway?**

For this initial project, the RDS database does not need outbound internet access. Avoiding a NAT Gateway also avoids its additional cost.

---

# PHASE 2 – SECURITY GROUP CONFIGURATION

## Step 1.8 – Create Web Security Group

### What is a Security Group?

A Security Group is a virtual firewall that controls inbound and outbound traffic for AWS resources.

### AWS Console Steps

1. Open VPC → Security Groups.
2. Click Create security group.

### Configuration

| Field       | Value                                    |
| ----------- | ---------------------------------------- |
| Name        | two-tier-web-sg                          |
| Description | Security group for Apache PHP web server |
| VPC         | two-tier-vpc                             |

### Inbound Rules

| Type | Protocol | Port | Source    |
| ---- | -------- | ---- | --------- |
| SSH  | TCP      | 22   | My IP     |
| HTTP | TCP      | 80   | 0.0.0.0/0 |

Keep the default outbound rule allowing all traffic.

Click Create security group.

## Step 1.9 – Create Database Security Group

### Configuration

| Field       | Value                        |
| ----------- | ---------------------------- |
| Name        | two-tier-db-sg               |
| Description | Security group for RDS MySQL |
| VPC         | two-tier-vpc                 |

### Inbound Rule

| Type         | Protocol | Port | Source          |
| ------------ | -------- | ---- | --------------- |
| MySQL/Aurora | TCP      | 3306 | two-tier-web-sg |

Select the web security group as the source.

Do not use `0.0.0.0/0` for database access.

Keep the default outbound rule.

---

# PHASE 3 – DATABASE SUBNET GROUP

## Step 1.10 – Create RDS DB Subnet Group

### What is a DB Subnet Group?

A DB subnet group tells Amazon RDS which VPC subnets it can use when creating a database.

RDS requires subnets in at least two Availability Zones for a DB subnet group.

### AWS Console Steps

1. Open Amazon RDS.
2. Select Subnet groups.
3. Click Create DB subnet group.

### Configuration

| Field       | Value                                     |
| ----------- | ----------------------------------------- |
| Name        | two-tier-db-subnet-group                  |
| Description | Private subnet group for student database |
| VPC         | two-tier-vpc                              |

### Select Availability Zones

- ap-south-1a
- ap-south-1b

### Select Subnets

- two-tier-private-subnet-1 – 10.0.2.0/24
- two-tier-private-subnet-2 – 10.0.3.0/24

Click Create.

### Verification

Open Subnet groups and confirm:

- The subnet group exists.
- It belongs to `two-tier-vpc`.
- Both private subnets are listed.
- The subnets belong to different Availability Zones.

---

# PHASE 4 – LAUNCH EC2 WEB SERVER

## Step 2.1 – Launch EC2 Instance

### What is EC2?

Amazon EC2 provides virtual servers in the AWS cloud.

We use EC2 to host Apache and our PHP application.

### AWS Console Steps

1. Search for EC2.
2. Open Instances.
3. Click Launch instances.

### Step 2.2 – Instance Configuration

| Field         | Value                               |
| ------------- | ----------------------------------- |
| Name          | two-tier-web-server                 |
| AMI           | Ubuntu Server 24.04 LTS             |
| Architecture  | 64-bit x86                          |
| Instance type | t3.micro, if eligible and available |
| Key pair      | two-tier-key                        |

Create a new key pair:

- Name: `two-tier-key`
- Type: RSA
- Format: `.pem`

Download the key and store it securely.

Never upload the private key to GitHub.

### Step 2.3 – Network Settings

| Field                 | Value                    |
| --------------------- | ------------------------ |
| VPC                   | two-tier-vpc             |
| Subnet                | two-tier-public-subnet-1 |
| Auto-assign public IP | Enable                   |
| Security Group        | two-tier-web-sg          |

### Step 2.4 – Storage

| Field       | Value                |
| ----------- | -------------------- |
| Volume type | gp3                  |
| Size        | 8 GiB                |
| Encryption  | Enable, if available |

### Step 2.5 – Launch

1. Review the configuration.
2. Click Launch instance.
3. Wait for Instance state: Running.
4. Wait for both status checks to pass.

## Step 2.6 – Connect to EC2

Open the instance details.

Select Connect.

You can use EC2 Instance Connect if supported, or SSH from your computer.

Example SSH commands:

```bash
chmod 400 two-tier-key.pem

ssh -i two-tier-key.pem ubuntu@YOUR_PUBLIC_IP
```

Replace `YOUR_PUBLIC_IP` with your EC2 public IPv4 address.

### Verification

```bash
whoami
```

Expected output:

```text
ubuntu
```

Check Ubuntu version:

```bash
cat /etc/os-release
```

---

# PHASE 5 – INSTALL APACHE AND PHP

## Step 3.1 – Update Ubuntu

```bash
sudo apt update
sudo apt upgrade -y
```

## Step 3.2 – Install Apache

```bash
sudo apt install apache2 -y
```

Start Apache:

```bash
sudo systemctl start apache2
```

Enable Apache on startup:

```bash
sudo systemctl enable apache2
```

Check status:

```bash
sudo systemctl status apache2
```

Expected:

`active (running)`

## Step 3.3 – Test Apache

Open your browser:

```text
http://YOUR_PUBLIC_IP
```

You should see the Apache Ubuntu default page.

If it does not load, check:

- EC2 is running.
- EC2 has a public IPv4 address.
- Public subnet has a route to the Internet Gateway.
- Web security group allows TCP port 80.

## Step 3.4 – Install PHP

```bash
sudo apt install php libapache2-mod-php php-mysql -y
```

Check PHP:

```bash
php -v
```

Check PHP modules:

```bash
php -m
```

Look for:

- mysqli
- PDO
- pdo_mysql

Restart Apache:

```bash
sudo systemctl restart apache2
```

## Step 3.5 – Test PHP

Create a temporary file:

```bash
sudo nano /var/www/html/info.php
```

Add:

```php
<?php
phpinfo();
?>
```

Save and open:

```text
http://YOUR_PUBLIC_IP/info.php
```

Confirm PHP is working.

**Security:** Remove this file immediately after testing because it exposes server configuration.

```bash
sudo rm /var/www/html/info.php
```

---

# PHASE 6 – CREATE AMAZON RDS MYSQL DATABASE

## Step 4.1 – Create RDS Database

### What is Amazon RDS?

Amazon Relational Database Service is a managed database service. AWS handles tasks such as database infrastructure provisioning, backups and maintenance options.

### AWS Console Steps

1. Open Amazon RDS.
2. Select Databases.
3. Click Create database.
4. Choose Standard create.
5. Select MySQL.

### Step 4.2 – Database Configuration

| Field             | Value                                   |
| ----------------- | --------------------------------------- |
| Creation method   | Standard create                         |
| Engine            | MySQL                                   |
| Edition           | MySQL Community                         |
| Engine version    | Supported MySQL 8.0 or 8.4              |
| Template          | Free tier, if eligible                  |
| DB identifier     | two-tier-mysql-db                       |
| Master username   | admin                                   |
| Credentials       | Self managed                            |
| Instance class    | db.t4g.micro, if eligible and available |
| Storage           | General Purpose SSD                     |
| Allocated storage | 20 GiB                                  |

Choose a strong master password and store it securely.

The Free Tier option and instance availability depend on account eligibility and current AWS offerings. Check the estimated cost before creating the database.

### Step 4.3 – Availability and Durability

Choose:

`Single-AZ DB instance deployment`

This is suitable for the initial learning project and avoids the extra cost of a Multi-AZ deployment.

### Step 4.4 – Connectivity

| Field            | Value                                    |
| ---------------- | ---------------------------------------- |
| Compute resource | Don't connect to an EC2 compute resource |
| VPC              | two-tier-vpc                             |
| DB subnet group  | two-tier-db-subnet-group                 |
| Public access    | No                                       |
| Security group   | two-tier-db-sg                           |
| Port             | 3306                                     |

Do not select the default security group.

### Step 4.5 – Additional Configuration

- Encryption: Enabled.
- Automated backups: Enable an appropriate retention period.
- Deletion protection: Enable if desired to protect against accidental deletion.
- Monitoring: Use a cost-appropriate setting.

Review the estimated costs and click Create database.

Wait until the database status is Available.

## Step 4.6 – Copy RDS Endpoint

1. Open RDS → Databases.
2. Select `two-tier-mysql-db`.
3. Open Connectivity & security.
4. Copy the endpoint.

Example format:

```text
two-tier-mysql-db.xxxxxxxxx.ap-south-1.rds.amazonaws.com
```

Your actual endpoint will be different.

Record:

- Endpoint
- Port: 3306
- Database username
- Database password

Never publish your database password.

---

# PHASE 7 – CONNECT EC2 TO RDS MYSQL

## Step 5.1 – Install MySQL Client

Connect to EC2.

Run:

```bash
sudo apt update
sudo apt install mysql-client -y
```

Check:

```bash
mysql --version
```

## Step 5.2 – Connect to RDS

```bash
mysql -h YOUR_RDS_ENDPOINT -P 3306 -u admin -p
```

Replace `YOUR_RDS_ENDPOINT` with your actual RDS endpoint.

Enter the password when prompted.

Expected:

```text
mysql>
```

## Step 5.3 – Create Database

```sql
CREATE DATABASE student_db;

SHOW DATABASES;

USE student_db;
```

## Step 5.4 – Create Students Table

```sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Step 5.5 – Insert Test Data

```sql
INSERT INTO students (name, email, course)
VALUES (
    'Tanmay',
    'tanmay@example.com',
    'Cloud Computing'
);
```

Check records:

```sql
SELECT * FROM students;
```

Exit:

```sql
EXIT;
```

---

# PHASE 8 – BUILD PHP STUDENT MANAGEMENT APPLICATION

## Step 6.1 – Create Application Directory

```bash
sudo mkdir -p /var/www/html/student-app
cd /var/www/html/student-app
```

The application will contain:

```text
student-app/
│
├── index.php
├── db.php
├── add.php
├── edit.php
├── delete.php
└── style.css
```

## Step 6.2 – Database Connection File

Create:

```bash
sudo nano db.php
```

Example learning configuration:

```php
<?php

$host = "YOUR_RDS_ENDPOINT";
$dbname = "student_db";
$username = "admin";
$password = "YOUR_DB_PASSWORD";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Database connection failed.");
}
?>
```

Replace the endpoint and password with your actual values.

**Security:** This is a basic learning example. For a production deployment, keep credentials outside the public web root and use AWS Secrets Manager or another secure secret-management approach. Do not commit credentials to GitHub.

## Step 6.3 – Create index.php

The homepage should:

1. Connect to the database.
2. Fetch all student records.
3. Display student details in a table.
4. Provide Add, Edit and Delete options.

Example database query:

```php
$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

Use `htmlspecialchars()` when displaying user-provided values.

## Step 6.4 – Create add.php

This page should:

1. Receive student details through POST.
2. Validate name, email and course.
3. Use a prepared SQL INSERT statement.
4. Redirect to the homepage after successful insertion.

## Step 6.5 – Create edit.php

This page should:

1. Receive the student ID.
2. Fetch the selected student's details.
3. Display the current values.
4. Accept updated details.
5. Use a prepared SQL UPDATE statement.

## Step 6.6 – Create delete.php

This page should delete the selected student record.

For production, implement deletion using POST requests and CSRF protection. Avoid deleting records through a simple GET link.

## Step 6.7 – Create style.css

Add basic CSS to make the application user-friendly:

- Header
- Navigation
- Student table
- Add student form
- Edit button
- Delete button
- Responsive layout

---

# PHASE 9 – FILE PERMISSIONS

Set ownership:

```bash
sudo chown -R ubuntu:www-data /var/www/html/student-app
```

Set directory permissions:

```bash
sudo find /var/www/html/student-app -type d -exec chmod 750 {} \;
```

Set file permissions:

```bash
sudo find /var/www/html/student-app -type f -exec chmod 640 {} \;
```

These permissions allow Apache to read the application files through its group membership without giving Apache unnecessary write access.

---

# PHASE 10 – TEST THE APPLICATION

Open:

```text
http://YOUR_PUBLIC_IP/student-app/
```

Test the following operations:

### Test 1 – View Students

- Homepage should load.
- Existing student records should appear.

### Test 2 – Add Student

- Add a new student.
- Check whether the record appears.

### Test 3 – Edit Student

- Update an existing student's course.
- Verify the updated information.

### Test 4 – Delete Student

- Delete a test record.
- Verify that it disappears from the homepage.

### Test 5 – Verify Database

Connect to MySQL:

```bash
mysql -h YOUR_RDS_ENDPOINT -P 3306 -u admin -p
```

Then:

```sql
USE student_db;

SELECT * FROM students;
```

All application changes should be reflected in the database.

---

# PHASE 11 – TROUBLESHOOTING

## Apache Problems

Check:

```bash
sudo systemctl status apache2
```

Restart:

```bash
sudo systemctl restart apache2
```

View error logs:

```bash
sudo tail -f /var/log/apache2/error.log
```

## PHP Problems

Check:

```bash
php -v
php -m
```

Restart Apache after installing PHP modules.

## RDS Connection Problems

Check:

1. RDS database status is Available.
2. EC2 and RDS are in the same VPC.
3. RDS is using the correct DB subnet group.
4. RDS is not publicly accessible.
5. RDS security group allows TCP 3306 from `two-tier-web-sg`.
6. EC2 is using `two-tier-web-sg`.
7. The correct endpoint and password are being used.

Test network connectivity:

```bash
nc -zv YOUR_RDS_ENDPOINT 3306
```

If netcat is not installed:

```bash
sudo apt install netcat-openbsd -y
```

## Disk and Memory Checks

```bash
df -h
free -h
```

---

# PHASE 12 – SECURITY IMPROVEMENTS

For a real production environment:

1. Keep RDS in private subnets.
2. Never expose MySQL port 3306 to the public internet.
3. Allow SSH only from trusted IP addresses.
4. Use HTTPS with a valid TLS certificate.
5. Store database credentials securely.
6. Use prepared statements.
7. Validate all user inputs.
8. Implement CSRF protection.
9. Avoid exposing PHP errors to users.
10. Enable appropriate database backups.
11. Use CloudWatch for monitoring.
12. Consider AWS Secrets Manager for credentials.

This project initially uses HTTP for learning purposes. Do not collect real personal information through an unsecured deployment.

---

# PHASE 13 – GITHUB DEPLOYMENT

## Step 13.1 – Create GitHub Repository

Repository name:

`two-tier-web-application-aws`

Description:

`Two-tier AWS web application using EC2, Apache, PHP and Amazon RDS MySQL.`

## Step 13.2 – Recommended Project Structure

```text
two-tier-web-application-aws/
│
├── application/
│   ├── index.php
│   ├── add.php
│   ├── edit.php
│   ├── delete.php
│   ├── db.php
│   └── style.css
│
├── database/
│   └── schema.sql
│
├── architecture/
│   └── architecture.png
│
├── screenshots/
│   ├── apache.png
│   ├── dashboard.png
│   └── database.png
│
├── .gitignore
└── README.md
```

Use a sample configuration file or environment variables instead of committing real database credentials.

Never upload:

- `.pem` private keys
- AWS credentials
- Database passwords
- Real production endpoints or secrets

## Step 13.3 – Push to GitHub

```bash
git init

git add .

git commit -m "Initial two tier application project"

git branch -M main

git remote add origin https://github.com/Tanmay1112004/two-tier-web-application-aws.git

git push -u origin main
```

---

# PHASE 14 – PROJECT VERIFICATION CHECKLIST

Use this checklist while practising.

## Networking

- [ ] VPC created
- [ ] Internet Gateway created and attached
- [ ] Public subnet created
- [ ] Private subnet 1 created
- [ ] Private subnet 2 created
- [ ] Public route table configured
- [ ] Private route table configured
- [ ] Public subnet association verified
- [ ] Both private subnet associations verified

## Security

- [ ] Web security group created
- [ ] SSH restricted to My IP
- [ ] HTTP allowed on port 80
- [ ] DB security group created
- [ ] MySQL port 3306 allowed only from web security group

## Database

- [ ] RDS DB subnet group created
- [ ] Both private subnets added
- [ ] MySQL database created
- [ ] Public access disabled
- [ ] Database security group selected
- [ ] Database status Available
- [ ] EC2-to-RDS connection tested

## Application

- [ ] EC2 instance launched
- [ ] Apache installed
- [ ] PHP installed
- [ ] MySQL client installed
- [ ] Student database created
- [ ] Students table created
- [ ] PHP database connection configured
- [ ] Add student tested
- [ ] View student tested
- [ ] Edit student tested
- [ ] Delete student tested

## Portfolio

- [ ] Architecture diagram added
- [ ] Screenshots captured
- [ ] README created
- [ ] Code pushed to GitHub
- [ ] No passwords or private keys committed

---

# PHASE 15 – INTERVIEW PREPARATION

## 1. Explain Your Project

"I built a two-tier web application on AWS. I created a custom VPC with public and private subnets. I launched an Ubuntu EC2 instance in the public subnet and installed Apache and PHP. I created an Amazon RDS MySQL database in private subnets. Then I connected the PHP application to RDS and developed a Student Management System with Create, Read, Update and Delete operations."

## 2. Why Did You Use EC2?

"I used EC2 to host the web application. It provides a virtual Linux server where I can install Apache, PHP and other required packages."

## 3. Why Did You Use RDS?

"I used Amazon RDS because it is a managed relational database service. AWS handles database infrastructure and provides backup and maintenance features."

## 4. Why Did You Create Public and Private Subnets?

"I placed the web server in the public subnet because users need to access the application through the internet. I placed the database in private subnets to prevent direct public access."

## 5. How Does EC2 Connect to RDS?

"The PHP application connects to RDS using the database endpoint, port 3306, username and password. The RDS security group allows database traffic only from the EC2 web server security group."

## 6. Why Did You Use Two Private Subnets?

"RDS DB subnet groups require subnets in at least two Availability Zones. This provides placement flexibility and supports database availability configurations."

## 7. What Happens If the Database Is Not Available?

"I first check the RDS status. Then I check the security group, endpoint, port, VPC and network connectivity. I also check the Apache and PHP error logs."

## 8. What Is the Difference Between a Public and Private Subnet?

"A public subnet has a route to an Internet Gateway. A private subnet does not have a direct route to an Internet Gateway."

## 9. What Is a Security Group?

"A Security Group is a virtual firewall that controls inbound and outbound traffic for AWS resources."

## 10. What Is CRUD?

"CRUD stands for Create, Read, Update and Delete. These are the four basic operations performed on application data."

---

# PHASE 16 – COST MANAGEMENT AND CLEANUP

AWS resources can incur charges. Check your AWS Billing dashboard and the pricing estimate before creating resources.

Important points:

- EC2 instance charges may continue while it is running.
- RDS storage, backups and database compute can incur charges.
- Public IPv4 addresses may incur charges.
- Snapshots and retained storage may incur charges.
- NAT Gateways and RDS Proxy can add costs.

When the project is no longer needed:

1. Save project screenshots and GitHub code.
2. Delete the RDS database after checking whether a final snapshot is required.
3. Terminate the EC2 instance.
4. Check for unused EBS volumes and snapshots.
5. Check for unused Elastic IP addresses.
6. Delete unused networking resources after dependent resources are removed.
7. Review AWS Billing to confirm remaining resources.

Stopping EC2 does not stop RDS charges. Stopping RDS is also not a permanent solution for avoiding database charges.

---

# FINAL PROJECT SUMMARY

**Project:** AWS Two-Tier Student Management System

**Frontend/Web Tier:** Apache + PHP on Ubuntu EC2

**Database Tier:** Amazon RDS MySQL

**Networking:** Custom VPC, public subnet, two private subnets, Internet Gateway and route tables

**Security:** Separate web and database security groups; private database access

**Application Features:** Add, View, Edit and Delete student records

**Portfolio Outcome:** A practical AWS cloud project demonstrating networking, Linux administration, EC2, RDS, PHP, MySQL and basic cloud security.

