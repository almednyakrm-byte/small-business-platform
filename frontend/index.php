<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة الأعمال کوچک</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex flex-col h-screen">
        <div class="bg-emerald-600 text-white py-4 px-6">
            <h1 class="text-3xl font-bold">منصة إدارة الأعمال کوچک</h1>
        </div>
        <div class="flex-1 p-6">
            <div class="glassmorphism bg-white p-6 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4">مرحباً <?= $_SESSION['username'] ?></h2>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
            <div class="glassmorphism bg-white p-6 rounded-lg shadow-lg mt-6">
                <h2 class="text-2xl font-bold mb-4">إحصائيات عامة</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-white p-4 rounded-lg shadow-lg">
                        <h3 class="text-lg font-bold mb-2">المبيعات</h3>
                        <p id="sales-stats"></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-lg">
                        <h3 class="text-lg font-bold mb-2">المحركات</h3>
                        <p id="engines-stats"></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-lg">
                        <h3 class="text-lg font-bold mb-2">الإيرادات</h3>
                        <p id="revenue-stats"></p>
                    </div>
                </div>
            </div>
            <div class="glassmorphism bg-white p-6 rounded-lg shadow-lg mt-6">
                <h2 class="text-2xl font-bold mb-4">روابط سريعة</h2>
                <ul class="list-none p-0 m-0">
                    <li class="mb-4">
                        <a href="sales.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">المبيعات</a>
                    </li>
                    <li class="mb-4">
                        <a href="engines.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">المحركات</a>
                    </li>
                    <li class="mb-4">
                        <a href="projects.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">المشاريع</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('sales-stats').innerHTML = `المبيعات: ${data.sales}`;
                document.getElementById('engines-stats').innerHTML = `المحركات: ${data.engines}`;
                document.getElementById('revenue-stats').innerHTML = `الإيرادات: ${data.revenue}`;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a PHP file named `api/stats.php` that returns a JSON object with the sales, engines, and revenue stats. You'll need to create this file and implement the API call to fetch the stats.


<?php
header('Content-Type: application/json');

// Replace with your actual database query or API call
$sales = 1000;
$engines = 50;
$revenue = 50000;

echo json_encode([
    'sales' => $sales,
    'engines' => $engines,
    'revenue' => $revenue
]);
?>


This is a basic example, and you'll need to adapt it to your specific use case and database schema.