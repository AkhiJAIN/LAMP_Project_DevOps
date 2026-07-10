# 🚀 Automated LAMP Stack Deployment on AWS using Terraform & Ansible


## 📌 Project Overview

This project demonstrates the complete automation of a PHP-based Voting Application deployment on AWS EC2. Terraform is used for infrastructure provisioning, while Ansible automates the configuration of the LAMP stack including Apache, PHP, MySQL database setup, user management, and application deployment.

The project follows Infrastructure as Code (IaC) and Configuration Management practices to create a repeatable and automated deployment workflow.


---

# 🏗️ Architecture


```text
Developer Machine
        |
        |
        v
    Terraform
        |
        |
        v
   AWS EC2 Instance
        |
        |
        v
     Ansible
        |
        |
+---------------------------+
| Ubuntu Server             |
|                           |
| Apache Web Server         |
| PHP Voting Application    |
| MySQL Database            |
|                           |
| Database : voting         |
| Table    : votes          |
+---------------------------+
```

---

# 🛠️ Technologies Used

- AWS EC2
- Terraform
- Ansible
- Apache2
- PHP
- MySQL 8.4
- Linux
- Git & GitHub


---

# 📂 Project Structure


```text
LAMP/
│
├── ansible/
│   │
│   ├── inv
│   └── myplay.yml
│
├── application/
│   │
│   ├── index.php
│   ├── vote.php
│   ├── results.php
│   ├── db.php
│   └── style.css
│
├── database/
│   │
│   └── database.sql
│
├── terraform/
│   │
│   ├── provider.tf
│   ├── ec2.tf
│   ├── variables.tf
│   └── outputs.tf
│
├── images/
│
├── .gitignore
└── README.md
```

---

# ⚙️ Terraform Infrastructure Automation


Terraform provisions AWS infrastructure including:

- EC2 Instance
- Security Groups
- SSH Access Configuration


Initialize Terraform:

```bash
terraform init
```


Validate configuration:

```bash
terraform validate
```


View execution plan:

```bash
terraform plan
```


Create infrastructure:

```bash
terraform apply
```


---

# ⚙️ Ansible Configuration Automation


Check server connectivity:


```bash
ansible all -i inv -m ping
```


Successful output:


```json
{
    "ping": "pong"
}
```


Run Ansible playbook:


```bash
ansible-playbook -i inv myplay.yml
```


---

# 🔥 Ansible Automation Tasks


The playbook automatically performs:


✔ Install Apache2

✔ Install PHP

✔ Install MySQL Server

✔ Start required services

✔ Create MySQL Database

✔ Create MySQL User

✔ Configure permissions

✔ Create database tables

✔ Deploy PHP Application

✔ Restart Apache Server


---

# 🗄️ Database Configuration


Database Name:


```sql
voting
```


Table:


```sql
votes
```


Schema:


| Column | Data Type |
|---|---|
| id | INT AUTO_INCREMENT |
| candidate | VARCHAR(50) |


---

# 📸 Application Screenshots


## 🗳️ Voting Application Page


![Voting Application](images/Screenshot%202026-07-10%20111559.png)


---


## 📊 Live Voting Result


![Voting Results](images/Screenshot%202026-07-10%20120055.png)


---


## 📁 Project Folder Structure


![Project Structure](images/Screenshot%202026-07-10%20190252.png)


---

# 🔐 Security Practices


Implemented security practices:


- SSH key based authentication
- Private keys excluded from Git
- Terraform state protection
- Proper MySQL user privileges


Example `.gitignore` protection:


```text
*.pem
*.key
*.tfstate
.terraform/
*.log
```

---

# 🚀 Deployment Flow


```text
Write Terraform Code

        ↓

Provision AWS Infrastructure

        ↓

Run Ansible Playbook

        ↓

Install LAMP Stack

        ↓

Deploy PHP Application

        ↓

Access Application using EC2 Public IP
```


---

# 🌐 Application Access


After successful deployment:


```text
http://EC2_PUBLIC_IP
```


Example:


```text
http://13.206.197.37
```


---

# 📌 Final Result


Successfully automated a complete LAMP stack deployment on AWS using Terraform and Ansible.

This project demonstrates:

- Infrastructure as Code (IaC)
- Configuration Management
- Cloud Automation
- Application Deployment Automation


---

# 👨‍💻 Author


**Akhilesh Vanakundre**


DevOps Engineer

AWS | Linux | Terraform | Ansible | Docker | Kubernetes
