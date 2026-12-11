Name : SHUAIB AHMED

Registration: 24UG00560

# TechHub - Technology News Portal

TechHub is a PHP and MySQL technology news website.
Users can create an account, log in, publish articles, and manage their profile.
Published articles appear on the home page with the site's featured technology stories.
The project uses PHP sessions for authentication and Bootstrap for basic interface styling.

## Features

- User sign-up and login
- Secure password hashing
- Profile name and email updates
- Article publishing
- Article editing and deletion
- User-specific article management
- Logout confirmation page

## Requirements

- XAMPP or another Apache and PHP environment
- PHP with MySQLi enabled
- MySQL or MariaDB
- A browser

## Database Setup

Create a MySQL database named `newstech`, then add `users` and `articles` tables.
The database connection in `db.php` uses `localhost`, `root`, an empty password, and the `newstech` database.

### Using phpMyAdmin

![phpMyAdmin database setup](Evidence/PHP-MY-ADMIN.png)

1. Start Apache and MySQL from the XAMPP control panel.
2. Open `http://localhost/phpmyadmin/` in a browser.
3. Select **New**, enter `newstech` as the database name, and click **Create**.
4. Select the `newstech` database and open the **SQL** tab.
5. Paste the table definitions below and click **Go**.
6. Confirm that the `users` and `articles` tables appear in the database.

Example tables:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

## Running the Project

1. Place the project inside your XAMPP `htdocs` folder.
2. Start Apache and MySQL from the XAMPP control panel.
3. Create the database and tables shown above.
4. Open `http://localhost/tech_newss/index.php` in a browser.

## Evidence Screenshots

### Home Page

![TechHub home page](Evidence/home_page.png)

The home page welcomes visitors to TechHub.
It shows navigation links for home, article publishing, profile, and logout.
Featured cards display technology and iPhone news.
Published database articles are also loaded and shown here.

### Publish Page

![Publish an article](Evidence/publish_page.png)

The publish page provides a title field and an article text area.
Logged-in users enter their content and click Publish.
A link also directs users to their article management page.
The project saves published articles to the MySQL database.

### Edit and Delete Articles

![Manage articles](Evidence/edit_delete_articles.png)

The manage page lists articles created by the logged-in user.
Each article can be reviewed in an editable title field.
The article content appears in an editable text area.
Users can update or delete an article using the displayed buttons.

### Profile Page

![My profile](Evidence/profile_page.png)

The profile page shows the logged-in user's name and email.
Users can change both values in the form.
The Update Profile button saves the changes to MySQL.
The navigation links provide access to all main user functions.

### Logout Page

![Logged out](Evidence/log_out_page.png)

The logout page confirms that the user session has ended.
It thanks the visitor for using TechHub.
The Back to Home link returns visitors to the public home page.
The Log In Again link opens the login page for a new session.
