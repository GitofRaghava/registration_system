<?php include 'register.php'; ?>

<!DOCTYPE html>
<head>
    <html lang ="en">
        <meta charset = "UTF-8">
        <title>Register</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </html>
</head>
<body class="bg-gradient-to-r from-blue-400 via-purple-500 to pink-500 min-h-screen flex items-center justify-center">
    <form action="register.php" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-lg shadow-lg w-full max-w-2xl">
        <h2 class="text-3xl font-bold text-center mb-6 text-gray-700">User Registration</h2>

        <!-- info -->
        <div class="grid grid-cols-2 gap-4">
            <input type="text" name="first_name" placeholder = "First Name" class="input">
            <input type="text" name="last_name" placeholder="Last Name" class="input">
        </div>

        <input type="text" name="username" placeholder="Username" class="input mt-4"/>
        <input type="password" name="password" placeholder="Password" class="input mt-4"/>
        <input type="password" name="confirm_password" placeholder="Confirm Password" input="input mt-4">

 
        <!-- courses -->
        <div class="mt-4">
            <p class="text-sm font-semibold">Courses:</p>
            <?php foreach(['PHP','Angular','Python','React'] as $course):?>
                <label class="inline-block mr-4">
                    <input type="checkbox" name="courses[]" value="<?= $course?>" />
                </label>
                <?php endforeach;?>
        </div>

        <!-- education -->
         <div class="mt-4">
                <p class="text-sm font-semibold">Education:</p>
                <?php foreach(['B.Tech', 'M.Tech', 'phD']as $edus):?>
                    <label class="inline-block mr-4">
                        <input type="radio" name="education" value="<?=$edus?>">
                        <?= $edus ?>
                    </label>
                <?php endforeach; ?>
         </div>

         <!-- profile picture -->
            <div class="mt-4">
                <label class="block font-semibold">Upload Profile Picture</label>
                <input type="file" name="profile" class="input">
            </div>
            <!-- role -->
                <div class="mt-4">
                    <label class="block font-semibold">Select Role</label>
                    <select name="role" class="input">
                        <option value="">-- Select Role --</option>
                        <option value="Admin">Admin</option>
                        <option value="User">User</option>
                    </select>
                </div>

            <!-- submit -->
            <div class="mt-6">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Register
                </button>
            </div>
    </form>

            <!-- error mssg -->
            <?php if (!empty($errors)): ?>
            <div class="text-red-500">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <!-- success mssg -->
        <?php if ($success): ?>
            <div class="text-green-500">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

</body>