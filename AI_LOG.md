# AI_LOG – LLM Slideshow

## 1. Introduction

Artificial Intelligence tools were used during the development of the LLM Slideshow project to assist with planning, coding, debugging and understanding the implementation.

AI assistance was used as a development support tool. The generated code and suggestions were reviewed and tested during implementation.

## 2. AI Tools Used

- ChatGPT – For coding assistance, debugging, project planning and documentation.

## 3. AI Interaction Log

| No. | Prompt / Request | AI Assistance | Result |
|---|---|---|---|
| 1 | Help me plan and develop a PHP-based visitor photo slideshow project. | Provided a project structure and development roadmap. | Used to organize the project. |
| 2 | Help me connect PHP with an SQLite database. | Provided PDO SQLite connection code and table creation logic. | SQLite connection was tested successfully. |
| 3 | Give me the complete code for the visitor upload page. | Generated PHP and HTML code for visitor registration and photo upload. | Used as the basis of the upload functionality. |
| 4 | Help me validate uploaded photographs. | Suggested image MIME validation, file size limits and allowed image formats. | Added validation to the upload process. |
| 5 | Help me create the slideshow page. | Provided HTML, CSS and JavaScript slideshow implementation. | Slideshow was tested and reported working. |
| 6 | The consent.php file is empty. Give me the complete corrected code. | Generated a complete consent withdrawal page. | Added the consent-management implementation. |
| 7 | Help me display photographs from the SQLite database. | Provided a PHP endpoint that retrieves eligible photographs as JSON. | Connected the database records to the slideshow. |
| 8 | I want to delete a photograph from my slideshow. | Discussed permanent deletion and hiding photographs as possible approaches. | Photo-management functionality remains pending selection and implementation. |

## 4. AI Mistakes and Corrections

### Mistake 1: Incorrect or Incomplete File Instructions

During development, there was confusion about whether `style.css` should be created as a folder or as a file.

**Correction:**
The project structure was clarified. `style.css` and `script.js` are individual files located directly inside the `assets` folder.

### Mistake 2: Incomplete Consent Page

During implementation, the `consent.php` file was found to be empty.

**Correction:**
A complete replacement implementation was generated, including visitor identification, CSRF validation, consent withdrawal and database insertion.

## 5. Human Verification and Testing

AI-generated code was not treated as automatically correct.

The following checks were performed during development:

- SQLite database connection was tested.
- Database tables were checked.
- Photo upload was tested.
- The upload test returned a successful result.
- The slideshow was opened and tested.
- The slideshow was reported as working.

Some additional features, including consent withdrawal, returning visitor identification and photo deletion, still require complete verification.

## 6. Role of AI in the Project

AI was used to:
- Understand technical requirements.
- Generate initial code.
- Explain PHP and database concepts.
- Troubleshoot implementation issues.
- Improve code structure.
- Prepare project documentation.

The final implementation and testing remain the responsibility of the project developer.

## 7. Conclusion

AI assistance helped speed up development and made it easier to understand the technologies used in the project.

The generated suggestions were reviewed, corrected where necessary and tested during implementation.