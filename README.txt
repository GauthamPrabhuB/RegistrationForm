PROGRAMMING ASSIGNMENT 2 - ONLINE REGISTRATION FORM

FILES
- index.php: HTML form, PHP POST handling, server-side validation, formatted success display
- style.css: page styling, responsive layout and print styling
- script.js: jQuery validation and print button

TECHNOLOGIES
HTML5, CSS3, JavaScript, jQuery 3.7.1 and PHP.

RUN LOCALLY WITH XAMPP (WINDOWS)
1. Install XAMPP and start Apache.
2. Copy the extracted Online_Registration_Form folder into C:\xampp\htdocs\
3. Visit http://localhost/Online_Registration_Form/ in your browser.
4. Fill the form and click Submit Application. PHP processes the POST request and displays a formatted confirmation page.

CLOUD HOSTING
PHP requires a PHP-enabled host. GitHub Pages does NOT execute PHP.
A beginner-friendly option is InfinityFree (https://www.infinityfree.com/), or another PHP hosting provider:
1. Create a PHP-enabled hosting account/site.
2. Open its File Manager or use FTP.
3. Upload the project contents into the website document root (often htdocs or public_html).
4. Ensure index.php is directly inside that document root.
5. Visit the public URL and test a sample submission.

NOTES
- jQuery is loaded from the official jQuery CDN, so the browser needs internet access for jQuery validation.
- PHP validates submitted fields again on the server.
- The demo displays submitted information but does not store it in a database or send email.
- Avoid using sensitive personal information when testing on a public URL.
- Before submission, test empty/invalid fields, valid submission, and Print Application.
