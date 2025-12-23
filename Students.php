<?php include 'header.php'; ?>

<h2>Students List</h2>

<?php
$file = "students.txt";
if (!file_exists($file)) {
    echo "<p>No student records found.</p>";
} else {
    $students = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (empty($students)) {
        echo "<p>No students available.</p>";
    } else {
        foreach ($students as $student) {
            $parts = explode(",", $student);
            if (count($parts) < 3) continue;

            $name = trim(explode("=", $parts[0])[1] ?? "Unknown");
            $email = trim(explode("=", $parts[1])[1] ?? "Unknown");

            $skillsString = trim(explode("=", $parts[2])[1] ?? "[]");
            $skillsString = trim($skillsString, "[]");
            $skillsString = str_replace('"','',$skillsString);
            $skillsArray = array_map('trim', explode(",", $skillsString));

            echo "<div style='margin-bottom:20px;'>";
            echo "<strong>Name:</strong> $name<br>";
            echo "<strong>Email:</strong> $email<br>";
            echo "<strong>Skills:</strong><br>";
            foreach ($skillsArray as $skill) echo "- $skill<br>";
            echo "</div><hr>";
        }
    }
}
?>

<?php include 'footer.php'; ?>
