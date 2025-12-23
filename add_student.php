<?php include 'header.php'; ?>

<form method="post">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Skills (comma separated):</label>
    <input type="text" name="skills" required>

    <button type="submit">Submit</button>
</form>

<?php
// Custom functions
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format.");
    }
}

function cleanSkills($string) {
    $string = trim($string, "[]");
    $string = str_replace('"', '', $string);
    return array_map('trim', explode(",", $string));
}

function saveStudent($name, $email, $skillsArray) {
    $line = "Name = $name, Email = $email, Skills = [\"" . implode('","', $skillsArray) . "\"]" . PHP_EOL;
    if (!file_put_contents("students.txt", $line, FILE_APPEND | LOCK_EX)) {
        throw new Exception("Unable to save student data.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    try {
        $name = formatName($_POST['name']);
        validateEmail($_POST['email']);
        $skills = cleanSkills($_POST['skills']);

        saveStudent($name, $_POST['email'], $skills);

        echo "<p style='color:green;'>Student saved successfully!</p>";

    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<?php include 'footer.php'; ?>
