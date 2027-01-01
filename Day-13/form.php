<?php

    $con = mysqli_connect("localhost", "root", "", "guests_lab") or die("db not connected");

    if(isset($_POST['submit'])){
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];
        $comment = $_POST['comment'];

        $que = "insert into guests(`firstname`, `lastname`, `email`, `comment`) values ('$firstname', '$lastname', '$email', '$comment')";

        $que1 = mysqli_query($con, $que);

    }
    

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Form</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#0a0a0a] text-neutral-100 flex items-center justify-center p-6 selection:bg-indigo-500/30 selection:text-indigo-200">

    <!-- Subtle background glow -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-600/15 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-violet-600/15 rounded-full blur-3xl"></div>
    </div>

    <!-- Form Card -->
    <div class="relative w-full max-w-lg rounded-2xl bg-[#111113]/90 backdrop-blur-xl border border-neutral-800/80 shadow-2xl shadow-black/60 p-8 sm:p-10">

        <!-- Header -->
        <div class="mb-8">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-neutral-900 border border-neutral-800 text-xs font-medium text-indigo-400 mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                Get in touch
            </div>
            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                Send us a message
            </h1>
            <p class="mt-2 text-sm text-neutral-400">
                Fill out the form below and we'll get back to you as soon as possible.
            </p>
        </div>

        <!-- Form -->
        <form action="#" method="POST" class="space-y-5">

            <!-- First Name & Last Name Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="firstname" class="block text-xs font-medium uppercase tracking-wider text-neutral-400 mb-2">
                        First Name
                    </label>
                    <input
                        type="text"
                        id="firstname"
                        name="firstname"
                        placeholder="John"
                        required
                        class="w-full rounded-xl bg-neutral-900/90 border border-neutral-800 px-4 py-3 text-sm text-white placeholder-neutral-600 outline-none transition duration-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 hover:border-neutral-700" />
                </div>

                <div>
                    <label for="lastname" class="block text-xs font-medium uppercase tracking-wider text-neutral-400 mb-2">
                        Last Name
                    </label>
                    <input
                        type="text"
                        id="lastname"
                        name="lastname"
                        placeholder="Doe"
                        required
                        class="w-full rounded-xl bg-neutral-900/90 border border-neutral-800 px-4 py-3 text-sm text-white placeholder-neutral-600 outline-none transition duration-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 hover:border-neutral-700" />
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-medium uppercase tracking-wider text-neutral-400 mb-2">
                    Email
                </label>
                <input
                    type="text"
                    id="email"
                    name="email"
                    placeholder="john.doe@example.com"
                    required
                    class="w-full rounded-xl bg-neutral-900/90 border border-neutral-800 px-4 py-3 text-sm text-white placeholder-neutral-600 outline-none transition duration-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 hover:border-neutral-700" />
            </div>

            <!-- Comment -->
            <div>
                <label for="comment" class="block text-xs font-medium uppercase tracking-wider text-neutral-400 mb-2">
                    Comment
                </label>
                <textarea
                    id="comment"
                    name="comment"
                    rows="4"
                    placeholder="Write your message here..."
                    required
                    class="w-full rounded-xl bg-neutral-900/90 border border-neutral-800 px-4 py-3 text-sm text-white placeholder-neutral-600 outline-none transition duration-200 resize-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 hover:border-neutral-700"></textarea>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                name="submit"
                class="w-full mt-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition duration-200 hover:from-indigo-500 hover:to-violet-500 hover:shadow-indigo-500/35 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-indigo-500/40">
                Submit Message
            </button>

        </form>
    </div>

</body>

</html>