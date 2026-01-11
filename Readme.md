# Mini Blog Application (PHP & MySQL)

A simple and secure **Mini Blog Application** built using **Core PHP**, **MySQL**, and **modern responsive UI** principles.  
This project allows users to register, log in, create blog posts, interact through likes and comments, and manage their profile with a profile picture.

The application follows real-world PHP development practices such as authentication, authorization, prepared statements, and clean UI structure.

---

## 🚀 Features

### 🔐 Authentication & Authorization
- User registration and login system
- Secure password hashing
- Session-based authentication
- Protected routes for logged-in users only
- Secure logout system

### 📝 Blog Posts
- Create, edit, and delete blog posts
- Only the post owner can edit or delete their posts
- Blog-style layout with modern typography
- Post titles and formatted content display

### ❤️ Like System
- Users can like a post only once
- Like count displayed on each post
- Prevents duplicate likes using database constraints

### 💬 Comment System
- Add comments on posts
- Edit and delete own comments only
- Comments displayed in chronological order

### 👤 User Profile
- Facebook-style profile page
- Profile picture upload (JPEG/PNG only)
- Profile picture shown on posts and comments
- Displays user’s posts and account creation date
- Fully responsive profile layout

### 🔍 Search
- Search posts by:
  - Post title
  - Post content
  - Username
- Displays friendly message when no results are found

### 🛡️ Security Features
- Prepared statements to prevent SQL Injection
- Output escaping to prevent XSS attacks
- File upload validation:
  - Image type validation
  - File size restriction
- Session handling for secure access control

### 🎨 UI / UX
- Clean, blog-style UI (not app-like)
- Responsive design for mobile, tablet, and desktop
- Sticky navigation bar
- Modern typography and spacing
- Human-designed layout inspired by real blogs

---

## ⚙️ Technologies Used

- PHP (Core PHP)
- MySQL
- HTML5
- CSS3 (Responsive Design)
- JavaScript (minimal)
- Bootstrap 

---

## 🧩 Installation Steps

1. **Clone the Repository**
   ```bash
   git clone https://github.com/Hurerah41/BlogApp-PHP.git

2. **Move Project to XAMPP**
   C:\xampp\htdocs\mini-blog-app

3.**Create Database**
   Open phpMyAdmin
   Create a database named:
    mini_blog
4.**Import Database**
   Import the provided .sql file into the mini_blog database
   Configure Database Connection
   Open:
   includes/config.php
   Update database credentials if required

5.**Create Upload Folder**
mini-blog-app/uploads/
Add a default image:
default.png
Run the Application

Open browser and go to:
http://localhost/mini-blog-app/

