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

// Get hotels list from database
$hotels = array();
$result = mysqli_query($conn, "SELECT * FROM hotels");
while ($row = mysqli_fetch_assoc($result)) {
    $hotels[] = $row;
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotels List</title>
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
    <main class="container mx-auto p-4 pt-6">
        <h1 class="text-3xl font-bold mb-4">Hotels List</h1>
        <div class="flex justify-between mb-4">
            <a href="create_hotels.php" class="bg-orange-300 hover:bg-orange-400 text-white font-bold py-2 px-4 rounded">Add New Item</a>
            <input type="text" id="search" class="py-2 pl-10 text-sm text-gray-700" placeholder="Search...">
        </div>
        <table id="hotels-table" class="w-full table-auto border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Location</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hotels as $hotel) { ?>
                <tr>
                    <td class="px-4 py-2"><?= $hotel['id'] ?></td>
                    <td class="px-4 py-2"><?= $hotel['name'] ?></td>
                    <td class="px-4 py-2"><?= $hotel['location'] ?></td>
                    <td class="px-4 py-2">
                        <a href="edit_hotels.php?id=<?= $hotel['id'] ?>" class="text-orange-300 hover:text-orange-400">Edit</a>
                        <button class="text-red-500 hover:text-red-600 ml-2" onclick="deleteHotel(<?= $hotel['id'] ?>)">Delete</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>

    <script>
        // Fetch hotels list from backend
        async function fetchHotels() {
            const response = await fetch('../backend/hotels.php');
            const hotels = await response.json();
            return hotels;
        }

        // Delete hotel
        async function deleteHotel(id) {
            if (confirm('Are you sure you want to delete this hotel?')) {
                const response = await fetch('../backend/hotels.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                });
                const result = await response.json();
                if (result.success) {
                    location.reload();
                } else {
                    alert('Error deleting hotel');
                }
            }
        }

        // Search hotels
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', async () => {
            const searchQuery = searchInput.value.toLowerCase();
            const hotelsTable = document.getElementById('hotels-table');
            const rows = hotelsTable.getElementsByTagName('tr');
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const name = row.cells[1].textContent.toLowerCase();
                const location = row.cells[2].textContent.toLowerCase();
                if (name.includes(searchQuery) || location.includes(searchQuery)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>