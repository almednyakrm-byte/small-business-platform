**list_المشاريع.php**

<?php
// Session validation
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
    <title>المشاريع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-teal-500 font-bold">مرحباً <?= $_SESSION['username'] ?></span>
        <a href="logout.php" class="text-emerald-600 hover:text-emerald-400">تسجيل الخروج</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">المشاريع</h1>
        <button class="bg-emerald-600 hover:bg-emerald-400 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_المشاريع.php'">إضافة مشروع جديد</button>
        <div class="search-bar">
            <input type="search" id="search" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-400 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المشروع</th>
                    <th>تاريخ بداية المشروع</th>
                    <th>تاريخ نهاية المشروع</th>
                    <th>حالة المشروع</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const recordsContainer = document.getElementById('records');

        function searchRecords() {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/المشاريع.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        recordsContainer.innerHTML = '';
                        data.forEach(record => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${record.اسم_المشروع}</td>
                                <td>${record.تاريخ_بداية_المشروع}</td>
                                <td>${record.تاريخ_نهاية_المشروع}</td>
                                <td>${record.حالة_المشروع}</td>
                                <td>
                                    <a href="edit_المشاريع.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-400">تعديل</a>
                                    <button class="text-red-600 hover:text-red-400" onclick="deleteRecord(${record.id})">حذف</button>
                                </td>
                            `;
                            recordsContainer.appendChild(row);
                        });
                    });
            } else {
                loadRecords();
            }
        }

        function loadRecords() {
            fetch('../backend/المشاريع.php')
                .then(response => response.json())
                .then(data => {
                    recordsContainer.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.اسم_المشروع}</td>
                            <td>${record.تاريخ_بداية_المشروع}</td>
                            <td>${record.تاريخ_نهاية_المشروع}</td>
                            <td>${record.حالة_المشروع}</td>
                            <td>
                                <a href="edit_المشاريع.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-400">تعديل</a>
                                <button class="text-red-600 hover:text-red-400" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        recordsContainer.appendChild(row);
                    });
                });
        }

        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا المشروع؟')) {
                fetch('../backend/المشاريع.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadRecords();
                    } else {
                        alert('حدث خطأ أثناء حذف المشروع');
                    }
                });
            }
        }

        loadRecords();
    </script>
</body>
</html>

**backend/المشاريع.php**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $sql = "SELECT * FROM المشاريع WHERE اسم_المشروع LIKE '%$searchQuery%' OR تاريخ_بداية_المشروع LIKE '%$searchQuery%' OR تاريخ_نهاية_المشروع LIKE '%$searchQuery%' OR حالة_المشروع LIKE '%$searchQuery%'";
} else {
    $sql = "SELECT * FROM المشاريع";
}

$result = $conn->query($sql);

$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// JSON output
header('Content-Type: application/json');
echo json_encode($data);

// Delete record
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_POST['id'];
    $sql = "DELETE FROM المشاريع WHERE id = '$id'";
    $conn->query($sql);
    echo json_encode(array('success' => true));
}

$conn->close();
?>

Note: This is a basic implementation and you should adjust it according to your needs and security requirements. Also, make sure to replace the database connection details with your actual database credentials.