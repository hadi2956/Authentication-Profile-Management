<?php
session_start();
require_once 'config.php';
require_once 'classes/User.php';


if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$userObj = new User($pdo);
$message = "";
$messageClass = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $currentPass = $_POST['current_password'];
  $newPass = $_POST['new_password'];
  $confirmPass = $_POST['confirm_password'];
  $userId = $_SESSION['user_id'];

  if (empty($currentPass) || empty($newPass) || empty($confirmPass)) {
    $message = "সবগুলো ঘর পূরণ করুন!";
    $messageClass = "bg-red-100 text-red-700";
  } elseif ($newPass !== $confirmPass) {
    $message = "নতুন পাসওয়ার্ড দুটি মেলেনি!";
    $messageClass = "bg-red-100 text-red-700";
  } elseif (strlen($newPass) < 6) {
    $message = "নতুন পাসওয়ার্ড অন্তত ৬ অক্ষরের হতে হবে!";
    $messageClass = "bg-red-100 text-red-700";
  } else {
    if ($userObj->changePassword($userId, $currentPass, $newPass)) {
      $message = "পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে!";
      $messageClass = "bg-green-100 text-green-700";
    } else {
      $message = "বর্তমান পাসওয়ার্ডটি সঠিক নয়!";
      $messageClass = "bg-red-100 text-red-700";
    }
  }
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Change Password | Interactive Cares</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url("https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap");

    body {
      font-family: "Inter", sans-serif;
    }
  </style>
</head>

<body class="bg-gray-50 min-h-screen">
  <div class="flex flex-col lg:flex-row min-h-screen">
    <aside class="lg:w-64 bg-white shadow-lg p-4">
      <nav class="space-y-1">
        <a href="dashboard.php" class="block p-3 rounded-lg hover:bg-gray-100">My Profile</a>
        <a href="edit-profile.php" class="block p-3 rounded-lg hover:bg-gray-100">Edit Profile</a>
        <a href="change-password.php" class="block p-3 rounded-lg bg-indigo-50 border-l-4 border-indigo-600 font-medium">Change Password</a>
        <a href="logout.php" class="block p-3 rounded-lg text-red-600 hover:bg-red-50">Logout</a>
      </nav>
    </aside>

    <main class="flex-1 p-8">
      <div class="max-w-xl">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Change Password</h2>

        <?php if ($message != ""): ?>
          <div class="p-4 mb-6 rounded-xl <?php echo $messageClass; ?>">
            <?php echo $message; ?>
          </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow p-6">
          <form action="change-password.php" method="POST" class="space-y-6">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Current Password</label>
              <input type="password" name="current_password" required class="w-full p-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
              <input type="password" name="new_password" required class="w-full p-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm New Password</label>
              <input type="password" name="confirm_password" required class="w-full p-3 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••" />
            </div>
            <div class="flex justify-end">
              <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transition-all">Update Password</button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</body>

</html>