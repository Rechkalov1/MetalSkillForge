<?php

ob_start();

function getFormValue(array $post, array $possibleNames): string {
    foreach ($possibleNames as $name) {
        if (isset($post[$name])) {
            return trim($post[$name]);
        }
    }
    return '';
}

$serviceNames = ['service-name', 'service', 'nameService', 'title_service', 'service_name', 'selected-service'];
$tariffNames = ['selected-tariff', 'tariff', 'selected_tariff', 'my-tariff', 'tariff-name'];
$hotelNames = ['name_hotel', 'hotel-title', 'title_hotel', 'selected-hotel'];

$selectedService = getFormValue($_POST, $serviceNames);
$selectedTariff = getFormValue($_POST, $tariffNames);
$selectedHotel = getFormValue($_POST, $hotelNames);

$data = implode("\n", $_POST);
$domain = $_SERVER["HTTP_HOST"];
$to = "lead@" . $domain;
$subject = "Lead";
$message = $data;
$headers = "From: sender@" . $domain;

if (mail($to, $subject, $message, $headers)) {
    // echo "The message has been sent successfully!";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribed Successfully</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap">
    
<link rel="stylesheet" href="frontend/global.css">
<link rel="icon" type="image/png" href="frontend/visuals/favicon.png">
</head>
<body class="bg-gray-900 text-white font-poppins antialiased">

    <header class="bg-gray-950 shadow-lg py-4 fixed top-0 left-0 w-full z-50">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <a href="./" class="flex items-center space-x-2">
                <img src="frontend/visuals/logo.png" alt="MetaSkillForge Logo" class="h-8 w-8">
                <span class="text-2xl font-bold text-green-400">MetaSkillForge</span>
            </a>
            <nav class="hidden md:flex space-x-8">
                <a href="index.html#ritual-intro" class="text-gray-300 hover:text-green-400 transition duration-300">The Ritual</a>
                <a href="index.html#why-it-worked" class="text-gray-300 hover:text-green-400 transition duration-300">The Belief</a>
                <a href="index.html#culture" class="text-gray-300 hover:text-green-400 transition duration-300">Culture</a>
                <a href="index.html#contact-form" class="text-gray-300 hover:text-green-400 transition duration-300">Contact</a>
            </nav>
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-300 hover:text-green-400 focus:outline-none">
                    <i class="bx bx-menu text-3xl"></i>
                </button>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-gray-900 py-4 absolute top-full left-0 w-full shadow-lg">
            <nav class="flex flex-col items-center space-y-4">
                <a href="index.html#ritual-intro" class="text-gray-300 hover:text-green-400 transition duration-300 py-2 w-full text-center" data-scroll-to="#ritual-intro">The Ritual</a>
                <a href="index.html#why-it-worked" class="text-gray-300 hover:text-green-400 transition duration-300 py-2 w-full text-center" data-scroll-to="#why-it-worked">The Belief</a>
                <a href="index.html#culture" class="text-gray-300 hover:text-green-400 transition duration-300 py-2 w-full text-center" data-scroll-to="#culture">Culture</a>
                <a href="index.html#contact-form" class="text-gray-300 hover:text-green-400 transition duration-300 py-2 w-full text-center" data-scroll-to="#contact-form">Contact</a>
            </nav>
        </div>
    </header>

    <main class="pt-20">
        <div class="container mx-auto px-4 py-8">
            <section style="min-height: 56vh; display: flex; align-items: center; justify-content: center;">
<div id="subscription-confirmation" class="thank-you-message">
  <p>Thank you for subscribing! Your subscription is confirmed, and we're excited to share exclusive content, insightful articles, and special offers directly with you.</p>
  <p>Stay tuned for regular updates that bring you news, tips, and more—all tailored to spark your creativity and keep you informed.</p>
</div>
</section>
        </div>
    </main>

    <footer class="bg-gray-950 text-white py-10 text-center relative z-40">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-4 text-green-400">
                Stay Updated with MetaSkillForge
            </h2>
            <p class="text-gray-400 mb-6 max-w-2xl mx-auto">
                Subscribe to our newsletter for more nostalgic dives into gaming history and the latest updates.
            </p>
            <form id="newsletter-form" action="newsletter-subscribed.php" method="POST" class="flex flex-col md:flex-row justify-center items-center gap-4 max-w-lg mx-auto mb-8">
                <input type="email" name="email" placeholder="Your Email Address" class="p-3 rounded-lg bg-gray-800 border border-gray-700 text-white w-full md:w-2/3 focus:outline-none focus:ring-2 focus:ring-blue-500" required pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="Please enter a valid email address.">
                <button type="submit" class="play-btn">
                    Subscribe
                </button>
            </form>
            <div id="success-message" class="hidden mt-4 text-green-500 font-semibold mb-8">
                Thanks for subscribing! You're now part of the MetaSkillForge community.
            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                <p>&copy; 2025 MetaSkillForge. All rights reserved.</p>
                <div class="flex flex-wrap justify-center md:justify-end gap-4 mt-4 md:mt-0">
                    <a href="privacy-notice.html" class="hover:text-gray-300">Privacy Policy</a>
                    <a href="terms-use.html" class="hover:text-gray-300">Terms of Service</a>
                    <a href="liability-disclaimer.html" class="hover:text-gray-300">Disclaimer</a>
                    <a href="cookie-policy.html" class="hover:text-gray-300">Cookie Policy</a>
                </div>
            </div>
            <div class="mt-8 text-gray-500">
                <p>Contact us: <a href="mailto:info@MetaSkillForge.com" class="hover:text-gray-300 word-break: break-all">info@MetaSkillForge.com</a> | Phone: <a href="tel:61886688137" class="hover:text-gray-300">61886688137</a> | Address: 33, Kirkstone Road, 3030, Melbourne, Australia</p>
            </div>
        </div>
    </footer>

    
    <div id="cookie-banner" class="fixed bottom-0 left-0 right-0 bg-gray-800 text-white p-4 flex flex-col md:flex-row items-center justify-between shadow-lg z-50 hidden">
        <p class="mb-2 md:mb-0 md:mr-4">We use cookies to enhance your experience. By continuing, you agree to our <a href="cookie-policy.html" class="text-blue-400 hover:underline">Cookie Policy</a>.</p>
        <div class="flex space-x-2">
            <button id="accept-all-cookies" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg transition duration-300 whitespace-normal break-words text-center">Accept All</button>
            <button id="configure-cookies" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition duration-300 whitespace-normal break-words text-center">Configure</button>
        </div>
    </div>

    
    <div id="cookie-modal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-[100] hidden">
        <div class="bg-gray-900 p-8 rounded-lg shadow-xl max-w-md w-full m-4 border border-gray-700">
            <h3 class="text-2xl font-bold mb-6 text-green-400">Cookie Settings</h3>
            <div class="space-y-4">
                <div>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" id="essential-cookies" class="form-checkbox h-5 w-5 text-blue-600" checked disabled>
                        <span class="ml-3 text-gray-300">Essential Cookies <span class="text-xs text-gray-500">(Always active)</span></span>
                    </label>
                    <p class="text-gray-500 text-sm ml-8">These cookies are necessary for the website to function and cannot be switched off.</p>
                </div>
                <div>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" id="analytics-cookies" class="form-checkbox h-5 w-5 text-blue-600">
                        <span class="ml-3 text-gray-300">Analytics Cookies</span>
                    </label>
                    <p class="text-gray-500 text-sm ml-8">These cookies help us understand how visitors interact with our website.</p>
                </div>
                <div>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" id="marketing-cookies" class="form-checkbox h-5 w-5 text-blue-600">
                        <span class="ml-3 text-gray-300">Marketing Cookies</span>
                    </label>
                    <p class="text-gray-500 text-sm ml-8">These cookies are used to track visitors across websites to display relevant ads.</p>
                </div>
            </div>
            <div class="mt-8 flex justify-end space-x-4">
                <button id="save-cookie-settings" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-5 rounded-lg transition duration-300 whitespace-normal break-words text-center">Save Selection</button>
                <button id="cancel-cookie-settings" class="bg-gray-600 hover:bg-gray-700 text-white py-2 px-5 rounded-lg transition duration-300 whitespace-normal break-words text-center">Cancel</button>
            </div>
        </div>
    </div>

    </script>
<script src="frontend/global.js"></script>
</body>
</html>
<?php
$page = ob_get_clean();

$page = str_replace('{{service-name-policy}}', htmlspecialchars($selectedService), $page);
$page = str_replace('{{tariff-name-policy}}', htmlspecialchars($selectedTariff), $page);
$page = str_replace('{{hotel-name-policy}}', htmlspecialchars($selectedHotel), $page);

echo $page;
?>