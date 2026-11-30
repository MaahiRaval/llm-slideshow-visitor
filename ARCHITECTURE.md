# ARCHITECTURE – LLM Slideshow

## 1. Introduction

The LLM Slideshow application follows a simple client-server architecture.

The visitor interacts with the frontend through a web browser. PHP handles server-side processing, while SQLite stores visitor information, uploaded photo records and consent information.

JavaScript controls the slideshow presentation and communicates with the PHP backend to retrieve photographs.

## 2. Technology Stack

| Layer | Technology | Responsibility |
|---|---|---|
| Presentation | HTML | Page structure |
| Styling | CSS | Visual appearance |
| Client-side logic | JavaScript | Slideshow controls |
| Backend | PHP | Form handling and server processing |
| Database | SQLite | Persistent data storage |
| Web server | Apache | Serving the application |
| Development environment | XAMPP | Local server environment |

## 3. High-Level Architecture

The application contains four main components:

1. Visitor Interface
2. PHP Backend
3. SQLite Database
4. Photo Storage

### Architecture Diagram

```mermaid
flowchart TD
    A[Visitor / User] --> B[Web Browser]
    B --> C[Visitor Interface]
    C --> D[PHP Backend]

    D --> E[Input Validation]
    E --> F[SQLite Database]
    E --> G[Uploads Folder]

    F --> H[Visitor Records]
    F --> I[Photo Records]
    F --> J[Consent Records]

    B --> K[Slideshow Interface]
    K --> L[JavaScript]
    L --> M[photos.php]
    M --> F
    M --> G
    G --> K
```

## 4. Application Components

### 4.1 index.php

This is the main visitor interface.

Responsibilities:
- Display the visitor registration form.
- Collect visitor name and email address.
- Allow visitors to select photographs.
- Collect consent for public photo display.
- Provide navigation to other application pages.

### 4.2 upload.php

This file handles the photograph upload process.

Responsibilities:
- Receive form data.
- Validate visitor information.
- Check consent submission.
- Validate the uploaded image files.
- Check file size and image type.
- Generate unique filenames.
- Store photographs in the uploads directory.
- Insert visitor and photograph information into SQLite.

### 4.3 database.php

This file establishes the SQLite database connection.

Responsibilities:
- Create the database directory if required.
- Connect to the SQLite database using PDO.
- Enable exception-based database error handling.
- Enable foreign key support.
- Create the required database tables if they do not exist.

### 4.4 photos.php

This file provides photograph information to the slideshow.

Responsibilities:
- Retrieve photo records from SQLite.
- Join photographs with visitor information.
- Check the latest consent status.
- Return eligible photograph information in JSON format.

### 4.5 slideshow.php

This file provides the slideshow interface.

Responsibilities:
- Display the slideshow screen.
- Provide previous and next controls.
- Provide a full-screen option.
- Display visitor and photo information.

### 4.6 assets/script.js

This JavaScript file controls slideshow behaviour.

Responsibilities:
- Retrieve photographs from `photos.php`.
- Update the displayed photograph.
- Change photographs automatically.
- Support previous and next navigation.
- Update the photo counter.
- Support full-screen viewing.
- Refresh the photograph list periodically.

### 4.7 assets/style.css

This file controls the application's visual design.

Responsibilities:
- Style visitor forms.
- Style buttons and input fields.
- Create slideshow layouts.
- Support responsive presentation.

### 4.8 consent.php

This file manages consent withdrawal.

Responsibilities:
- Identify the visitor using the visitor token.
- Display the visitor's information.
- Allow the visitor to withdraw permission.
- Record withdrawal in the consent table.

## 5. Database Design

The SQLite database contains three primary tables.

### 5.1 Visitors Table

| Column | Data Type | Description |
|---|---|---|
| id | INTEGER | Primary key |
| name | TEXT | Visitor name |
| email | TEXT | Unique visitor email |
| created_at | DATETIME | Visitor registration time |
| visitor_token | TEXT | Token used for visitor identification |

### 5.2 Photos Table

| Column | Data Type | Description |
|---|---|---|
| id | INTEGER | Primary key |
| visitor_id | INTEGER | Foreign key referencing visitors |
| filename | TEXT | Stored photograph filename |
| uploaded_at | DATETIME | Upload date and time |

### 5.3 Consents Table

| Column | Data Type | Description |
|---|---|---|
| id | INTEGER | Primary key |
| visitor_id | INTEGER | Foreign key referencing visitors |
| permission | INTEGER | 1 = permitted, 0 = withdrawn |
| consent_date | DATETIME | Date and time of consent record |

## 6. Database Relationships

- One visitor can upload multiple photographs.
- One visitor can have multiple consent records.
- Each photograph belongs to one visitor.
- Each consent record belongs to one visitor.

### Entity Relationship Diagram

```mermaid
erDiagram
    VISITORS ||--o{ PHOTOS : uploads
    VISITORS ||--o{ CONSENTS : provides

    VISITORS {
        INTEGER id PK
        TEXT name
        TEXT email
        DATETIME created_at
        TEXT visitor_token
    }

    PHOTOS {
        INTEGER id PK
        INTEGER visitor_id FK
        TEXT filename
        DATETIME uploaded_at
    }

    CONSENTS {
        INTEGER id PK
        INTEGER visitor_id FK
        INTEGER permission
        DATETIME consent_date
    }
```

## 7. Application Workflow

### 7.1 New Visitor Workflow

1. Visitor opens the application.
2. Visitor enters their name and email address.
3. Visitor selects photographs.
4. Visitor gives permission for public display.
5. The form is submitted to `upload.php`.
6. PHP validates the submitted information.
7. Valid photographs are saved in the uploads directory.
8. Visitor information is stored in SQLite.
9. Photograph records are inserted into the photos table.
10. Consent information is stored.
11. Photographs become eligible for slideshow display.

### 7.2 Returning Visitor Workflow

1. Returning visitor opens the application.
2. Visitor enters the previously used email address.
3. The system searches for an existing visitor record.
4. If found, the existing visitor record is reused.
5. New photographs are associated with that visitor.
6. Consent is recorded for the new submission.
7. Eligible photographs can appear in the slideshow.

### 7.3 Slideshow Workflow

1. The display device opens `slideshow.php`.
2. JavaScript requests photo information from `photos.php`.
3. PHP retrieves eligible photographs from SQLite.
4. The latest consent record is checked.
5. Photo information is returned as JSON.
6. JavaScript displays photographs.
7. The slideshow changes photographs automatically.
8. The photo list is refreshed periodically.

### 7.4 Consent Withdrawal Workflow

1. Visitor opens `consent.php`.
2. The system checks the visitor token.
3. The visitor submits the withdrawal form.
4. PHP validates the request.
5. A new consent record with permission value 0 is inserted.
6. The latest consent record is used when determining slideshow eligibility.

## 8. Data Storage

The application uses two types of storage:

**Database Storage**
- Visitor details.
- Photograph filenames.
- Consent records.

**File Storage**
- Actual uploaded photographs are stored in the `uploads` directory.

The database stores the photograph filename rather than the complete image itself.

## 9. Security Architecture

The current implementation includes:
- Server-side file validation.
- Allowed image MIME type checking.
- Upload size limits.
- Randomized filenames.
- PDO prepared statements.
- CSRF protection on relevant forms.
- Consent-based slideshow filtering.

Additional security measures are recommended before public deployment, including stronger administrator authentication, protected image delivery, secure session configuration and upload abuse prevention.

## 10. Conclusion

The architecture separates the frontend, backend, database and file storage responsibilities.

This separation makes the application easier to understand, maintain and extend. The system can also be improved in the future by introducing administrator management, stronger visitor verification and cloud storage.