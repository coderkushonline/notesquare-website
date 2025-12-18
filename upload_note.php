<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Note - NoteSquare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="Images/favicon.jpg">
    <style>
        .upload-container {
            max-width: 600px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .upload-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            font-size: 16px;
        }
        .form-group textarea {
            height: 100px;
            resize: vertical;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #fff;
            color: #4E73DF;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<?php include 'navigation.php'; ?>

<div class="container">
    <div class="upload-container">
        <h2>Upload New Note</h2>
        <form action="upload_note_process.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Note Title</label>
                <input type="text" name="title" required placeholder="e.g., Physics Chapter 1">
            </div>
            
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" required placeholder="e.g., Physics">
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required placeholder="Brief description of the notes..."></textarea>
            </div>

            <div class="form-group">
                <label>Cover Image (Optional)</label>
                <input type="file" name="cover_image" accept="image/*">
            </div>

            <div class="form-group">
                <label>Note File (PDF)</label>
                <input type="file" name="note_file" accept="application/pdf" required>
            </div>

            <button type="submit" class="btn-submit">Upload Note</button>
        </form>
    </div>
</div>

</body>
</html>
