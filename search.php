<?php
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function demoDatabase() {
    $db = new PDO('sqlite::memory:');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('CREATE TABLE Student (ID INTEGER, Name TEXT, Major TEXT)');
    $insert = $db->prepare('INSERT INTO Student VALUES (?, ?, ?)');
    $file = fopen(__DIR__ . '/students.csv', 'r');
    fgetcsv($file, 0, ',', '"', '');
    while (($row = fgetcsv($file, 0, ',', '"', '')) !== false) { $insert->execute($row); }
    fclose($file);
    return $db;
}
$name = isset($_GET['name']) && is_string($_GET['name']) ? $_GET['name'] : '';
$rows = []; $error = '';
if (isset($_GET['name'])) {
    try {
        $db = demoDatabase();
        if ($secure) {
            $stmt = $db->prepare('SELECT ID, Name, Major FROM Student WHERE Name = ?');
            $stmt->execute([$name]);
        } else {
            // Intentionally unsafe, isolated in-memory sample database only.
            $stmt = $db->query("SELECT ID, Name, Major FROM Student WHERE Name = '" . $name . "'");
        }
        $rows = $stmt->fetchAll(PDO::FETCH_NUM);
    } catch (Throwable $e) { $error = 'The search could not be completed. Check your input and PHP SQLite support.'; }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($title)?></title><link rel="stylesheet" href="style.css"></head><body><header><?=h($title)?></header><main><nav><a href="index.html">Home</a></nav><form method="get"><label for="name">Student Name:</label><br><input id="name" name="name" value="<?=h($name)?>" required><br><button type="submit">Submit</button></form><?php if ($error): ?><p><?=h($error)?></p><?php elseif (isset($_GET['name'])): ?><table><thead><tr><th>Student ID</th><th>Student Name</th><th>Major</th></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><?php foreach ($row as $cell): ?><td><?=h($cell)?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table><?php if (!$rows): ?><p>No matching student found.</p><?php endif; ?><?php endif; ?></main></body></html>
