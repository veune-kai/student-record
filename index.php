<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// The rest of your code...
include 'db.php';                                                 




// ----- CREATE -----
if (isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $course = $_POST['course'];
    $stmt = $conn->prepare("INSERT INTO students (name, course) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $course);
    if (!$stmt->execute()) {
        die("Error adding student: " . $stmt->error);
    }
    $stmt->close();
}

// ----- UPDATE -----
if (isset($_POST['update_student'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $course = $_POST['course'];
    $stmt = $conn->prepare("UPDATE students SET name=?, course=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $course, $id);
    if (!$stmt->execute()) {
        die("Error updating student: " . $stmt->error);
    }
    $stmt->close();
}

// ----- DELETE -----
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        die("Error deleting student: " . $stmt->error);
    }
    $stmt->close();
}

// ----- FETCH -----
$result = $conn->query("SELECT * FROM students");
if (!$result) {
    die("Error fetching students: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f5e9;
            color: #2e7d32;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        h2 {
            color: #1b5e20;
        }

        form {
            margin-bottom: 20px;
            background-color: #c8e6c9;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
        }

        input[type="text"] {
            padding: 5px;
            margin: 0 10px 10px 0;
            border: 1px solid #4caf50;
            border-radius: 4px;
        }

        button {
            background-color: #4caf50;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #388e3c;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            max-width: 800px;
            margin: auto;
            background-color: #a5d6a7;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #4caf50;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #66bb6a;
        }

        tr:nth-child(even) {
            background-color: #c8e6c9;
        }

        a {
            color: #1b5e20;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<p style="text-align: right;">
    Logged in as <?= htmlspecialchars($_SESSION['username']) ?> | 
    <a href="logout.php">Logout</a>
</p>

<h2>Add Student</h2>
<form method="POST">
    Name: <input type="text" name="name" required>
    Course: <input type="text" name="course" required>
    <button type="submit" name="add_student">Add</button>
</form>

<h2>Student List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['course']) ?></td>
                <td>
                    <a href="?edit=<?= $row['id'] ?>">Edit</a> | 
                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="4">No students found.</td></tr>
    <?php endif; ?>
</table>

<?php
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();
?>
    <h2>Edit Student</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $student['id'] ?>">
        Name: <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
        Course: <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>
        <button type="submit" name="update_student">Update</button>
    </form>
<?php } ?>

</body>
</html>