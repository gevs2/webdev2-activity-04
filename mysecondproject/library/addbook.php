<?php
// Import the Library class (which connects to the DB and has book functions)
require_once "../classes/mylibrary.php";
$libraryObj = new Library();

// Initialize default empty values for book form fields
$book = ["title" => "", "author" => "", "genre" => "", "publication_year" => ""];

// Initialize error messages for each field
$errors = ["title" => "", "author" => "", "genre" => "", "publication_year" => ""];

// Check if the form is submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize inputs to avoid XSS (cross-site scripting) and unwanted spaces
    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $book["publication_year"] = trim(htmlspecialchars($_POST["publication_year"]));

    //VALIDATION SECTIONNNN

    // Title cannot be empty
    if (empty($book["title"])) {
        $errors["title"] = "Book title is required";
    }

    // Author cannot be empty
    if (empty($book["author"])) {
        $errors["author"] = "Please add author";
    }

    // Genre must be selected
    if (empty($book["genre"])) {
        $errors["genre"] = "Please select genre";
    }

    // Publication year must be provided
    if (empty($book["publication_year"])) {
        $errors["publication_year"] = "Published when?";
    } 
    // And year cannot be in the future
    elseif ($book["publication_year"] > date('Y')) {
        $errors["publication_year"] = "Invalid Book Year";
    }

    // If there are no errors (array_filter removes empty values)
    if (empty(array_filter($errors))) {

        // Assign values to the Library object before saving to DB
        $libraryObj->title = $book["title"];
        $libraryObj->author = $book["author"];
        $libraryObj->genre = $book["genre"];
        $libraryObj->publication_year = $book["publication_year"];

        // Call addBook() from Library class → INSERT into database
        if ($libraryObj->addBook()) {
            // Redirect to viewBook.php if book is added successfully
            header("Location: viewBook.php");
            exit;
        } else {
            // If INSERT fails, show error message
            echo "FAILED";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <style>
        /* Basic styling for labels and errors */
        label {
            display: block;
        }
        span, .error {
            color: red;
            margin: 0;
        }
    </style>
</head>
<body>
    <h1>Add Book</h1>

    <!-- Book form (POST request to same page) -->
    <form action="" method="post">
        <!-- Guide message -->
        <label>Field with <span>*</span> is required</label>

        <!-- Title field -->
        <label for="title">Book Title <span>*</span></label>
        <input type="text" name="title" id="title" value="<?= $book["title"] ?>">
        <p class="error"><?= $errors["title"] ?></p> <!-- Error shown if validation fails -->

        <!-- Author field -->
        <label for="author">Book Author <span>*</span></label>
        <input type="text" name="author" id="author" value="<?= $book["author"] ?>">
        <p class="error"><?= $errors["author"] ?></p>

        <!-- Genre dropdown -->
        <label for="genre">Genre <span>*</span></label>
        <select name="genre" id="genre">
            <option value="">--- Select Genre</option>
            <!-- Retains previous selection if form submission failed -->
            <option value="History" <?= ($book["genre"] == "History") ? "selected" : "" ?>>History</option>
            <option value="Science" <?= ($book["genre"] == "Science") ? "selected" : "" ?>>Science</option>
            <option value="Fiction" <?= ($book["genre"] == "Fiction") ? "selected" : "" ?>>Fiction</option>
        </select>
        <p class="error"><?= $errors["genre"] ?></p>

        <!-- Publication year -->
        <label for="publication_year">Publication Year <span>*</span></label>
        <input type="text" name="publication_year" id="publication_year" value="<?= $book["publication_year"] ?>">
        <p class="error"><?= $errors["publication_year"] ?></p>
        <br>

        <!-- Submit button -->
        <input type="submit" value="Save Book">
    </form>

    <br>
    <!-- Button that links to View Books page -->
    <button><a href="viewBook.php">View Books</a></button>
</body>
</html>