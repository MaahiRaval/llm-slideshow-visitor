# ASSUMPTIONS – LLM Slideshow

## 1. Introduction

This document describes the assumptions considered during the development of the LLM Slideshow – Visitor Photo Slideshow System.

Since certain requirements may not specify every technical detail, assumptions have been made to ensure that the application can be developed and tested successfully.

## 2. Visitor Identification

- Every visitor is required to provide a name and email address.
- The email address is used to identify returning visitors.
- If a visitor uploads photographs again using an existing email address, the new photographs are associated with the existing visitor record.
- Email addresses are assumed to be unique for each visitor.
- The system does not currently verify whether the email address belongs to the visitor.
- A visitor token is also used for consent-related identification where configured.

## 3. Photo Upload Assumptions

- Visitors can upload multiple photographs in one submission.
- A maximum of 8 photographs is allowed per upload.
- Each photograph must be 5 MB or smaller.
- Only JPEG, PNG and WebP image formats are accepted.
- Files that do not pass validation should not be stored.
- Uploaded photographs are stored in the project's `uploads` directory.
- Random filenames are used to reduce filename collisions.

## 4. Slideshow Assumptions

- Every valid photograph is eligible for slideshow display if the visitor's latest consent record permits public display.
- Photographs change automatically after approximately 5 seconds.
- The slideshow can be viewed through a browser.
- The computer or smart TV displaying the slideshow must be able to access the application.
- The slideshow refreshes its photo list periodically to detect newly uploaded photographs.

## 5. Returning Visitor Assumptions

- A returning visitor uses the same email address previously entered.
- Existing visitor records are reused instead of creating duplicate visitor records for the same email address.
- New photographs are linked to the existing visitor record.
- The system does not currently use OTP verification or email authentication.

## 6. Consent and Privacy Assumptions

- Visitors must provide permission before their photographs are included in the public slideshow.
- Consent information is stored in the SQLite database.
- If a visitor withdraws permission, their photographs should no longer appear in the public slideshow.
- Consent withdrawal does not automatically delete the original photographs from storage.
- The system assumes that visitors understand that photographs may be publicly displayed.

## 7. Database Assumptions

- SQLite is sufficient for the initial academic prototype.
- The database is stored locally in the `database` directory.
- Visitor information, photograph information and consent records are stored in separate tables.
- Each photograph belongs to one visitor.
- Each consent record belongs to one visitor.

## 8. Concurrent Upload Assumptions

- Multiple visitors may attempt to upload photographs.
- SQLite and PHP handle database operations.
- The current version has not been stress-tested with a large number of simultaneous uploads.
- The application is designed primarily for demonstration and small-scale use.

## 9. Security Assumptions

- The application is initially used in a local development environment.
- Server-side validation is required even if browser-side validation is added.
- Database queries use prepared statements.
- CSRF protection is used for relevant forms.
- Further security testing is required before public deployment.

## 10. Deployment Assumptions

- XAMPP is used as the local development environment.
- Apache handles PHP requests.
- Visitors access the application through a browser.
- The slideshow display device can access the server over the same network or through a deployed server.

## 11. Known Limitations

- Email identity is not verified.
- Administrator authentication and photo deletion are not yet implemented.
- Direct access to uploaded image files requires additional privacy protection.
- Large-scale concurrent upload handling has not been verified.
- Production deployment requires stronger security, backup and access-control measures.

## 12. Conclusion

These assumptions define the expected behaviour and limitations of the current version of the LLM Slideshow application. They provide a clear understanding of the design decisions made during development.