<?php

// Include database connection class
require_once "database.php";

class Library {
    // Properties for each column in the "book" table
    public $id = "";
    public $title = "";
    public $author = "";
    public $genre = "";
    public $publication_year = "";

    // Database connection holder
    protected $db;

    // Constructor is automatically called when object is created
    public function __construct(){
        // Create a new Database object (from database.php)
        $this->db = new Database();
    }

    // Function to add a new book record into the database
    public function addBook(){
        // SQL query with placeholders for data
        $sql = "INSERT INTO book (title, author, genre, publication_year) 
                VALUE (:title, :author, :genre, :publication_year)";
        
        // Prepare the query (prevents SQL injection)
        $query = $this->db->connect()->prepare($sql);

        // Bind each class property to the SQL placeholders
        $query->bindparam(":title", $this->title);
        $query->bindparam(":author", $this->author);
        $query->bindparam(":genre", $this->genre);
        $query->bindparam(":publication_year", $this->publication_year);

        // Execute the SQL query → returns true if successful
        return $query->execute();
    }

    // Function to retrieve all books from the database
    public function viewBook(){
        // SQL query to get all books sorted alphabetically by title
        $sql = "SELECT * FROM book ORDER BY title ASC";
        $query = $this->db->connect()->prepare($sql);
        
        // If query runs successfully, fetch all rows as an array
        if($query->execute()){
            return $query->fetchAll();
        } else {
            // If something goes wrong, return null
            return null;
        }
    }
}