# Library Book Borrowing Log

A Laravel web application for a school librarian to manage books and record borrowing and returning transactions.

**Group Member:**
- Daisy Lozano

## Features

- Add, edit, view, and delete books
- Borrow a book (copies decrease automatically)
- Return a book (copies increase automatically)
- Borrowing log with status labels: Borrowed, Overdue, Returned
- Filter the log by status
- Overdue records highlighted in red
- Success messages and validation errors on all forms

## Business Rules

1. A book cannot be borrowed if no copies are available
2. The due date must be after today
3. ISBN must be unique
4. A book cannot be deleted if it has unreturned borrowings
5. A returned borrowing cannot be returned again

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL
- Git

## Setup Instructions

1. Clone the repository:
   ```
   git clone https://github.com/lozanodaisy/Library-Book-Borrowing-Log.git
   cd Library-Book-Borrowing-Log
   ```
2. Install dependencies:
   ```
   composer install
   ```
3. Create the environment file:
   ```
   cp .env.example .env
   ```
   On Windows Command Prompt, use `copy .env.example .env`.
4. Generate the app key:
   ```
   php artisan key:generate
   ```
5. Create an empty MySQL database named `library_log`, then set your database details in `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=library_log
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Run the migrations and seed the sample data:
   ```
   php artisan migrate --seed
   ```
7. Start the server:
   ```
   php artisan serve
   ```
8. Open http://127.0.0.1:8000

## Screenshots

### Books List
![Books List](screenshots/books.png)

### Add Book
![Add Book](screenshots/create.png)

### Book Details and Borrowing History
![Book Details](screenshots/show.png)

### Borrow a Book
![Borrow a Book](screenshots/borrow.png)

### Borrowing Log
![Borrowing Log](screenshots/log.png)

### Overdue Filter
![Overdue Filter](screenshots/overdue.png)

## Tech Stack

- Laravel
- MySQL
- Blade templates
- Bootstrap 5 (CDN)