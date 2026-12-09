<div align="center">

# LaskarGan Novel Management System

A web platform where authors publish novels and readers discover, read, bookmark and review them.

<img src="https://skillicons.dev/icons?i=php,mysql,html,css" alt="PHP, MySQL, HTML, CSS" />

</div>

## Overview

LaskarGan is a PHP and MySQL web application with two kinds of users. Authors manage their own novels from a dashboard, and readers browse a library, read online and get recommendations based on what is popular. It was built for the CSC577 course at UiTM.

## Features

### For readers

- Browse published novels, filter by genre and search by title.
- Read a novel online, with each read counted and saved to the reader's history.
- Bookmark novels to a personal wishlist.
- Rate novels from 1 to 5 and leave a short review.
- Get recommendations from the most bookmarked genre across the platform, excluding novels already in the reader's wishlist.

### For authors

- Publish a novel with title, genre, description, full text and a cover image.
- Edit a novel and switch it between **published** and **draft**.
- Delete a novel.
- See the reviews readers left on each novel.

### Platform

- Registration and login with separate reader and author roles.
- Cover images stored in the database and served through `getImage.php`.

## Tech stack

| Area | Tools |
| :--- | :--- |
| Back end | PHP 8 with `mysqli` |
| Database | MySQL 8 |
| Front end | HTML, CSS |
| Local server | Any PHP and MySQL stack, such as XAMPP, Laragon or WAMP |

## Getting started

### Prerequisites

- PHP 8.x and MySQL 8.x (or MariaDB), for example through XAMPP or Laragon
- phpMyAdmin or the MySQL command line

### Set up

1. Clone the repository into your web server's document root (for example `htdocs/`):

   ```bash
   git clone https://github.com/siddiqrossli/LaskarGan-Novel-Management-System.git
   ```

2. Create a database named `laskargandb` and import `laskargandb.sql`:

   ```bash
   mysql -u root -p -e "CREATE DATABASE laskargandb"
   mysql -u root -p laskargandb < laskargandb.sql
   ```

3. Check the connection details in `CSC577 PROJECT/database.php` match your MySQL user.
4. Open `http://localhost/LaskarGan-Novel-Management-System/CSC577%20PROJECT/menu.php` in your browser, then register as a reader or an author.

## Database

| Table | Purpose |
| :--- | :--- |
| `user` | Accounts with a `reader` or `author` role |
| `novel` | Novel details, full text, cover image, status and read count |
| `reviews` | Reader ratings and comments |
| `bookmarks` | Each reader's wishlist |
| `history` | Novels each reader has opened |

## Project structure

```text
.
├── laskargandb.sql              # Database schema and sample data
└── CSC577 PROJECT/
    ├── database.php             # MySQL connection
    ├── user_login.php           # Login and registration
    ├── user_register.php
    ├── readerDashboard.php      # Reader library with search and genre filter
    ├── readNovel.php            # Reading page
    ├── wishlist.php             # Bookmarked novels
    ├── history.php              # Reading history
    ├── recommend.php            # Genre-based recommendations
    ├── reviewNovel.php          # Rate and review
    ├── authorDashboard.php      # Author's novel list
    ├── addNovel.php             # Publish, edit and delete novels
    ├── editNovel.php
    ├── deleteNovel.php
    ├── viewReviews.php          # Reviews on an author's novels
    ├── style.css
    └── image/                   # Logo and background images
```

## Author

**Muhamad Siddiq Rossli** · [Portfolio](https://siddiqrossli.vercel.app/) · [GitHub](https://github.com/siddiqrossli)
