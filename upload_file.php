<?php include 'header.php'; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="Portfoliofile" accept=".pdf,.png,.jpg,.jpeg" required>
    <button type="submit" name="uploadbtn">Upload File</button>
</form>

<?php
function uploadPortfolioFile($file) {
    if ($file['error'] !== 0) throw new Exception("File upload error.");

    $allowedTypes = ["application/pdf", "image/png", "image/jpeg"];
    if (!in_array($file['type'], $allowedTypes)) throw new Exception("Only PDF, PNG, JPG files allowed.");
    if ($file['size'] > 2*1024*1024) throw new Exception("File size exceeds 2MB.");

    $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeName = strtolower(str_replace(" ", "_", $originalName));
    $newFileName = $safeName."_".time().".".$extension;

    $uploadDir = __DIR__."/uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $destination = $uploadDir.$newFileName;
    if (!move_uploaded_file($file['tmp_name'], $destination)) throw new Exception("Failed to save file.");

    return $newFileName;
}

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_FILES['Portfoliofile'])) {
    try {
        $fileName = uploadPortfolioFile($_FILES['Portfoliofile']);
        echo "<p style='color:green;'>File uploaded successfully: $fileName</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: ".$e->getMessage()."</p>";
    }
}
?>

<?php include 'footer.php'; ?>
