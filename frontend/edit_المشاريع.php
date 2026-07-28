**edit_المشاريع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get project ID from URL
$id = $_GET['id'];

// Fetch project details via AJAX
$project = json_decode(file_get_contents('../backend/المشاريع.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المشروع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+Dz00i+YfaG/7LpZHHJ4fQf6Ipwsb" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
        }
        .form-group input, .form-group select {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group input[type="submit"] {
            background-color: #4CAF50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #3e8e41;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">تعديل المشروع</h2>
        <form id="edit-project-form">
            <div class="form-group">
                <label for="name">اسم المشروع:</label>
                <input type="text" id="name" name="name" value="<?php echo $project['name']; ?>">
            </div>
            <div class="form-group">
                <label for="description">وصف المشروع:</label>
                <textarea id="description" name="description"><?php echo $project['description']; ?></textarea>
            </div>
            <div class="form-group">
                <label for="status">حالة المشروع:</label>
                <select id="status" name="status">
                    <option value="active" <?php if ($project['status'] == 'active') echo 'selected'; ?>>نشط</option>
                    <option value="inactive" <?php if ($project['status'] == 'inactive') echo 'selected'; ?>>غير نشط</option>
                </select>
            </div>
            <div class="form-group">
                <input type="submit" value="تعديل المشروع">
            </div>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            // Populate form fields with project details
            $('#name').val('<?php echo $project['name']; ?>');
            $('#description').val('<?php echo $project['description']; ?>');
            $('#status').val('<?php echo $project['status']; ?>');

            // Submit form via AJAX
            $('#edit-project-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/المشاريع.php',
                    data: formData,
                    success: function(response) {
                        Swal.fire({
                            title: 'تم التعديل بنجاح!',
                            text: 'تم تعديل المشروع بنجاح.',
                            icon: 'success',
                            confirmButtonText: 'حسناً'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'list_المشاريع.php';
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: 'خطأ!',
                            text: 'حدث خطأ أثناء التعديل.',
                            icon: 'error',
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/المشاريع.php**

<?php
// Check if project ID is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo 'Error: Project ID is required.';
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo 'Error: Unable to connect to database.';
    exit;
}

// Get project details
$stmt = $conn->prepare('SELECT * FROM projects WHERE id = ?');
$stmt->bind_param('i', $_GET['id']);
$stmt->execute();
$result = $stmt->get_result();
$project = $result->fetch_assoc();

// Close connection
$conn->close();

// Output project details as JSON
echo json_encode($project);
?>


**backend/edit_project.php**

<?php
// Check if project ID is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo 'Error: Project ID is required.';
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo 'Error: Unable to connect to database.';
    exit;
}

// Get project details
$stmt = $conn->prepare('SELECT * FROM projects WHERE id = ?');
$stmt->bind_param('i', $_GET['id']);
$stmt->execute();
$result = $stmt->get_result();
$project = $result->fetch_assoc();

// Update project details
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['status'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $stmt = $conn->prepare('UPDATE projects SET name = ?, description = ?, status = ? WHERE id = ?');
    $stmt->bind_param('sssi', $name, $description, $status, $_GET['id']);
    $stmt->execute();

    // Close connection
    $conn->close();

    // Output success message
    echo 'Project updated successfully.';
} else {
    http_response_code(400);
    echo 'Error: Invalid request.';
}
?>