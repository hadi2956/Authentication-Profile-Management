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
  $newName = trim($_POST['full_name']);
  $newEmail = trim($_POST['email']);
  $userId = $_SESSION['user_id'];

  if (empty($newName) || empty($newEmail)) {
    $message = "সবগুলো ঘর পূরণ করুন!";
    $messageClass = "bg-red-100 text-red-700";
  } else {
    if ($userObj->updateProfile($userId, $newName, $newEmail)) {

      $_SESSION['user_name'] = $newName;
      $_SESSION['user_email'] = $newEmail;

      $message = "প্রোফাইল সফলভাবে আপডেট হয়েছে!";
      $messageClass = "bg-green-100 text-green-700";
    } else {
      $message = "আপডেট করা সম্ভব হয়নি। হয়তো ইমেইলটি অন্য কেউ ব্যবহার করছে।";
      $messageClass = "bg-red-100 text-red-700";
    }
  }
}


$currentName = $_SESSION['user_name'];
$currentEmail = $_SESSION['user_email'];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Profile | Interactive Cares</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap");

    body {
      font-family: "Inter", sans-serif;
    }

    .sidebar-link {
      transition: all 0.2s ease;
    }

    .sidebar-link:hover,
    .sidebar-link.active {
      background-color: #f3f4f6;
      border-left: 4px solid #4f46e5;
    }
  </style>
</head>

<body class="bg-gray-50 min-h-screen">
  <div class="flex flex-col lg:flex-row min-h-screen">
    <aside class="lg:w-64 bg-white shadow-lg z-10 lg:h-screen lg:sticky lg:top-0">
      <div class="p-6 border-b">
        <div class="flex items-center space-x-3">
          <div class="bg-gradient-to-r from-indigo-500 to-purple-600 w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold">IC</div>
          <h1 class="font-bold text-lg bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Interactive Cares</h1>
        </div>
      </div>
      <div class="p-4">
        <nav class="space-y-1">
          <a href="dashboard.php" class="flex items-center space-x-3 p-3 rounded-lg sidebar-link"><span class="font-medium">My Profile</span></a>
          <a href="edit-profile.php" class="flex items-center space-x-3 p-3 rounded-lg sidebar-link active"><span class="font-medium">Edit Profile</span></a>
          <a href="change-password.php" class="flex items-center space-x-3 p-3 rounded-lg sidebar-link"><span class="font-medium">Change Password</span></a>
          <a href="logout.php" class="flex items-center space-x-3 p-3 rounded-lg sidebar-link text-red-600"><span class="font-medium">Logout</span></a>
        </nav>
      </div>
    </aside>

    <main class="flex-1 p-6 lg:p-8">
      <div class="max-w-4xl">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Profile</h2>

        <?php if ($message != ""): ?>
          <div class="p-4 mb-6 rounded-xl <?php echo $messageClass; ?>">
            <?php echo $message; ?>
          </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow p-6">
          <form action="edit-profile.php" method="POST" class="space-y-6">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
              <input type="text" name="full_name" value="<?php echo htmlspecialchars($currentName); ?>" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none" required />
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
              <input type="email" name="email" value="<?php echo htmlspecialchars($currentEmail); ?>" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none" required />
            </div>
            <div class="flex justify-end">
              <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl hover:shadow-lg transition-all">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</body>

</html>