<?php session_start(); //phpinfo();?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Captcha</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="container p-5">

<form method="post" action="verify.php" >
    <label>Enter Captcha:</label><br>
    <img src="captcha.php" alt="captcha"><br><br>

    <input type="text" name="captcha_input" required><br><br>
    <button type="submit" class="btn btn-dark btn-outline-danger">Submit</button>
</form>

<form method="post" enctype="multipart/form-data" class="mt-5">
    <input type="file" name="word_file" required>
    <button type="submit" class="btn btn-success">Upload</button>
</form>


</body>
</html>

<?php
if (isset($_FILES['word_file'])) {

    $allowedExtensions = ['doc', 'docx'];
    $allowedMimeTypes = [
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    $fileName = $_FILES['word_file']['name'];
    $fileTmp  = $_FILES['word_file']['tmp_name'];
    $fileSize = $_FILES['word_file']['size'];

    // Get extension
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Get MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $fileTmp);
    finfo_close($finfo);

    // Validation
    if (!in_array($fileExt, $allowedExtensions)) {
        echo "❌ Only .doc or .docx files are allowed";
        exit;
    }

    if (!in_array($mimeType, $allowedMimeTypes)) {
        echo "❌ Invalid Word file";
        exit;
    }

    // Optional: File size limit (2MB)
    if ($fileSize > 2 * 1024 * 1024) {
        echo "❌ File size must be less than 2MB";
        exit;
    }

    // Upload
    move_uploaded_file($fileTmp, "uploads/" . $fileName);
    echo "✅ Word file uploaded successfully";
}
?>

