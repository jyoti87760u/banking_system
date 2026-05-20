<?php
// -------------------------
// Database Connection
// -------------------------
$servername = "localhost";
$username = "root";
$password = ""; // default for XAMPP
$dbname = "ob_system"; // <-- your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("
    <div style='
        max-width: 500px;
        margin: 50px auto;
        padding: 20px;
        border-radius: 10px;
        background-color: #ffebee;
        color: #c62828;
        font-family: Arial, sans-serif;
        text-align: center;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    '>
        <h2>❌ Connection Failed: " . $conn->connect_error . "</h2>
    </div>
    ");
}

// -------------------------
// Get data from form
// -------------------------
$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

// Validate required fields
if (empty($id) || empty($name) || empty($email)) {
    die("
    <div style='
        max-width: 500px;
        margin: 50px auto;
        padding: 20px;
        border-radius: 10px;
        background-color: #ffebee;
        color: #c62828;
        font-family: Arial, sans-serif;
        text-align: center;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    '>
        <h2>❌ Missing Required Fields</h2>
        <a href='admin_updt_acc.php' style='
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #d32f2f;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        '>Go Back</a>
    </div>
    ");
}

// Escape inputs to prevent SQL injection
$id = $conn->real_escape_string($id);
$name = $conn->real_escape_string($name);
$email = $conn->real_escape_string($email);

// -------------------------
// Update Query
// -------------------------
$sql = "UPDATE accounts SET name='$name', email='$email' WHERE id='$id'";
$result = $conn->query($sql);

// -------------------------
// Show Success or Failure
// -------------------------
if ($result) {
    echo "
    <div style='
        max-width: 500px;
        margin: 50px auto;
        padding: 20px;
        border-radius: 10px;
        background-color: #e6ffed;
        color: #2e7d32;
        font-family: Arial, sans-serif;
        text-align: center;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    '>
        <h2>✅ Data Updated Successfully</h2>
        <a href='admin_updt_acc.php' style='
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #1976d2;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        ' onmouseover='this.style.backgroundColor=\"#1565c0\"' onmouseout='this.style.backgroundColor=\"#1976d2\"'>
            Update Another
        </a>
    </div>
    ";
} else {
    echo "
    <div style='
        max-width: 500px;
        margin: 50px auto;
        padding: 20px;
        border-radius: 10px;
        background-color: #ffebee;
        color: #c62828;
        font-family: Arial, sans-serif;
        text-align: center;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    '>
        <h2>❌ Updation Failed: " . $conn->error . "</h2>
        <a href='admin_updt_acc.php' style='
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #d32f2f;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        ' onmouseover='this.style.backgroundColor=\"#b71c1c\"' onmouseout='this.style.backgroundColor=\"#d32f2f\"'>
            Go Back
        </a>
    </div>
    ";
}

// Close the connection
$conn->close();
?>






