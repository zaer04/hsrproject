<?php
// Database connection details
$servername = "localhost:3308";
$username = "dev06dbuser";
$password = "dKVXgALqFSp05Nzs";
$dbname = "dev06db";

$connection = new mysqli($servername, $username, $password, $dbname);


// Create connection
$connection = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Retrieve user input
$searchType = $_POST["search_type"];
$searchValue = $_POST["search_value"];

// Construct SQL query based on the search type
if ($searchType === "element") {
    $sql = "SELECT name, portrait FROM starrail 
            WHERE element = '$searchValue'";
} elseif ($searchType === "paths") {
    $sql = "SELECT name, portrait FROM starrail 
            WHERE paths = '$searchValue'";
} elseif ($searchType === "rarity") {
    $sql = "SELECT name, portrait FROM starrail 
            WHERE rarity = '$searchValue'";
} else {
    // If search type is not provided or invalid, return error message
    $response = "Invalid search type.";
    echo $response;
    exit();
}

// Execute SQL query
$result = $connection->query($sql);

// Check if query returned any result
if ($result->num_rows > 0) {
    // Start building the response HTML
    $response = "<h2 class='text-center'></h2><div class='row'>";
    while ($row = $result->fetch_assoc()) {
        // Add HTML markup for each result item (portrait with name below)
        $response .= "<div class='col-md-3 result-item'>";
        $response .= "<img src='" . $row["portrait"] . "' alt='Portrait' class='img-fluid mb-2'>";
        $response .= "<p class='text-center'>" . $row["name"] . "</p>";
        $response .= "</div>";
    }
    $response .= "</div>"; // Close the row
} else {
    $response = "<p class='text-center'>No matching data found.</p>";
}

// Close connection
$connection->close();

// Return response
echo $response;
?>