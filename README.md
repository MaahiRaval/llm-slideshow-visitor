# LLM Slideshow – Visitor Photo Slideshow System

## 1. Project Overview

LLM Slideshow is a web-based Visitor Photo Slideshow System developed using PHP, HTML, CSS, JavaScript and SQLite.

The main purpose of this project is to allow visitors to upload their photographs through a web application. Once uploaded, the photographs are automatically displayed in a slideshow on a computer or smart TV.

The system also stores visitor information and uploaded photographs so that previously uploaded photographs can be displayed again when the visitor returns.

## 2. Problem Statement

At events, exhibitions, parties and other gatherings, visitors often take photographs that they would like to share and display.

Manually collecting and displaying these photographs can be time-consuming.

The proposed system provides a simple solution where visitors can enter their details, upload photographs and have their photographs automatically displayed in a slideshow.

## 3. Objectives

- To develop a web-based photo uploading system.
- To collect visitor information such as name and email address.
- To allow visitors to upload multiple photographs.
- To validate uploaded files for security.
- To store visitor details and photographs in a database.
- To automatically display uploaded photographs in a slideshow.
- To display previously uploaded photographs for returning visitors.
- To provide a consent mechanism for displaying photographs publicly.
- To make the slideshow accessible through a browser on a computer or smart TV.

## 4. Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Structure of web pages |
| CSS | Styling and layout |
| JavaScript | Slideshow functionality and interactions |
| PHP | Server-side processing |
| SQLite | Database management |
| XAMPP | Local development server |
| Visual Studio Code | Code editor |

## 5. Main Features

### 5.1 Visitor Registration
Visitors enter their name and email address before uploading photographs.

### 5.2 Multiple Photo Upload
Visitors can select and upload multiple photographs through the upload form.

### 5.3 File Validation
The system checks uploaded photographs for:
- Allowed image formats: JPEG, PNG and WebP.
- Maximum file size of 5 MB per image.
- Maximum of 8 selected files per upload.

### 5.4 Database Storage
Visitor details, photo filenames and consent information are stored in an SQLite database.

### 5.5 Automatic Slideshow
Uploaded photographs are displayed automatically in a slideshow.

### 5.6 Slideshow Controls
The slideshow includes:
- Previous photo.
- Next photo.
- Automatic photo changing.
- Full-screen display.
- Visitor name and photo counter.

### 5.7 Returning Visitors
The system uses visitor email information to identify an existing visitor and associate new photographs with the existing visitor record. A visitor token is also used for the consent-management functionality.

### 5.8 Consent Management
Visitors can provide permission for their photographs to appear in the public slideshow. A consent withdrawal page is provided.

## 6. System Requirements

### Hardware Requirements
- Computer or laptop.
- Minimum 4 GB RAM recommended.
- Sufficient storage for uploaded photographs.
- Internet browser or local network access for display.

### Software Requirements
- Windows operating system.
- XAMPP.
- PHP with PDO SQLite support.
- SQLite database.
- Visual Studio Code.
- Google Chrome or another modern web browser.

## 7. Project Folder Structure

```text
llm slideshow/
│
├── assets/
│   ├── style.css
│   └── script.js
│
├── database/
│   └── visitor_slideshow.db
│
├── uploads/
│   └── uploaded photographs
│
├── Documentation/
│   ├── README.md
│   ├── ASSUMPTIONS.md
│   ├── ARCHITECTURE.md
│   ├── AI_LOG.md
│   └── TESTING.md
│
├── database.php
├── index.php
├── upload.php
├── photos.php
├── slideshow.php
├── consent.php
└── test-db.php
```

## 8. Installation and Setup

1. Install XAMPP.
2. Start Apache from the XAMPP Control Panel.
3. Open the project folder in Visual Studio Code.
4. Place the project folder inside:

   `C:\xampp\htdocs\`

5. Ensure the project folder is named `llm slideshow`.
6. Open the following address in a browser:

   `http://localhost/llm%20slideshow/`

7. The SQLite database is created and initialized through the PHP database connection file when the application runs.

## 9. How to Use the Application

### Step 1: Open the Website
Open the application using the localhost URL.

### Step 2: Enter Visitor Details
Enter your name and email address.

### Step 3: Select Photographs
Choose the photographs you want to upload.

### Step 4: Provide Consent
Select the consent checkbox to permit your photographs to be displayed in the slideshow.

### Step 5: Upload Photographs
Submit the form. PHP validates and processes the uploaded files.

### Step 6: View the Slideshow
Open the slideshow page to view uploaded photographs.

### Step 7: Returning Visitor
A returning visitor can use the same email address to associate new photographs with their existing visitor record.

## 10. Database Information

The application uses SQLite.

Database filename:

`visitor_slideshow.db`

The database contains three main tables:

**Visitors**
Stores visitor information.

**Photos**
Stores information about uploaded photographs and their associated visitors.

**Consents**
Stores visitor permission information.

A more detailed database explanation is provided in `ARCHITECTURE.md`.

## 11. Security and Privacy

The application includes the following basic security measures:

- Image file type validation.
- File size restrictions.
- Randomized filenames for uploaded photographs.
- Prepared SQL statements.
- Visitor consent records.
- CSRF tokens for relevant form submissions.

The current version is a local academic prototype. Additional security measures are necessary before public deployment.

## 12. Limitations

- The application currently runs using a local XAMPP server.
- Email ownership is not verified.
- Visitor identification using email is not equivalent to verified identity.
- The application requires additional security hardening before internet deployment.
- Concurrent upload performance has not yet been fully tested.
- Photo deletion and management functionality is still pending implementation.

## 13. Future Scope

- Add an administrator dashboard.
- Add individual photo deletion.
- Add visitor photo-management options.
- Improve authentication and authorization.
- Add cloud-based photo storage.
- Support larger events and multiple simultaneous users.
- Improve slideshow customization.
- Add QR-code-based photo uploading.
- Deploy the application to a public hosting platform.

## 14. Conclusion

The LLM Slideshow project provides a simple and convenient solution for collecting and displaying visitor photographs.

It combines PHP, SQLite, HTML, CSS and JavaScript to create a web-based system that supports visitor registration, photo uploads, database storage, consent management and automatic slideshow presentation.

The project demonstrates the practical application of web development, database management and client-server communication concepts.