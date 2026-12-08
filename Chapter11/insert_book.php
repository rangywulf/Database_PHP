<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book-O-Rama Book Entry Results</title>
</head>
<body>
  <h1>Book-O-Rama Book Entry Results</h1>
  <?php
    // 1. Read and trim every field; ?? '' avoids warnings if a field is missing
    $isbn      = trim($_POST['ISBN']   ?? '');
    $author    = trim($_POST['Author'] ?? '');
    $title     = trim($_POST['Title']  ?? '');
    $priceText = str_replace(['$', ','], '', trim($_POST['Price'] ?? ''));

    // 2. Collect every problem, so the user sees them all at once
    $errors = [];

    if ($isbn === '' || $author === '' || $title === '' || $priceText === '') {
        $errors[] = 'You have not entered all the required details.';
    }

    // ISBN: digits, X, and dashes only, 10 to 13 characters (Chapter 4 regex)
    if ($isbn !== '' && !preg_match('/^[0-9X-]{10,13}$/', $isbn)) {
        $errors[] = 'ISBN must be 10 to 13 characters: digits, X, or dashes.';
    }

    // Lengths must fit the columns: Author CHAR(50), Title CHAR(100)
    if (mb_strlen($author) > 50) {
        $errors[] = 'Author must be 50 characters or fewer.';
    }
    if (mb_strlen($title) > 100) {
        $errors[] = 'Title must be 100 characters or fewer.';
    }

    // Price: a real number, not negative, and fits FLOAT(4,2)
    $price = filter_var($priceText, FILTER_VALIDATE_FLOAT);
    if ($priceText !== '' && ($price === false || $price < 0 || $price > 99.99)) {
        $errors[] = 'Price must be a number between 0 and 99.99.';
    }

    // Stop here if anything failed
    if ($errors) {
        echo '<ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul><p>Please go back and try again.</p>';
        exit;
    }

    try {
        // 3. Connect (use your own bookorama password)
        $db = new mysqli('localhost', 'bookorama', 'bookorama123', 'books');
        $db->set_charset('utf8mb4');

        // 4. Insert with named columns and placeholders
        $stmt = $db->prepare(
            'INSERT INTO Books (ISBN, Author, Title, Price) VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('sssd', $isbn, $author, $title, $price);
        $stmt->execute();

        // 5. Report success, escaping the title before showing it
        echo '<p>Book inserted into the database: <strong>'
           . htmlspecialchars($title) . '</strong></p>';

        $stmt->close();
        $db->close();

    } catch (mysqli_sql_exception $e) {
        // Log the real error for you (MAMP logs\php_error.log)
        error_log('insert_book.php: ' . $e->getMessage());

        // Friendly message based on MySQL's error code
        if ($e->getCode() === 1062) {
            echo '<p>A book with that ISBN is already in the catalog.</p>';
        } else {
            echo '<p>An error has occurred. The item was not added.<br>
                  Please try again later.</p>';
        }
    }
  ?>
</body>
</html>