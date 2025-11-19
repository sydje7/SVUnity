<?php
file_put_contents('debug.log', 'Script started', FILE_APPEND);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Foutrapportage inschakelen
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database verbinding
$servername = "localhost";
$username = "37403";
$password = "peqy";
$dbname = "unity";

$conn = new mysqli($servername, $username, $password, $dbname);
error_log("Database verbindingspoging: " . mysqli_connect_error());

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
error_log("Database verbinding gemaakt");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    error_log("POST data ontvangen: " . print_r($_POST, true));
    
    $voornaam = $_POST['Voornaam'];
    $achternaam = $_POST['Achternaam'];
    $email = $_POST['Email'];
    $wachtwoord = password_hash($_POST['Wachtwoord'], PASSWORD_DEFAULT);

    echo "Ontvangen e-mail: " . $email;

    $sql = "INSERT INTO gebruikers (voornaam, achternaam, email, wachtwoord) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $voornaam, $achternaam, $email, $wachtwoord);

    if ($stmt->execute()) {
        error_log("Query uitgevoerd");
        $check_sql = "SELECT email FROM gebruikers WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        if ($result->num_rows > 0) {
            echo "E-mail succesvol toegevoegd aan de database: " . $email;
            error_log("E-mail succesvol toegevoegd: " . $email);
            // header("Location: succes.html");
        } else {
            echo "E-mail niet gevonden in de database na toevoeging.";
            error_log("E-mail niet gevonden na toevoeging: " . $email);
            // header("Location: fout.html");
        }
        $check_stmt->close();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
        error_log("SQL fout: " . $conn->error);
        // header("Location: fout.html");
    }

    $stmt->close();
    $conn->close();
    exit();
}
?>

