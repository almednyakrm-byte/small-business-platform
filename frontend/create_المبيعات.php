**create_المبيعات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Include navigation
include 'navigation.php';

// Include form
include 'create_المبيعات_form.php';

// Include footer
include 'footer.php';
?>


**create_المبيعات_form.php**

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة جديد</h2>
    <form id="create_المبيعات_form" class="space-y-6">
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">وصف</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600"></textarea>
            </div>
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">سعر</label>
                <input type="number" id="price" name="price" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600">
            </div>
            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-700">كمية</label>
                <input type="number" id="quantity" name="quantity" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600">
            </div>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-600">حفظ</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create_المبيعات_form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/المبيعات.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_المبيعات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>


**header.php**

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المبيعات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <header class="bg-emerald-600 py-4">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="#" class="text-lg font-bold text-white">المبيعات</a>
            <ul class="flex items-center space-x-4">
                <li><a href="#" class="text-gray-300 hover:text-white">الرئيسية</a></li>
                <li><a href="#" class="text-gray-300 hover:text-white">المبيعات</a></li>
                <li><a href="#" class="text-gray-300 hover:text-white">المنتجات</a></li>
                <li><a href="#" class="text-gray-300 hover:text-white">المستخدمين</a></li>
                <li><a href="#" class="text-gray-300 hover:text-white">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>


**footer.php**

<footer class="bg-gray-100 py-4">
    <div class="container mx-auto text-center">
        <p class="text-sm text-gray-600">&copy; 2023 المبيعات</p>
    </div>
</footer>


**navigation.php**

<nav class="bg-gray-100 py-4">
    <div class="container mx-auto flex justify-between items-center">
        <ul class="flex items-center space-x-4">
            <li><a href="#" class="text-gray-600 hover:text-gray-900">الرئيسية</a></li>
            <li><a href="#" class="text-gray-600 hover:text-gray-900">المبيعات</a></li>
            <li><a href="#" class="text-gray-600 hover:text-gray-900">المنتجات</a></li>
            <li><a href="#" class="text-gray-600 hover:text-gray-900">المستخدمين</a></li>
        </ul>
    </div>
</nav>


**backend/المبيعات.php**

<?php
// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['price']) && isset($_POST['quantity'])) {
    // Connect to database
    $db = new PDO('mysql:host=localhost;dbname=database', 'username', 'password');
    
    // Insert data into database
    $stmt = $db->prepare('INSERT INTO المبيعات (name, description, price, quantity) VALUES (:name, :description, :price, :quantity)');
    $stmt->bindParam(':name', $_POST['name']);
    $stmt->bindParam(':description', $_POST['description']);
    $stmt->bindParam(':price', $_POST['price']);
    $stmt->bindParam(':quantity', $_POST['quantity']);
    $stmt->execute();
    
    // Close database connection
    $db = null;
    
    // Return success message
    echo 'success';
} else {
    // Return error message
    echo 'Error: Form data is missing.';
}
?>