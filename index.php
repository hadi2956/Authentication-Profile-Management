<?php
session_start();

// যদি ইউজার আগে থেকেই লগইন করা থাকে, তবে তাকে সরাসরি ড্যাশবোর্ডে পাঠিয়ে দাও
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Welcome | Interactive Cares</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap");

        body {
            font-family: "Inter", sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-600 to-purple-700 min-h-screen flex items-center justify-center p-6 text-white">
    <div class="max-w-2xl text-center space-y-8">
        <div class="space-y-4">
            <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight">
                Interactive Cares
            </h1>
            <p class="text-xl text-indigo-100">
                অ্যাসাইনমেন্ট-০২: অথেন্টিকেশন এবং প্রোফাইল ম্যানেজমেন্ট সিস্টেমে আপনাকে স্বাগতম।
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="login.php" class="w-full sm:w-auto px-8 py-4 bg-white text-indigo-600 font-bold rounded-xl shadow-lg hover:bg-indigo-50 transition-all transform hover:-translate-y-1 text-center">
                Sign In
            </a>
            <a href="signup.php" class="w-full sm:w-auto px-8 py-4 bg-transparent border-2 border-white text-white font-bold rounded-xl hover:bg-white hover:text-indigo-600 transition-all transform hover:-translate-y-1 text-center">
                Create Account
            </a>
        </div>

        <div class="pt-12 text-indigo-200 text-sm">
            Built with PHP (OOP), MySQL & Tailwind CSS
        </div>
    </div>
</body>

</html>