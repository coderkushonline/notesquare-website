<form action="upload_note_process.php" method="POST" enctype="multipart/form-data">
  <input type="text" name="title" placeholder="Note title" required>
  <textarea name="description" placeholder="Short description"></textarea>
  <input type="file" name="note_file" required>
  <button type="submit">Upload Note</button>
</form>
