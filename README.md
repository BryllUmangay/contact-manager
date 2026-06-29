# 🐳 Contact Manager – Docker Deployment

A simple **PHP & MySQL Contact Manager** containerized with **Docker** and **Docker Compose**. This project demonstrates how to package, deploy, and manage a multi-container web application on an Ubuntu Linux server.

---

## 📖 Project Overview

The Contact Manager is a CRUD (Create, Read, Delete) web application that allows users to manage contact information. The application uses **PHP 8.2 with Apache** as the web server and **MySQL 8.0** as the database. Both services are deployed using Docker containers to ensure portability and consistency across environments.

This project was developed as part of the **Docker Architecture and Core Concepts** module in the Viettel Cybersecurity Training Program.

---

## 🎯 Learning Objectives

* Understand Docker architecture and containerization
* Deploy a multi-container application using Docker Compose
* Configure communication between application and database containers
* Build custom Docker images using a Dockerfile
* Manage persistent database storage using Docker volumes
* Deploy a web application on an Ubuntu Linux server

---

## 🛠 Technology Stack

| Component               | Technology              |
| ----------------------- | ----------------------- |
| Frontend                | HTML5, CSS3             |
| Backend                 | PHP 8.2 + Apache        |
| Database                | MySQL 8.0               |
| Containerization        | Docker, Docker Compose  |
| Version Control         | Git & GitHub            |
| Operating System        | Ubuntu Server 22.04 LTS |
| Development Environment | Visual Studio Code      |

---

## 📂 Project Structure

```text
contact-manager/
│
├── init/
│   └── schema.sql              # Database initialization script
│
├── Dockerfile                  # Builds PHP + Apache image
├── docker-compose.yml          # Multi-container configuration
├── .dockerignore               # Ignore unnecessary files
│
├── config.php                  # Database connection
├── index.php                   # Homepage
├── add.php                     # Add contact
├── delete.php                  # Delete contact
├── style.css                   # User interface styling
│
└── README.md
```

---

# 🏗 Docker Architecture

```text
                    User Browser
                          │
                          ▼
                 http://SERVER-IP:8080
                          │
                          ▼
                Docker Host (Ubuntu VM)
                          │
          ┌───────────────┴───────────────┐
          │                               │
          ▼                               ▼
    PHP + Apache Container         MySQL Container
        (Web Server)                  (Database)
          │                               │
          └───────────────┬───────────────┘
                          ▼
                  Docker Bridge Network
```

---

# 🚀 Deployment Guide

## Step 1 – Clone the Repository

```bash
git clone https://github.com/BryllUmangay/contact-manager.git
cd contact-manager
```

---

## Step 2 – Install Docker

```bash
sudo apt update
sudo apt install -y docker.io

sudo systemctl enable docker
sudo systemctl start docker
```

Verify installation:

```bash
docker --version
```

---

## Step 3 – Install Docker Compose

```bash
sudo apt install -y curl

sudo curl -L \
"https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" \
-o /usr/local/bin/docker-compose

sudo chmod +x /usr/local/bin/docker-compose
```

Verify installation:

```bash
docker-compose --version
```

---

## Step 4 – Build Containers

```bash
docker-compose up -d --build
```

Docker Compose will:

* Build the PHP image
* Download the MySQL image
* Create the Docker network
* Create persistent Docker volumes
* Start both containers

---

## Step 5 – Verify Containers

```bash
docker ps
```

Expected containers:

* contact-manager-web
* contact-manager-db

---

## Step 6 – Access the Application

Get the Ubuntu server IP address:

```bash
hostname -I
```

Open your browser:

```
http://<SERVER-IP>:8080
```

---

# 💾 Database Initialization

On the first startup, Docker automatically executes:

```
init/schema.sql
```

This script:

* Creates the database
* Creates the contacts table
* Initializes the required schema

---

# 📦 Docker Components

| File               | Description                                   |
| ------------------ | --------------------------------------------- |
| Dockerfile         | Builds the custom PHP + Apache image          |
| docker-compose.yml | Defines web and database services             |
| schema.sql         | Creates database tables automatically         |
| config.php         | Connects PHP to MySQL                         |
| .dockerignore      | Excludes unnecessary files during image build |

---

# 📋 Application Features

* Add new contacts
* Display all contacts
* Delete contacts
* Responsive interface
* Persistent database storage
* Automatic database initialization

---

# 🛜 Networking

Docker creates an isolated bridge network that allows containers to communicate securely.

Example:

```
Browser
     │
     ▼
Port 8080
     │
     ▼
Apache Container
     │
Docker Network
     │
     ▼
MySQL Container
```

The database container is **not exposed** directly to users.

---

# 📁 Persistent Storage

The MySQL container stores data inside a Docker volume.

Benefits:

* Data survives container restarts
* Containers can be recreated without losing records
* Easy backup and migration

---

# 📝 Useful Docker Commands

## View running containers

```bash
docker ps
```

## View logs

```bash
docker-compose logs -f
```

## Stop containers

```bash
docker-compose down
```

## Restart containers

```bash
docker-compose up -d --build
```

## Enter the web container

```bash
docker exec -it contact-manager-web bash
```

## Enter the database container

```bash
docker exec -it contact-manager-db bash
```

---

# 🔍 Troubleshooting

### Port already in use

```bash
sudo lsof -i :8080
```

---

### Containers not running

```bash
docker ps -a
docker-compose logs
```

---

### Database connection failed

Verify:

* MySQL container is running
* Database credentials in `config.php`
* Docker network is active

---

# 📚 Learning Outcomes

Through this project, I gained practical experience with:

* Docker architecture
* Docker Compose
* Container networking
* Docker volumes
* Image creation
* Multi-container deployment
* PHP and MySQL integration
* Linux server administration

---

# 📜 License

This project was created for educational purposes 

Feel free to use and modify it for learning purposes.
