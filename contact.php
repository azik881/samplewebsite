<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add your form processing logic here
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // Process the form (you can add email sending logic here)
    // For now, we'll just redirect back with a success message
    header('Location: contact.php?success=1');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - My Awesome Website</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <style>
        :root {
            --primary: #4F46E5;
            --primary-light: #818CF8;
            --primary-dark: #4338CA;
            --secondary: #10B981;
            --dark: #1F2937;
            --light: #F9FAFB;
            --gray: #6B7280;
            --light-gray: #F3F4F6;
        }
        
        ::placeholder {
            @apply text-gray-500;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        body {
            @apply bg-gray-50;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        }
        
        .form-input, .form-textarea {
            @apply w-full px-4 py-3 rounded-lg border-4 border-gray-600 bg-white text-gray-800 focus:ring-2 focus:ring-primary/70 focus:border-primary transition-all duration-200 shadow-md;
            box-shadow: 0 1px 4px 0 rgba(0, 0, 0, 0.15);
        }
        
        .form-input:focus, .form-textarea:focus {
            @apply border-primary shadow-lg;
        }
        
        .form-input:hover, .form-textarea:hover {
            @apply border-gray-700 shadow-lg;
        }
        
        .btn-primary {
            @apply px-6 py-3 bg-primary text-white font-medium rounded-lg hover:bg-primary-dark transition-all duration-200 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 shadow-md hover:shadow-lg;
        }
        
        .contact-card {
            @apply bg-white rounded-xl p-8 shadow-sm border border-gray-100 transition-all duration-300 h-full flex flex-col;
        }
        
        .contact-card:hover {
            @apply shadow-lg -translate-y-1 border-primary/10;
        }
        
        .contact-icon {
            @apply w-14 h-14 rounded-xl bg-gradient-to-br from-primary to-primary-light text-white flex items-center justify-center text-2xl mb-6 shadow-md transition-transform duration-300;
        }
        
        .contact-card:hover .contact-icon {
            @apply scale-110;
        }
        
        .section-title {
            @apply text-4xl font-bold text-gray-900 mb-4 relative inline-block;
        }
        
        .section-title:after {
            content: '';
            @apply absolute bottom-0 left-0 w-16 h-1 bg-primary rounded-full;
        }
        
        .map-container {
            @apply rounded-xl overflow-hidden border-2 border-white shadow-xl;
        }
        
        .social-icon {
            @apply w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-all duration-200 hover:scale-110;
        }
    </style>
</head>
<body class="font-sans bg-gray-50">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 w-full bg-gradient-to-r from-primary to-primary-dark shadow-sm z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="website.php" class="text-2xl font-bold text-indigo-600">MySite</a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="website.php" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium">Home</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium">About</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium">Services</a>
                    <a href="contact.php" class="text-indigo-600 font-medium px-3 py-2 text-sm border-b-2 border-indigo-600">Contact</a>
                    <?php if(isset($_SESSION['username'])): ?>
                        <div class="relative group">
                            <button type="button" class="flex items-center space-x-1 px-3 py-2 text-sm font-medium text-gray-700 hover:text-indigo-700 focus:outline-none">
                                <span class="hidden sm:inline"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="hidden group-hover:block absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                                <a href="?logout=1" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium">Login</a>
                        <a href="register.php" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 transition-colors">Get Started</a>
                    <?php endif; ?>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button" class="text-gray-500 hover:text-gray-600 focus:outline-none">
                        <span class="sr-only">Open main menu</span>
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contact Section -->
    <div class="py-16 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl sm:tracking-tight lg:text-6xl">
                    Contact Us
                </h1>
                <p class="mt-5 max-w-xl mx-auto text-xl text-gray-500">
                    Have questions? We're here to help. Send us a message and we'll get back to you as soon as possible.
                </p>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="mb-8 p-4 bg-green-50 text-green-700 rounded-lg">
                    Thank you for your message! We'll get back to you soon.
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-12">
                <!-- Contact Form - Moved to left -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden order-1">
                    <div class="p-8 md:p-10 bg-gradient-to-br from-primary/5 to-primary/10">
                        <form action="contact.php" method="POST" class="space-y-6">
                            <div class="space-y-1">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-500"></i>
                                    </div>
                                    <input type="text" name="name" id="name" required 
                                           class="pl-10 form-input hover:border-gray-600 w-full"
                                           placeholder="John Doe">
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-500"></i>
                                    </div>
                                    <input type="email" name="email" id="email" required 
                                           class="pl-10 form-input hover:border-gray-600 w-full"
                                           placeholder="you@example.com">
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                                <div class="relative">
                                    <div class="absolute top-3 left-3">
                                        <i class="fas fa-comment text-gray-500"></i>
                                    </div>
                                    <textarea id="message" name="message" rows="4" required 
                                             class="form-textarea pl-10 hover:border-gray-600 w-full"
                                             placeholder="How can we help you?"></textarea>
                                </div>
                            </div>

                            <div class="pt-4">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300 transform hover:scale-[1.02]">
                                    <i class="fas fa-paper-plane mr-2"></i> Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Map Section - Moved to right -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden order-2">
                    <div class="p-6">
                        <div id="map" class="h-96 w-full rounded-lg overflow-hidden mb-4"></div>
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center text-gray-700 mb-3 sm:mb-0">
                                <i class="fas fa-map-marker-alt text-red-500 text-xl mr-3"></i>
                                <span>123 Business Street, City, State 12345</span>
                            </div>
                            <a href="https://maps.google.com?q=123+Business+Street+City+State+12345" 
                               target="_blank" 
                               class="inline-flex items-center justify-center px-4 py-2 border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors whitespace-nowrap">
                                <i class="fas fa-directions mr-2 text-primary"></i> Open in Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-primary to-primary-dark text-white py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to get started?</h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">Get in touch or create an account to see how we can help you.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#contact-form" class="px-8 py-3 bg-white text-primary font-medium rounded-lg hover:bg-gray-100 transition-colors">
                    Contact Sales
                </a>
                <a href="#" class="px-8 py-3 border-2 border-white text-white font-medium rounded-lg hover:bg-white/10 transition-colors">
                    Learn More
                </a>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="max-w-6xl mx-auto px-4">
            <div class="md:flex md:justify-between items-center">
                <div class="mb-8 md:mb-0 text-center md:text-left">
                    <h3 class="text-2xl font-bold text-white">MySite</h3>
                    <p class="mt-2 text-gray-300">Making the web a better place.</p>
                    <div class="mt-4 flex space-x-4 justify-center md:justify-start">
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-8 sm:grid-cols-3">
                    <div>
                        <h4 class="text-sm font-semibold uppercase tracking-wider">Navigation</h4>
                        <ul class="mt-4 space-y-2">
                            <li><a href="website.php" class="text-gray-400 hover:text-white">Home</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold uppercase tracking-wider">Legal</h4>
                        <ul class="mt-4 space-y-2">
                            <li><a href="#" class="text-gray-400 hover:text-white">Privacy Policy</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white">Terms of Service</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-700 pt-8 md:flex md:items-center md:justify-between">
                <div class="flex space-x-6 md:order-2">
                    <a href="#" class="text-gray-400 hover:text-white">
                        <span class="sr-only">Facebook</span>
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white">
                        <span class="sr-only">Twitter</span>
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white">
                        <span class="sr-only">Instagram</span>
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white">
                        <span class="sr-only">LinkedIn</span>
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
                <p class="mt-8 text-base text-gray-400 md:mt-0 md:order-1">
                    &copy; <?php echo date('Y'); ?> MySite. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Animation on Scroll -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out',
            offset: 100
        });
        
        // Initialize map
        document.addEventListener('DOMContentLoaded', function() {
            // Coordinates for the map center (adjust as needed)
            const map = L.map('map', {
                center: [14.5995, 120.9842],
                zoom: 16,
                zoomControl: true,
                scrollWheelZoom: false,
                dragging: !L.Browser.mobile,
                zoomAnimation: true,
                fadeAnimation: true,
                markerZoomAnimation: true
            });
            
            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Add a custom icon
            const customIcon = L.divIcon({
                className: 'custom-marker',
                html: '<div class="relative"><div class="absolute -left-6 -top-6 w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-full flex items-center justify-center text-white shadow-xl transform hover:scale-110 transition-transform"><i class="fas fa-map-marker-alt text-2xl"></i></div></div>',
                iconSize: [40, 40],
                iconAnchor: [20, 40],
                popupAnchor: [0, -40]
            });

            // Add a marker with custom icon
            const marker = L.marker([14.5995, 120.9842], {icon: customIcon})
                .addTo(map)
                .bindPopup(
                    '<div class="p-2">' +
                    '   <div class="font-bold text-lg text-primary mb-1">Our Office</div>' +
                    '   <div class="text-gray-700">123 Business Street, City</div>' +
                    '   <a href="https://maps.google.com?q=123+Business+Street+City+State+12345" target="_blank" class="mt-2 inline-block text-sm text-white bg-primary hover:bg-primary-dark px-3 py-1 rounded-md">Get Directions</a>' +
                    '</div>'
                );
            
            // Open popup by default
            setTimeout(() => {
                marker.openPopup();
            }, 1000);
                
            // Disable scroll zoom on mobile devices
            map.touchZoom.disable();
            map.doubleClickZoom.disable();
            map.boxZoom.disable();
            map.keyboard.disable();

            // Re-enable scroll zoom on desktop
            if (!L.Browser.mobile) {
                map.scrollWheelZoom.enable();
            }
        });
    </script>
</body>
</html>
