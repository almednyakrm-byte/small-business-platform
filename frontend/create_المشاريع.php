**create_المشاريع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Check if form is submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $start_date = trim($_POST['start_date']);
    $end_date = trim($_POST['end_date']);

    if (empty($name) || empty($description) || empty($start_date) || empty($end_date)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO المشاريع (name, description, start_date, end_date) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $description, $start_date, $end_date);
        $stmt->execute();
        $stmt->close();

        // Redirect back to list page
        header('Location: list_المشاريع.php');
        exit;
    }
}

// Include header
require_once '../includes/header.php';

// Include form
?>

<div class="container mx-auto p-4">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">Create New Project</h2>
        <form id="create-project-form" method="post">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Project Name:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 border border-gray-300 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Project Description:</label>
                <textarea id="description" name="description" class="block w-full p-2 border border-gray-300 rounded-lg" required></textarea>
            </div>
            <div class="mb-4">
                <label for="start_date" class="block text-sm font-bold text-gray-700 mb-2">Start Date:</label>
                <input type="date" id="start_date" name="start_date" class="block w-full p-2 border border-gray-300 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="end_date" class="block text-sm font-bold text-gray-700 mb-2">End Date:</label>
                <input type="date" id="end_date" name="end_date" class="block w-full p-2 border border-gray-300 rounded-lg" required>
            </div>
            <button type="submit" name="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Create Project</button>
        </form>
    </div>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-project-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/المشاريع.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_المشاريع.php';
                    } else {
                        alert('Error creating project');
                    }
                }
            });
        });
    });
</script>


**../backend/المشاريع.php**

<?php
// Include database connection
require_once '../config/database.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['start_date']) && isset($_POST['end_date'])) {
    // Insert data into database
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $start_date = trim($_POST['start_date']);
    $end_date = trim($_POST['end_date']);

    $sql = "INSERT INTO المشاريع (name, description, start_date, end_date) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $description, $start_date, $end_date);
    $stmt->execute();
    $stmt->close();

    echo 'success';
} else {
    echo 'error';
}
?>