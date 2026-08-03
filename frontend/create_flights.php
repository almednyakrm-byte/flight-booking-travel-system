<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include the database connection file
include '../backend/db.php';

// Get the module slug
$mod_slug = 'flights';

// Set the page title
$page_title = 'Create Flight';

// Set the form action URL
$form_action = '../backend/flights.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-5xl mx-auto p-4 sm:p-6 md:p-8 bg-white rounded shadow-md">
        <h2 class="text-2xl text-sky-500 font-bold mb-4">Create Flight</h2>
        <form id="create-flight-form">
            <div class="mb-4">
                <label for="flight_number" class="block text-sm font-medium text-gray-700">Flight Number</label>
                <input type="text" id="flight_number" name="flight_number" class="mt-1 focus:ring-sky-500 focus:border-sky-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label for="departure_airport" class="block text-sm font-medium text-gray-700">Departure Airport</label>
                <input type="text" id="departure_airport" name="departure_airport" class="mt-1 focus:ring-sky-500 focus:border-sky-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label for="arrival_airport" class="block text-sm font-medium text-gray-700">Arrival Airport</label>
                <input type="text" id="arrival_airport" name="arrival_airport" class="mt-1 focus:ring-sky-500 focus:border-sky-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label for="departure_time" class="block text-sm font-medium text-gray-700">Departure Time</label>
                <input type="datetime-local" id="departure_time" name="departure_time" class="mt-1 focus:ring-sky-500 focus:border-sky-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label for="arrival_time" class="block text-sm font-medium text-gray-700">Arrival Time</label>
                <input type="datetime-local" id="arrival_time" name="arrival_time" class="mt-1 focus:ring-sky-500 focus:border-sky-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label for="aircraft_type" class="block text-sm font-medium text-gray-700">Aircraft Type</label>
                <select id="aircraft_type" name="aircraft_type" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-sky-500 focus:border-sky-500 sm:text-sm">
                    <option value="">Select Aircraft Type</option>
                    <option value="Boeing 737">Boeing 737</option>
                    <option value="Airbus A320">Airbus A320</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <button type="submit" class="py-2 px-4 bg-orange-300 text-white rounded hover:bg-orange-400 focus:ring-orange-300 focus:ring-offset-orange-200">Create Flight</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-flight-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/flights.php',
                    data: formData,
                    success: function(data) {
                        window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                    }
                });
            });
        });
    </script>
</body>
</html>