<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق حجز طيران وسياحة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-end mb-4">
            <button class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <h1 class="text-3xl text-sky-500 font-bold mb-4">مرحباً <?php echo $_SESSION['username']; ?>!</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg text-sky-500 font-bold mb-2">إجمالي الرحلات</h2>
                <p id="total-flights" class="text-2xl font-bold">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg text-sky-500 font-bold mb-2">إجمالي الفنادق</h2>
                <p id="total-hotels" class="text-2xl font-bold">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg text-sky-500 font-bold mb-2">إجمالي الحجوزات</h2>
                <p id="total-bookings" class="text-2xl font-bold">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg text-sky-500 font-bold mb-2">إجمالي الدخل</h2>
                <p id="total-revenue" class="text-2xl font-bold">0</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <a href="flights.php" class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg text-sky-500 font-bold mb-2">إدارة الرحلات</h2>
                <p class="text-orange-300">إضافة، تعديل، حذف رحلات</p>
            </a>
            <a href="hotels.php" class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg text-sky-500 font-bold mb-2">إدارة الفنادق</h2>
                <p class="text-orange-300">إضافة، تعديل، حذف فنادق</p>
            </a>
            <a href="bookings.php" class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg text-sky-500 font-bold mb-2">إدارة الحجوزات</h2>
                <p class="text-orange-300">عرض، تعديل، حذف حجوزات</p>
            </a>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-flights').innerHTML = data.totalFlights;
                document.getElementById('total-hotels').innerHTML = data.totalHotels;
                document.getElementById('total-bookings').innerHTML = data.totalBookings;
                document.getElementById('total-revenue').innerHTML = data.totalRevenue;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                });
        }
    </script>

    <style>
        .glassmorphism {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</body>
</html>