<?php
// Import the Library class (handles database and book functions)
require_once "../classes/mylibrary.php";
$libraryObj = new Library(); // Create Library object to interact with database
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>
</head>
<body>
    <h1>List of Books</h1>

    <!-- Button to go back to Add Book form -->
    <button><a href="addBook.php">Add Another Book</a></button>

    <!-- Table to display all books -->
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <!-- Table headers -->
            <th>No.</th>
            <th>Title Name</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Publication Year</th>
        </tr>

        <?php
        // Start numbering rows
        $id = 1;

        // Call the viewBook() method from Library class to get all books
        $books = $libraryObj->viewBook();

        // If books exist, loop through them and display
        if (!empty($books)) {
            foreach ($books as $book) {
                echo "<tr>
                        <td>{$id}</td> <!-- Auto-increment row number -->
                        <td>{$book['title']}</td> <!-- Display book title -->
                        <td>{$book['author']}</td> <!-- Display author -->
                        <td>{$book['genre']}</td> <!-- Display genre -->
                        <td>{$book['publication_year']}</td> <!-- Display publication year -->
                    </tr>";
                $id++; // Increase row number for next book
            }
        } else {
            // If no books are found, display one row message
            echo "<tr><td colspan='5'>No books found</td></tr>";
        }
        ?>
    </table>
</body>
</html>