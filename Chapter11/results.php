<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book-O-Rama Search Results</title>
</head>
<body>
  <h1>Book-O-Rama Search Results</h1>
  <?php
    // Read form values; ?? '' avoids "Undefined array key" warnings in PHP 8
    $searchtype = $_POST['searchtype'] ?? '';
    $searchterm = trim($_POST['searchterm'] ?? '');

    // Stop if either field is empty
    if ($searchtype === '' || $searchterm === '') {
        echo '<p>You have not entered search details.<br>
              Please go back and try again.</p>';
        exit;
    }

    // Whitelist: only these exact column names are allowed in the SQL
    $allowedTypes = ['Title', 'Author', 'ISBN'];
    if (!in_array($searchtype, $allowedTypes, true)) {
        echo '<p>That is not a valid search type.<br>
              Please go back and try again.</p>';
        exit;
    }

    try {
        // Connect as the bookorama user (use your own password here)
        $db = new mysqli('localhost', 'bookorama', 'bookorama123', 'books');

        // Match the database character set
        $db->set_charset('utf8mb4');

        // Column name comes from the whitelist; the search term uses a ? placeholder
        $query = "SELECT ISBN, Author, Title, Price
                  FROM Books
                  WHERE $searchtype = ?";

        $stmt = $db->prepare($query);
        $stmt->bind_param('s', $searchterm);   // 's' = string
        $stmt->execute();
        $stmt->store_result();                 // needed so num_rows works

        $stmt->bind_result($isbn, $author, $title, $price);

        echo '<p>Number of books found: ' . $stmt->num_rows . '</p>';

        // Loop through each row; htmlspecialchars() blocks XSS in the output
        while ($stmt->fetch()) {
            echo '<p><strong>Title: ' . htmlspecialchars($title) . '</strong>';
            echo '<br>Author: ' . htmlspecialchars($author);
            echo '<br>ISBN: ' . htmlspecialchars($isbn);
            echo '<br>Price: $' . number_format($price, 2) . '</p>';
        }

        $stmt->free_result();
        $stmt->close();
        $db->close();

    } catch (mysqli_sql_exception $e) {
        // Log the real error for you (MAMP logs\php_error.log), show a friendly one to users
        error_log('results.php: ' . $e->getMessage());
        echo '<p>Error: Could not search the database.<br>
              Please try again later.</p>';
    }
  ?>
</body>
</html>