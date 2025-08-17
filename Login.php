<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body>
    <body class="m-0 p-0">
  <nav class="bg-gradient-to-b from-[#320078] to-[#5300C7] border-gray-200">
  <div class="w-full h-25 flex flex-wrap items-center justify-between mx-auto px-4 py-2.5">
    <div class="text-left text-2xl font-bold text-white ml-5"> SHARESPHERE </div>
    <div class="hidden w-full md:block md:w-auto" id="navbar-dropdown">
      <ul class="flex flex-col font-medium p-4 mt-4 border border-gray-100 rounded-lg md:flex-row md:mt-0 md:text-sm  md:border-0 dark:border-gray-700 md:space-x-8 md:rtl:space-x-reverse">
        <li>
          <a href="#" class="block py-2 px-3 text-white rounded-sm md:bg-transparent md:p-0 md:dark:text-white" aria-current="page">Home</a>
        </li>
        <li>
            <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbar" class="flex items-center justify-between w-full py-2 px-3 text-gray-700 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 md:w-auto dark:text-gray-400 dark:hover:text-white dark:focus:text-white dark:border-gray-700 dark:hover:bg-gray-700 md:dark:hover:bg-transparent">About <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
  </svg></button>
            <div id="dropdownNavbar" class="z-10 hidden font-normal bg-gradient-to-b from-purple-950 to-blue-700 divide-y divide-gray-100 rounded-lg shadow-sm w-44">
                <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownLargeButton">
                  <li>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Goals</a>
                  </li>
                  <li>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Learn</a>
                  </li>
                </ul>
            </div>
        </li>
        </ul>
    </div>
  </div>
  </nav>
</style>

    <div class="w-full max-w-sm p-4 bg-gradient-to-b from-[#320078] to-[#5300C7] border border-gray-200 rounded-lg shadow-sm sm:p-6 md:p-8 dark:border-gray-700 absolute top-35 right-3">
      <input type="checkbox" id="toggle-card" class="hidden peer" />

      <form class="space-y-6 peer-checked:hidden">
        <h1 class="text-xl font-medium text-gray-900 dark:text-white">Sign in to our platform</h1>
        <div>
            <label for="email" class="block mb-2 text-sm font-medium text-white">Your Username</label>
            <input type="email" name="email" id="email" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Username" required />
        </div>
        <div>
            <label for="password" class="block mb-2 text-sm font-medium text-white">Your Password</label>
            <input type="password" name="password" id="password" placeholder="••••••••" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required />
        </div>
        <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Login to your account</button>
        <div class="text-sm font-medium text-gray-500 dark:text-gray-300">
            Not registered? <label for="toggle-card" class="text-blue-700 hover:underline cursor-pointer">Create account</label>
        </div>
      </form>

      <form class="space-y-6 hidden peer-checked:block">
        <h1 class="text-xl font-medium text-gray-900 dark:text-white">Register to our platform</h1>
        <div>
            <label for="firstname" class="block mb-2 text-sm font-medium text-white">First Name</label>
            <input type="firstname" name="firstname" id="firstname" placeholder="Isaac Josh" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required />
        </div>
        <div>
            <label for="lastname" class="block mb-2 text-sm font-medium text-white">Last Name</label>
            <input type="lastname" name="lastname" id="lastname" placeholder="Banzuela" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required />
        </div>
        <div>
            <label for="username" class="block mb-2 text-sm font-medium text-white">Your Username</label>
            <input type="username" name="username" id="username" placeholder="Username" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required />
        </div>
        <div>
            <label for="password" class="block mb-2 text-sm font-medium text-white">Your Password</label>
            <input type="password" name="password" id="password" placeholder="••••••••" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required />
        </div>
        <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Login to your account</button>
        <div class="text-sm font-medium text-gray-500 dark:text-gray-300">
            Already has an account? <label for="toggle-card" class="text-blue-700 hover:underline cursor-pointer">Create account</label>
        </div>
    </form>
</div>

<style>
@keyframes slide {
  0%, 20%    { transform: translateY(0%); }

  30%, 50%   { transform: translateY(-33.333%); }

  60%, 80%   { transform: translateY(-66.666%); }

  90%, 100%  { transform: translateY(0%); }
}

.animate-slide {
  animation: slide 12s infinite ease-in-out;
  will-change: transform;
}
</style>

<div class="w-210 h-150 p-8 border border-gray-200 rounded-lg shadow-black shadow-lg absolute top-30 left-9 overflow-hidden" style="background: radial-gradient(circle at bottom right, white 0%, transparent 40%), white;">
  <h2 class="text-3xl font-bold text-gray-900 mb-6">WELCOME TO SHARESPARE</h2>

  <div class="relative h-90 overflow-hidden">
    <div class="absolute top-0 left-0 w-full animate-slide">
      
      <div class="flex items-start justify-between p-4 h-100">
        <img class="h-90 max-w-full" src="miah.jpg">
      </div>

      <div class="flex items-start justify-between p-4 h-100">
        <img class="h-85 max-w-full" src="3800414.png" alt="image description">
        <div class="ml-6 flex flex-col">
          <h3 class="mb-3 text-2xl font-bold text-gray-900">Collaborate Easily</h3>
          <p class="text-gray-500">Work with others in real-time and improve your learning journey.</p>
        </div>
      </div>

      <div class="flex items-start justify-between p-4 h-100">
        <img class="h-85 max-w-full" src="3800414.png" alt="image description">
        <div class="ml-6 flex flex-col">
          <h3 class="mb-3 text-2xl font-bold text-gray-900">Track Progress</h3>
          <p class="text-gray-500">Monitor how you grow and keep pushing forward!</p>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
  </body>
</html>
