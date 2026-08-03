<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

// Get current user info
$current_user = $_SESSION['user'];

// Include database connection
include '../backend/db.php';

// Get flights data from backend
$flights_data = json_decode(file_get_contents('../backend/flights.php'), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flights Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-sky-500 text-white p-4">
        <nav class="container mx-auto flex justify-between">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <span class="mr-4">Welcome, <?= $current_user['name'] ?></span>
                <a href="logout.php" class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded">Logout</a>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <h1 class="text-3xl font-bold mb-4">Flights Management</h1>
        <div class="flex justify-between mb-4">
            <a href="create_flights.php" class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded">Add New Item</a>
            <input type="search" id="search" class="px-4 py-2 border border-gray-300 rounded" placeholder="Search...">
        </div>
        <table id="flights-table" class="w-full table-auto border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Flight Number</th>
                    <th class="px-4 py-2">Departure</th>
                    <th class="px-4 py-2">Arrival</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($flights_data as $flight) { ?>
                <tr>
                    <td class="px-4 py-2"><?= $flight['id'] ?></td>
                    <td class="px-4 py-2"><?= $flight['flight_number'] ?></td>
                    <td class="px-4 py-2"><?= $flight['departure'] ?></td>
                    <td class="px-4 py-2"><?= $flight['arrival'] ?></td>
                    <td class="px-4 py-2">
                        <a href="edit_flights.php?id=<?= $flight['id'] ?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                        <button class="text-red-600 hover:text-red-800 ml-2" onclick="deleteFlight(<?= $flight['id'] ?>)">Delete</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const tableRows = document.querySelectorAll('#flights-table tbody tr');

        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            tableRows.forEach((row) => {
                const rowText = row.textContent.toLowerCase();
                if (rowText.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Delete flight AJAX call
        function deleteFlight(id) {
            fetch('../backend/flights.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id }),
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Error deleting flight');
                }
            })
            .catch((error) => {
                console.error('Error:', error);
            });
        }
    </script>
</body>
</html>