# TESTING DOCUMENTATION – LLM Slideshow

## 1. Introduction

Testing is performed to verify that the LLM Slideshow application works according to its expected requirements.

The purpose of testing is to identify errors, verify the main functionalities and ensure that the application handles invalid inputs appropriately.

## 2. Testing Environment

| Component | Configuration |
|---|---|
| Operating System | Windows |
| Local Server | XAMPP |
| Backend | PHP |
| Database | SQLite |
| Frontend | HTML, CSS, JavaScript |
| Browser | Google Chrome |
| Code Editor | Visual Studio Code |

## 3. Functional Test Cases

| Test ID | Test Scenario | Expected Result | Current Status |
|---|---|---|---|
| TC01 | Open the application homepage | Homepage should load | To verify |
| TC02 | Connect to SQLite database | Database connection should succeed | Passed |
| TC03 | Display database tables | Required tables should exist | Passed |
| TC04 | Submit visitor name and email | Visitor information should be processed | To verify |
| TC05 | Upload a valid JPEG image | Image should upload successfully | Passed |
| TC06 | Upload multiple valid images | Images should be saved | Passed |
| TC07 | Upload an unsupported file | File should be rejected | To verify |
| TC08 | Upload an image larger than 5 MB | File should be rejected | To verify |
| TC09 | Upload more than 8 images | Upload should be restricted | To verify |
| TC10 | Open the slideshow page | Slideshow should load | Passed |
| TC11 | Automatically change photographs | Next photograph should appear | Passed |
| TC12 | Use previous and next buttons | Navigation should work | To verify |
| TC13 | Enable full-screen mode | Slideshow should enter full screen | To verify |
| TC14 | Upload another photograph while slideshow is open | New photograph should appear after refresh | To verify |
| TC15 | Upload using an existing email address | Existing visitor record should be reused | To verify |
| TC16 | Withdraw visitor consent | Visitor's photographs should disappear from the public slideshow | To verify |
| TC17 | Submit an invalid CSRF token | Request should be rejected | To verify |
| TC18 | Delete a photograph | Photo record and file should be deleted | Pending implementation |

## 4. Manual Testing Procedure

### Test 1: Database Connection

1. Start Apache in XAMPP.
2. Open the database test page:

   `http://localhost/llm%20slideshow/test-db.php`

3. Check whether the SQLite connection succeeds.
4. Verify that the required tables are displayed.

Expected result: SQLite should connect successfully and the database tables should be available.

Recorded result: Successful.

### Test 2: Photo Upload

1. Open the application homepage.
2. Enter a visitor name.
3. Enter a valid email address.
4. Select valid photographs.
5. Give consent.
6. Submit the upload form.
7. Check the upload result.
8. Check whether image files appear inside the uploads folder.

Expected result: Valid photographs should be saved and their records should be stored in SQLite.

Recorded result: Upload test was reported successful.

### Test 3: Slideshow

1. Open:

   `http://localhost/llm%20slideshow/slideshow.php`

2. Check whether uploaded photographs are displayed.
3. Wait for automatic photograph changes.
4. Test the navigation buttons.
5. Test full-screen mode.

Expected result: Photographs should be displayed and the slideshow should change automatically.

Recorded result: Slideshow was reported working.

### Test 4: Returning Visitor

1. Upload photographs using a visitor's email address.
2. Open the upload page again.
3. Enter the same email address.
4. Upload additional photographs.
5. Inspect the visitor and photo records in SQLite.

Expected result: The existing visitor record should be reused and new photographs should be associated with it.

Status: Pending complete verification.

### Test 5: Consent Withdrawal

1. Upload photographs with consent.
2. Open the consent withdrawal page.
3. Submit a valid withdrawal request.
4. Refresh the slideshow.
5. Check whether the visitor's photographs disappear.

Expected result: The latest consent record should prevent the visitor's photographs from appearing in the public slideshow.

Status: Pending complete verification.

## 5. Negative Testing

Negative testing checks how the application behaves when invalid data is submitted.

The following scenarios should be tested:

- Empty visitor name.
- Invalid email address.
- No photograph selected.
- Unsupported file format.
- File larger than the allowed size.
- More than the maximum number of photographs.
- Missing consent.
- Invalid CSRF token.
- Invalid or missing visitor token.

Expected result: Invalid requests should be rejected with an appropriate message without creating invalid photo records.

## 6. Security Testing

The following security checks are recommended:

- Verify server-side file type validation.
- Verify file size restrictions.
- Verify that prepared SQL statements are used.
- Check that visitor input is safely escaped when displayed.
- Verify CSRF validation.
- Check that uploaded files cannot execute as PHP scripts.
- Check whether direct image URLs bypass consent restrictions.
- Check access control for any future administrator photo-management page.

Status: Additional security verification required.

## 7. Testing Results Summary

The SQLite database connection, table creation, photo upload test and slideshow operation have been successfully checked during development.

Additional testing is required for consent withdrawal, returning visitor identification, invalid file handling, security and photo deletion.

## 8. Conclusion

Testing helps verify that the LLM Slideshow application performs its required functions.

The current prototype has successfully demonstrated its basic database connection, upload and slideshow functionality. Further testing and security improvements are necessary before considering it ready for public deployment.