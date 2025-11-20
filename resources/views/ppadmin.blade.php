<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg border-r border-gray-200">
            <!-- Logo Header -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-cube text-white text-sm"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-semibold text-gray-900">AdminHub</h1>
                        <p class="text-xs text-gray-500">v2.1.4</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="p-4">
                <div class="space-y-6">
                    <!-- Main -->
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide px-3 mb-3">Main</p>
                        <nav class="space-y-1">
                            <a href="#dashboard" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-home w-4 h-4 mr-3"></i>
                                Dashboard
                            </a>
                            <a href="#" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-chart-line w-4 h-4 mr-3"></i>
                                Analytics
                                <span class="ml-auto bg-red-100 text-red-800 text-xs font-medium px-2 py-0.5 rounded-full">8</span>
                            </a>
                            <a href="#" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-bell w-4 h-4 mr-3"></i>
                                Notifications
                            </a>
                        </nav>
                    </div>

                    <!-- Management -->
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide px-3 mb-3">Management</p>
                        <nav class="space-y-1">
                            <a href="#" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-users w-4 h-4 mr-3"></i>
                                Users
                            </a>
                            <a href="#" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-shopping-bag w-4 h-4 mr-3"></i>
                                Products
                            </a>
                            <a href="#" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-receipt w-4 h-4 mr-3"></i>
                                Orders
                                <span class="ml-auto bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full">3</span>
                            </a>
                            <a href="#" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-folder w-4 h-4 mr-3"></i>
                                Content
                            </a>
                        </nav>
                    </div>

                    <!-- Tools -->
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide px-3 mb-3">Tools</p>
                        <nav class="space-y-1">
                            <a href="#" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-file-alt w-4 h-4 mr-3"></i>
                                Reports
                            </a>
                            <a href="#" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-cog w-4 h-4 mr-3"></i>
                                Settings
                            </a>
                            <a href="#" class="nav-item flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-100">
                                <i class="fas fa-question-circle w-4 h-4 mr-3"></i>
                                Help Center
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- User Profile at Bottom -->
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200">
                <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                    <img class="w-8 h-8 rounded-full" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=32&h=32&fit=crop&crop=face" alt="Profile">
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-medium text-blue-900">John Mitchell</p>
                        <p class="text-xs text-blue-600">Administrator</p>
                    </div>
                    <i class="fas fa-user-check text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center space-x-4">
                        <button class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <div>
                            <h1 class="text-xl font-semibold text-gray-900">Profile Settings</h1>
                            <p class="text-sm text-gray-500">Manage your account information and preferences</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Profile Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <div class="max-w-4xl mx-auto space-y-6">
                    <!-- Profile Header -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="h-32 bg-gradient-to-r from-blue-500 to-purple-600"></div>
                        <div class="px-6 pb-6">
                            <div class="flex items-end space-x-5 -mt-12">
                                <img class="w-24 h-24 rounded-full border-4 border-white shadow-lg" 
                                     src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=96&h=96&fit=crop&crop=face" 
                                     alt="Profile Picture">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                                        <input type="text" value="John" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                                        <input type="text" value="Mitchell" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                        <input type="email" value="john.mitchell@company.com" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                        <input type="tel" value="+1 (555) 123-4567" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                                        <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option>Information Technology</option>
                                            <option>Human Resources</option>
                                            <option>Marketing</option>
                                            <option>Sales</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Job Title</label>
                                        <input type="text" value="System Administrator" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>
                                <div class="mt-6 flex justify-end">
                                    <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Save Changes
                                    </button>
                                </div>
                            </div>

                            <!-- Security Settings -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-6">Security Settings</h3>
                                <div class="space-y-6">
                                    <!-- Password -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                                        <input type="password" placeholder="Enter current password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                                            <input type="password" placeholder="Enter new password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                                            <input type="password" placeholder="Confirm new password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                    </div>
                                    
                                    <!-- Two Factor Authentication -->
                                    <div class="border-t border-gray-200 pt-6">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900">Two-Factor Authentication</h4>
                                                <p class="text-sm text-gray-500">Add an extra layer of security to your account</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" checked class="sr-only peer">
                                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- API Access -->
                                    <div class="border-t border-gray-200 pt-6">
                                        <div class="flex items-center justify-between mb-4">
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900">API Access</h4>
                                                <p class="text-sm text-gray-500">Manage your API keys and access tokens</p>
                                            </div>
                                            <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">Generate New Key</button>
                                        </div>
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <div class="flex items-center justify-between">
                                                <code class="text-sm text-gray-800 font-mono">sk_live_abc123...xyz789</code>
                                                <div class="flex space-x-2">
                                                    <button class="text-gray-400 hover:text-gray-600">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                    <button class="text-red-400 hover:text-red-600">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-2">Last used: 2 days ago</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6 flex justify-end">
                                    <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Update Security
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="space-y-6">
                            <!-- Account Stats -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Account Statistics</h3>
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Sessions Today</span>
                                        <span class="text-sm font-medium text-gray-900">7</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Total Logins</span>
                                        <span class="text-sm font-medium text-gray-900">1,247</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Failed Attempts</span>
                                        <span class="text-sm font-medium text-red-600">3</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Account Age</span>
                                        <span class="text-sm font-medium text-gray-900">1 year</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Activity -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Activity</h3>
                                <div class="space-y-4">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm text-gray-900">Password changed</p>
                                            <p class="text-xs text-gray-500">2 hours ago</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm text-gray-900">Logged in from new device</p>
                                            <p class="text-xs text-gray-500">1 day ago</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0 w-2 h-2 bg-yellow-500 rounded-full mt-2"></div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm text-gray-900">API key generated</p>
                                            <p class="text-xs text-gray-500">3 days ago</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0 w-2 h-2 bg-purple-500 rounded-full mt-2"></div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm text-gray-900">Profile updated</p>
                                            <p class="text-xs text-gray-500">1 week ago</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Preferences -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Preferences</h3>
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Email Notifications</span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" checked class="sr-only peer">
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                        </label>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">SMS Alerts</span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" class="sr-only peer">
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                        </label>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Marketing Updates</span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" checked class="sr-only peer">
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                        </label>
                                    </div>
                                    <div class="pt-4 border-t border-gray-200">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                                        <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option>English</option>
                                            <option>Spanish</option>
                                            <option>French</option>
                                            <option>German</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                                        <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option>UTC-5 (Eastern Time)</option>
                                            <option>UTC-6 (Central Time)</option>
                                            <option>UTC-7 (Mountain Time)</option>
                                            <option>UTC-8 (Pacific Time)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Danger Zone -->
                            <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6">
                                <h3 class="text-lg font-medium text-red-900 mb-4">Danger Zone</h3>
                                <div class="space-y-4">
                                    <button class="w-full text-left p-3 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-red-900">Deactivate Account</p>
                                                <p class="text-xs text-red-600">Temporarily disable your account</p>
                                            </div>
                                            <i class="fas fa-pause text-red-600"></i>
                                        </div>
                                    </button>
                                    <button class="w-full text-left p-3 border border-red-300 rounded-lg hover:bg-red-50 transition-colors">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-red-900">Delete Account</p>
                                                <p class="text-xs text-red-600">Permanently remove your account</p>
                                            </div>
                                            <i class="fas fa-trash text-red-600"></i>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle switches functionality
            const toggles = document.querySelectorAll('input[type="checkbox"]');
            toggles.forEach(toggle => {
                toggle.addEventListener('change', function() {
                    console.log('Toggle switched:', this.checked);
                });
            });

            // Form submission handling
            const forms = document.querySelectorAll('button[type="submit"], button:contains("Save")');
            forms.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Add form validation or submission logic here
                    console.log('Form submitted');
                });
            });

            // Back button functionality
            const backButton = document.querySelector('.fa-arrow-left').parentElement;
            backButton.addEventListener('click', function(e) {
                e.preventDefault();
                window.history.back();
            });
        });
    </script>
</body>
</html>pb-2">
                                    <h2 class="text-2xl font-bold text-gray-900">John Mitchell</h2>
                                    <p class="text-sm text-gray-500">Administrator • Joined March 2023</p>
                                    <div class="flex items-center space-x-4 mt-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <span class="w-1.5 h-1.5 mr-1.5 bg-green-400 rounded-full"></span>
                                            Active
                                        </span>
                                        <span class="text-sm text-gray-500">Last login: Today at 9:34 AM</span>
                                    </div>
                                </div>
                                <div class="ml-auto pb-2">
                                    <button class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-camera mr-2"></i>
                                        Change Photo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Personal Information -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Basic Information -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-lg font-medium text-gray-900">Personal Information</h3>
                                    <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">Edit</button>
                                </div>
                                <div class="