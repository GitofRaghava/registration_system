<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow-lg rounded-xl p-8 max-w-md w-full">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Welcome, <?php htmlspecialchars($user['name'])?></h2>

        <?php if(!empty($user['profile'])):?>
            <img src="<?php echo htmlspecialchars($user['profile']);?>" alt="Profile Picture" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover border-2 border-gray-300">
        <?php endif;?>

        <div class="space-y-2 text-gray-700">
            <p><strong>Email:</strong><?php htmlspecialchars($user['email'])?></p>
            <p><strong>Gender:</strong><?php htmlspecialchars($user['gender'])?></p>
            <p><strong>Hobbies:</strong><?php htmlspecialchars($user['hobbies'])?></p>
        </div>
        <!-- logout -->
         <div class="mt-6 text-center">
            <a href="logout.php"
                class="inline-block bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md shadow-md transition">
                Logout
            </a>
        </div>

    </div>
</body>