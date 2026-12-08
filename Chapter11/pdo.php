<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book-O-Rama Search Results</title>
</head>
<body>
  <h1>Book-O-Rama Search Results</h1>
  <?php
    // 1. Read and check input (same rules as results.php)
    $searchtype = $_POST['searchtype'] ?? '';
    $searchterm = trim($_POST['searchterm'] ?? '');

    if ($searchtype === '' || $searchterm === '') {
        echo '<p>You have not entered search details.<br>
              Please go back and try again.</p>';
        exit;
    }

    // Whitelist the column name
    $allowedTypes = ['Title', 'Author', 'ISBN'];
    if (!in_array($searchtype, $allowedTypes, true)) {
        echo '<p>That is not a valid search type.<br>
              Please go back and try again.</p>';
        exit;
    }

    // 2. Connection details (move these to a config file outside the web root)
    $dsn  = 'mysql:host=localhost;port=3306;dbname=books;charset=utf8mb4';
    $user = 'bookorama';
    $pass = 'bookorama123';   // use your own password

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $db = new PDO($dsn, $user, $pass, $options);

        // 3. Named placeholder for the value; whitelisted column name
        $query = "SELECT ISBN, Author, Title, Price
                  FROM Books
                  WHERE $searchtype = :searchterm";

        $stmt = $db->prepare($query);
        $stmt->execute([':searchterm' => $searchterm]);

        // 4. Fetch all rows, then count them (works on any database)
        $books = $stmt->fetchAll();
        echo '<p>Number of books found: ' . count($books) . '</p>';

        // 5. Show each book, escaping text for HTML
        foreach ($books as $book) {
            echo '<p><strong>Title: ' . htmlspecialchars($book['Title']) . '</strong>';
            echo '<br>Author: ' . htmlspecialchars($book['Author']);
            echo '<br>ISBN: ' . htmlspecialchars($book['ISBN']);
            echo '<br>Price: $' . number_format((float) $book['Price'], 2) . '</p>';
        }

        // Disconnect
        $stmt = null;
        $db   = null;

    } catch (PDOException $e) {
        error_log('results_pdo.php: ' . $e->getMessage());
        echo '<p>Error: Could not search the database.<br>
              Please try again later.</p>';
    }
  ?>
</body>
</html>