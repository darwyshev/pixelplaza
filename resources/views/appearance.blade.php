{{-- resources/views/app-appearance.blade.php --}}
@extends('sidebar')


@section('title', 'PIXEL PLAZA - App Appearance')
@section('page-title', 'Customize App Appearance')

@push('styles')
<style>
    .theme-transition {
        transition: all 0.5s ease-in-out;
    }
    
    .layout-active {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
    }
    
    .template-hover:hover {
        transform: scale(1.08) rotate(2deg);
    }           
    
    .color-picker {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .color-picker:hover {
        transform: scale(1.2);
    } 
    
    .color-active {
        ring-width: 3px;
        transform: scale(1.15);
    }
</style>
@endpush

@section('content')
<div class="space-y-8" id="app-appearance">
    <!-- Header Section -->
    <div id="headerSection" class="theme-transition bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-700 rounded-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black bg-opacity-10"></div>
        <div class="absolute top-0 right-0 w-48 h-48 bg-white bg-opacity-5 rounded-full -mr-24 -mt-24"></div>
        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-2">App Appearance Settings</h2>
            <p class="text-blue-100 text-lg">Customize your mobile app's look and feel</p>
        </div>
    </div>

    <!-- Alert Success -->
    <div id="successAlert" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl" role="alert">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <span class="font-medium">Theme applied successfully!</span>
        </div>
    </div>

    <!-- Mobile Preview & Layout Selection -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Layout Selection -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Layout Options -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-mobile-alt text-blue-600 mr-3"></i>
                    Layout Style
                </h3>
                <p class="text-gray-600 text-sm mb-6">Choose your preferred layout style for the mobile app interface</p>
                
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="layout-option theme-transition border-2 border-blue-500 rounded-xl p-4 bg-blue-50 cursor-pointer hover:shadow-lg layout-active" 
                         data-layout="modern" onclick="selectLayout('modern', this)">
                        <div class="bg-white rounded-lg p-3 mb-3 shadow-sm">
                            <div class="w-full h-16 bg-gradient-to-r from-blue-400 to-indigo-500 rounded mb-2"></div>
                            <div class="space-y-1">
                                <div class="w-full h-2 bg-gray-200 rounded"></div>
                                <div class="w-3/4 h-2 bg-gray-200 rounded"></div>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-center text-gray-700">Modern</p>
                    </div>
                    
                    <div class="layout-option theme-transition border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:shadow-lg hover:border-blue-300" 
                         data-layout="classic" onclick="selectLayout('classic', this)">
                        <div class="bg-white rounded-lg p-3 mb-3 shadow-sm">
                            <div class="w-full h-16 bg-gradient-to-r from-purple-400 to-pink-500 rounded mb-2"></div>
                            <div class="space-y-1">
                                <div class="w-full h-2 bg-gray-200 rounded"></div>
                                <div class="w-2/3 h-2 bg-gray-200 rounded"></div>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-center text-gray-700">Classic</p>
                    </div>
                    
                    <div class="layout-option theme-transition border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:shadow-lg hover:border-blue-300" 
                         data-layout="minimal" onclick="selectLayout('minimal', this)">
                        <div class="bg-white rounded-lg p-3 mb-3 shadow-sm">
                            <div class="w-full h-16 bg-gradient-to-r from-indigo-400 to-purple-500 rounded mb-2"></div>
                            <div class="space-y-1">
                                <div class="w-full h-2 bg-gray-200 rounded"></div>
                                <div class="w-4/5 h-2 bg-gray-200 rounded"></div>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-center text-gray-700">Minimal</p>
                    </div>
                </div>
            </div>

            <!-- Color Theme Selection -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-palette text-blue-600 mr-3"></i>
                    Color Themes
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                        <span class="font-medium text-gray-700">Primary Color</span>
                        <div class="flex space-x-2">
                            <div class="color-picker w-8 h-8 bg-blue-500 rounded-full border-2 border-white shadow-lg ring-2 ring-blue-300 color-active" 
                                 data-color="blue" data-type="primary" onclick="selectColor('blue', 'primary', this)"></div>
                            <div class="color-picker w-8 h-8 bg-indigo-500 rounded-full border-2 border-white shadow-lg hover:ring-2 hover:ring-indigo-300" 
                                 data-color="indigo" data-type="primary" onclick="selectColor('indigo', 'primary', this)"></div>
                            <div class="color-picker w-8 h-8 bg-purple-500 rounded-full border-2 border-white shadow-lg hover:ring-2 hover:ring-purple-300" 
                                 data-color="purple" data-type="primary" onclick="selectColor('purple', 'primary', this)"></div>
                            <div class="color-picker w-8 h-8 bg-violet-500 rounded-full border-2 border-white shadow-lg hover:ring-2 hover:ring-violet-300" 
                                 data-color="violet" data-type="primary" onclick="selectColor('violet', 'primary', this)"></div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                        <span class="font-medium text-gray-700">Accent Color</span>
                        <div class="flex space-x-2">
                            <div class="color-picker w-8 h-8 bg-cyan-500 rounded-full border-2 border-white shadow-lg ring-2 ring-cyan-300 color-active" 
                                 data-color="cyan" data-type="accent" onclick="selectColor('cyan', 'accent', this)"></div>
                            <div class="color-picker w-8 h-8 bg-pink-500 rounded-full border-2 border-white shadow-lg hover:ring-2 hover:ring-pink-300" 
                                 data-color="pink" data-type="accent" onclick="selectColor('pink', 'accent', this)"></div>
                            <div class="color-picker w-8 h-8 bg-rose-500 rounded-full border-2 border-white shadow-lg hover:ring-2 hover:ring-rose-300" 
                                 data-color="rose" data-type="accent" onclick="selectColor('rose', 'accent', this)"></div>
                            <div class="color-picker w-8 h-8 bg-teal-500 rounded-full border-2 border-white shadow-lg hover:ring-2 hover:ring-teal-300" 
                                 data-color="teal" data-type="accent" onclick="selectColor('teal', 'accent', this)"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Template Gallery -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-th-large text-blue-600 mr-3"></i>
                    Template Gallery
                </h3>
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <!-- Template 1 -->
                    <div class="template-item group cursor-pointer theme-transition template-hover" 
                         data-template="purple-gradient" onclick="applyTemplate('purple-gradient', this)">
                        <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl p-4 mb-2 h-32 relative overflow-hidden transform group-hover:scale-105 transition-all duration-300">
                            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                            <div class="relative z-10 text-white">
                                <div class="w-4 h-4 bg-white bg-opacity-30 rounded mb-2"></div>
                                <div class="space-y-1">
                                    <div class="w-full h-1 bg-white bg-opacity-40 rounded"></div>
                                    <div class="w-3/4 h-1 bg-white bg-opacity-40 rounded"></div>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-center font-medium text-gray-700">Purple Gradient</p>
                    </div>
                    
                    <!-- Template 2 -->
                    <div class="template-item group cursor-pointer theme-transition template-hover" 
                         data-template="blue-ocean" onclick="applyTemplate('blue-ocean', this)">
                        <div class="bg-gradient-to-br from-blue-500 to-cyan-600 rounded-xl p-4 mb-2 h-32 relative overflow-hidden transform group-hover:scale-105 transition-all duration-300">
                            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                            <div class="relative z-10 text-white">
                                <div class="w-4 h-4 bg-white bg-opacity-30 rounded mb-2"></div>
                                <div class="space-y-1">
                                    <div class="w-full h-1 bg-white bg-opacity-40 rounded"></div>
                                    <div class="w-2/3 h-1 bg-white bg-opacity-40 rounded"></div>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-center font-medium text-gray-700">Blue Ocean</p>
                    </div>
                    
                    <!-- Template 3 -->
                    <div class="template-item group cursor-pointer theme-transition template-hover" 
                         data-template="indigo-night" onclick="applyTemplate('indigo-night', this)">
                        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl p-4 mb-2 h-32 relative overflow-hidden transform group-hover:scale-105 transition-all duration-300">
                            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                            <div class="relative z-10 text-white">
                                <div class="w-4 h-4 bg-white bg-opacity-30 rounded mb-2"></div>
                                <div class="space-y-1">
                                    <div class="w-full h-1 bg-white bg-opacity-40 rounded"></div>
                                    <div class="w-4/5 h-1 bg-white bg-opacity-40 rounded"></div>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-center font-medium text-gray-700">Indigo Night</p>
                    </div>
                    
                    <!-- Template 4 -->
                    <div class="template-item group cursor-pointer theme-transition template-hover" 
                         data-template="violet-dream" onclick="applyTemplate('violet-dream', this)">
                        <div class="bg-gradient-to-br from-violet-500 to-blue-600 rounded-xl p-4 mb-2 h-32 relative overflow-hidden transform group-hover:scale-105 transition-all duration-300">
                            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                            <div class="relative z-10 text-white">
                                <div class="w-4 h-4 bg-white bg-opacity-30 rounded mb-2"></div>
                                <div class="space-y-1">
                                    <div class="w-full h-1 bg-white bg-opacity-40 rounded"></div>
                                    <div class="w-3/5 h-1 bg-white bg-opacity-40 rounded"></div>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-center font-medium text-gray-700">Violet Dream</p>
                    </div>
                    
                    <!-- Template 5 -->
                    <div class="template-item group cursor-pointer theme-transition template-hover" 
                         data-template="royal-purple" onclick="applyTemplate('royal-purple', this)">
                        <div class="bg-gradient-to-br from-purple-600 to-indigo-700 rounded-xl p-4 mb-2 h-32 relative overflow-hidden transform group-hover:scale-105 transition-all duration-300">
                            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                            <div class="relative z-10 text-white">
                                <div class="w-4 h-4 bg-white bg-opacity-30 rounded mb-2"></div>
                                <div class="space-y-1">
                                    <div class="w-full h-1 bg-white bg-opacity-40 rounded"></div>
                                    <div class="w-2/3 h-1 bg-white bg-opacity-40 rounded"></div>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-center font-medium text-gray-700">Royal Purple</p>
                    </div>
                    
                    <!-- Template 6 -->
                    <div class="template-item group cursor-pointer theme-transition template-hover" 
                         data-template="cosmic-blue" onclick="applyTemplate('cosmic-blue', this)">
                        <div class="bg-gradient-to-br from-blue-600 to-purple-700 rounded-xl p-4 mb-2 h-32 relative overflow-hidden transform group-hover:scale-105 transition-all duration-300">
                            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                            <div class="relative z-10 text-white">
                                <div class="w-4 h-4 bg-white bg-opacity-30 rounded mb-2"></div>
                                <div class="space-y-1">
                                    <div class="w-full h-1 bg-white bg-opacity-40 rounded"></div>
                                    <div class="w-3/4 h-1 bg-white bg-opacity-40 rounded"></div>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-center font-medium text-gray-700">Cosmic Blue</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Preview -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 sticky top-6">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-eye text-blue-600 mr-3"></i>
                    Live Preview
                </h3>
                
                <!-- Phone Mockup -->
                <div class="mx-auto w-64 h-96 bg-gray-900 rounded-3xl p-2 shadow-2xl">
                    <div class="w-full h-full bg-white rounded-2xl overflow-hidden relative">
                        <!-- Status Bar -->
                        <div id="previewStatusBar" class="theme-transition h-8 bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-between px-4">
                            <div class="flex items-center space-x-1">
                                <div class="w-1 h-1 bg-white rounded-full"></div>
                                <div class="w-1 h-1 bg-white rounded-full"></div>
                                <div class="w-1 h-1 bg-white rounded-full"></div>
                            </div>
                            <div class="text-white text-xs font-medium">9:41</div>
                            <div class="flex items-center space-x-1">
                                <div class="w-4 h-2 bg-white rounded-sm"></div>
                            </div>
                        </div>
                        
                        <!-- App Content -->
                        <div class="p-4 space-y-4">
                            <!-- Header -->
                            <div id="previewHeader" class="theme-transition bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl p-4 text-white">
                                <div class="w-8 h-8 bg-white bg-opacity-30 rounded-lg mb-2"></div>
                                <div class="space-y-1">
                                    <div class="w-3/4 h-2 bg-white bg-opacity-60 rounded"></div>
                                    <div class="w-1/2 h-2 bg-white bg-opacity-40 rounded"></div>
                                </div>
                            </div>
                            
                            <!-- Content Cards -->
                            <div class="space-y-3">
                                <div id="previewCard1" class="theme-transition bg-cyan-100 border-l-4 border-cyan-500 rounded-lg p-3">
                                    <div class="w-6 h-6 bg-cyan-500 rounded-full mb-2"></div>
                                    <div class="space-y-1">
                                        <div class="w-full h-2 bg-cyan-300 rounded"></div>
                                        <div class="w-2/3 h-2 bg-cyan-200 rounded"></div>
                                    </div>
                                </div>
                                
                                <div id="previewCard2" class="theme-transition bg-blue-100 border-l-4 border-blue-500 rounded-lg p-3">
                                    <div class="w-6 h-6 bg-blue-500 rounded-full mb-2"></div>
                                    <div class="space-y-1">
                                        <div class="w-full h-2 bg-blue-300 rounded"></div>
                                        <div class="w-3/4 h-2 bg-blue-200 rounded"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600 mb-4">Preview updates in real-time</p>
                    <button id="applyChangesBtn" onclick="applyAllChanges()" 
                            class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-3 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:scale-105 font-medium">
                        <i class="fas fa-save mr-2"></i>Apply Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Settings -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-cogs text-blue-600 mr-3"></i>
            Advanced Customization
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Button Styles -->
            <div class="space-y-4">
                <h4 class="font-semibold text-gray-700">Button Styles</h4>
                <div class="space-y-3">
                    <div id="primaryBtn" class="theme-transition p-3 bg-blue-500 text-white rounded-lg text-center cursor-pointer hover:bg-blue-600 transition-colors">
                        Primary Button
                    </div>
                    <div id="secondaryBtn" class="theme-transition p-3 border-2 border-blue-500 text-blue-600 rounded-lg text-center cursor-pointer hover:bg-blue-50 transition-colors">
                        Secondary Button
                    </div>
                    <div class="p-3 bg-gray-100 text-gray-700 rounded-lg text-center cursor-pointer hover:bg-gray-200 transition-colors">
                        Disabled Button
                    </div>
                </div>
            </div>
            
            <!-- Form Elements -->
            <div class="space-y-4">
                <h4 class="font-semibold text-gray-700">Form Elements</h4>
                <div class="space-y-3">
                    <input type="text" placeholder="Text Input" class="w-full p-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-colors">
                    <input type="text" placeholder="Active Input" class="w-full p-3 border-2 border-blue-500 rounded-lg outline-none">
                    <select class="w-full p-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-colors">
                        <option>Select Option</option>
                    </select>
                </div>
            </div>
            
            <!-- Typography -->
            <div class="space-y-4">
                <h4 class="font-semibold text-gray-700">Typography</h4>
                <div class="space-y-2">
                    <p class="text-2xl font-bold text-gray-800">Heading 1</p>
                    <p class="text-xl font-semibold text-gray-700">Heading 2</p>
                    <p class="text-lg font-medium text-gray-600">Heading 3</p>
                    <p class="text-base text-gray-600">Body Text</p>
                    <p class="text-sm text-gray-500">Small Text</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentTheme = {
    layout: 'modern',
    primaryColor: 'blue',
    accentColor: 'cyan',
    template: null
};

// Theme color mappings
const colorMappings = {
    blue: {
        gradient: 'from-blue-600 via-indigo-600 to-purple-700',
        primary: 'bg-blue-500',
        light: 'bg-blue-100',
        border: 'border-blue-500',
        text: 'text-blue-600',
        ring: 'ring-blue-300'
    },
    indigo: {
        gradient: 'from-indigo-600 via-purple-600 to-blue-700',
        primary: 'bg-indigo-500',
        light: 'bg-indigo-100',
        border: 'border-indigo-500',
        text: 'text-indigo-600',
        ring: 'ring-indigo-300'
    },
    purple: {
        gradient: 'from-purple-600 via-violet-600 to-indigo-700',
        primary: 'bg-purple-500',
        light: 'bg-purple-100',
        border: 'border-purple-500',
        text: 'text-purple-600',
        ring: 'ring-purple-300'
    },
    violet: {
        gradient: 'from-violet-600 via-purple-600 to-indigo-700',
        primary: 'bg-violet-500',
        light: 'bg-violet-100',
        border: 'border-violet-500',
        text: 'text-violet-600',
        ring: 'ring-violet-300'
    },
    cyan: {
        gradient: 'from-cyan-500 to-blue-600',
        primary: 'bg-cyan-500',
        light: 'bg-cyan-100',
        border: 'border-cyan-500',
        text: 'text-cyan-600',
        ring: 'ring-cyan-300'
    },
    pink: {
        gradient: 'from-pink-500 to-rose-600',
        primary: 'bg-pink-500',
        light: 'bg-pink-100',
        border: 'border-pink-500',
        text: 'text-pink-600',
        ring: 'ring-pink-300'
    },
    rose: {
        gradient: 'from-rose-500 to-pink-600',
        primary: 'bg-rose-500',
        light: 'bg-rose-100',
        border: 'border-rose-500',
        text: 'text-rose-600',
        ring: 'ring-rose-300'
    },
    teal: {
        gradient: 'from-teal-500 to-cyan-600',
        primary: 'bg-teal-500',
        light: 'bg-teal-100',
        border: 'border-teal-500',
        text: 'text-teal-600',
        ring: 'ring-teal-300'
    }
};

// Template mappings
const templateMappings = {
    'purple-gradient': {
        primaryColor: 'purple',
        accentColor: 'pink',
        gradient: 'from-purple-500 to-pink-600'
    },
    'blue-ocean': {
        primaryColor: 'blue',
        accentColor: 'cyan',
        gradient: 'from-blue-500 to-cyan-600'
    },
    'indigo-night': {
        primaryColor: 'indigo',
        accentColor: 'purple',
        gradient: 'from-indigo-500 to-purple-600'
    },
    'violet-dream': {
        primaryColor: 'violet',
        accentColor: 'blue',
        gradient: 'from-violet-500 to-blue-600'
    },
    'royal-purple': {
        primaryColor: 'purple',
        accentColor: 'indigo',
        gradient: 'from-purple-600 to-indigo-700'
    },
    'cosmic-blue': {
        primaryColor: 'blue',
        accentColor: 'purple',
        gradient: 'from-blue-600 to-purple-700'
    }
};

function selectLayout(layout, element) {
    // Remove active class from all layout options
    document.querySelectorAll('.layout-option').forEach(option => {
        option.classList.remove('layout-active', 'border-blue-500', 'bg-blue-50');
        option.classList.add('border-gray-200');
    });
    
    // Add active class to selected layout
    element.classList.add('layout-active', 'border-blue-500', 'bg-blue-50');
    element.classList.remove('border-gray-200');
    
    currentTheme.layout = layout;
    updatePreview();
}

function selectColor(color, type, element) {
    const colorType = type === 'primary' ? 'primary' : 'accent';
    
    // Remove active class from all color pickers of this type
    document.querySelectorAll(`[data-type="${type}"]`).forEach(picker => {
        picker.classList.remove('color-active', 'ring-2');
        const colorName = picker.getAttribute('data-color');
        picker.classList.remove(`ring-${colorName}-300`);
    });
    
    // Add active class to selected color
    element.classList.add('color-active', 'ring-2', `ring-${color}-300`);
    
    currentTheme[colorType + 'Color'] = color;
    updatePreview();
}

function applyTemplate(templateName, element) {
    const template = templateMappings[templateName];
    if (!template) return;
    
    // Update theme with template colors
    currentTheme.primaryColor = template.primaryColor;
    currentTheme.accentColor = template.accentColor;
    currentTheme.template = templateName;
    
    // Update color picker selections
    updateColorPickers();
    
    // Add visual feedback for template selection
    document.querySelectorAll('.template-item').forEach(item => {
        item.classList.remove('ring-2', 'ring-blue-500');
    });
    element.classList.add('ring-2', 'ring-blue-500');
    
    updatePreview();
    showSuccessMessage(`Applied ${templateName.replace('-', ' ')} template!`);
}

function updateColorPickers() {
    // Update primary color picker
    document.querySelectorAll('[data-type="primary"]').forEach(picker => {
        picker.classList.remove('color-active', 'ring-2');
        const colorName = picker.getAttribute('data-color');
        picker.classList.remove(`ring-${colorName}-300`);
        
        if (picker.getAttribute('data-color') === currentTheme.primaryColor) {
            picker.classList.add('color-active', 'ring-2', `ring-${currentTheme.primaryColor}-300`);
        }
    });
    
    // Update accent color picker
    document.querySelectorAll('[data-type="accent"]').forEach(picker => {
        picker.classList.remove('color-active', 'ring-2');
        const colorName = picker.getAttribute('data-color');
        picker.classList.remove(`ring-${colorName}-300`);
        
        if (picker.getAttribute('data-color') === currentTheme.accentColor) {
            picker.classList.add('color-active', 'ring-2', `ring-${currentTheme.accentColor}-300`);
        }
    });
}

function updatePreview() {
    const primaryMapping = colorMappings[currentTheme.primaryColor];
    const accentMapping = colorMappings[currentTheme.accentColor];
    
    // Update header section
    const headerSection = document.getElementById('headerSection');
    headerSection.className = `theme-transition bg-gradient-to-r ${primaryMapping.gradient} rounded-2xl p-8 text-white relative overflow-hidden`;
    
    // Update preview status bar
    const statusBar = document.getElementById('previewStatusBar');
    statusBar.className = `theme-transition h-8 bg-gradient-to-r ${primaryMapping.gradient} flex items-center justify-between px-4`;
    
    // Update preview header
    const previewHeader = document.getElementById('previewHeader');
    previewHeader.className = `theme-transition bg-gradient-to-r ${primaryMapping.gradient} rounded-xl p-4 text-white`;
    
    // Update preview cards
    const card1 = document.getElementById('previewCard1');
    card1.className = `theme-transition ${accentMapping.light} border-l-4 ${accentMapping.border} rounded-lg p-3`;
    card1.querySelector('.w-6').className = `w-6 h-6 ${accentMapping.primary} rounded-full mb-2`;
    
    const card2 = document.getElementById('previewCard2');
    card2.className = `theme-transition ${primaryMapping.light} border-l-4 ${primaryMapping.border} rounded-lg p-3`;
    card2.querySelector('.w-6').className = `w-6 h-6 ${primaryMapping.primary} rounded-full mb-2`;
    
    // Update buttons
    const primaryBtn = document.getElementById('primaryBtn');
    primaryBtn.className = `theme-transition p-3 ${primaryMapping.primary} text-white rounded-lg text-center cursor-pointer hover:${primaryMapping.primary.replace('bg-', 'bg-').replace('-500', '-600')} transition-colors`;
    
    const secondaryBtn = document.getElementById('secondaryBtn');
    secondaryBtn.className = `theme-transition p-3 border-2 ${primaryMapping.border} ${primaryMapping.text} rounded-lg text-center cursor-pointer hover:${primaryMapping.light} transition-colors`;
    
    // Update apply button
    const applyBtn = document.getElementById('applyChangesBtn');
    applyBtn.className = `w-full bg-gradient-to-r ${primaryMapping.gradient} text-white px-4 py-3 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:scale-105 font-medium`;
}

function applyAllChanges() {
    // Ambil CSRF token dari meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    showLoadingState();
    
    // Kirim data ke backend menggunakan AJAX
    fetch('{{ route("setting.appearance.save") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(currentTheme)
    })
    .then(response => response.json())
    .then(data => {
        hideLoadingState();
        if (data.success) {
            showSuccessMessage(data.message || 'Kustomisasi appearance berhasil disimpan!');
            // Simpan juga ke localStorage untuk instant preview
            localStorage.setItem('pixelPlazaTheme', JSON.stringify(currentTheme));
        } else {
            showErrorMessage(data.error || 'Gagal menyimpan kustomisasi.');
        }
    })
    .catch(error => {
        hideLoadingState();
        console.error('Error:', error);
        showErrorMessage('Terjadi kesalahan saat menyimpan kustomisasi. Silakan coba lagi.');
    });
}

function showLoadingState() {
    const btn = document.getElementById('applyChangesBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Applying Changes...';
    btn.disabled = true;
    btn.classList.add('opacity-75');
}

function hideLoadingState() {
    const btn = document.getElementById('applyChangesBtn');
    btn.innerHTML = '<i class="fas fa-save mr-2"></i>Apply Changes';
    btn.disabled = false;
    btn.classList.remove('opacity-75');
}

function showSuccessMessage(message) {
    const alert = document.getElementById('successAlert');
    alert.querySelector('span').textContent = message;
    alert.classList.remove('hidden');
    
    // Tambahkan info untuk refresh katalog
    const infoMsg = document.createElement('p');
    infoMsg.className = 'text-sm mt-2';
    infoMsg.innerHTML = '✨ Refresh halaman katalog untuk melihat perubahan warna!';
    alert.appendChild(infoMsg);
    
    setTimeout(() => {
        alert.classList.add('hidden');
        // Hapus info message
        const existingInfo = alert.querySelector('p');
        if (existingInfo) existingInfo.remove();
    }, 6000);
}

function showErrorMessage(message) {
    // Create error alert if doesn't exist
    let errorAlert = document.getElementById('errorAlert');
    if (!errorAlert) {
        errorAlert = document.createElement('div');
        errorAlert.id = 'errorAlert';
        errorAlert.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl';
        errorAlert.setAttribute('role', 'alert');
        errorAlert.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <span class="font-medium">${message}</span>
            </div>
        `;
        document.getElementById('successAlert').parentNode.appendChild(errorAlert);
    } else {
        errorAlert.querySelector('span').textContent = message;
        errorAlert.classList.remove('hidden');
    }
    
    setTimeout(() => {
        errorAlert.classList.add('hidden');
    }, 5000);
}

// Dark mode toggle function
function toggleDarkMode() {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
}

// Initialize theme on page load
document.addEventListener('DOMContentLoaded', function() {
    // Pertama, coba load dari database melalui AJAX
    fetch('{{ route("setting.appearance.get") }}')
        .then(response => response.json())
        .then(data => {
            currentTheme = {
                layout: data.layout || 'modern',
                primaryColor: data.primary_color || 'blue',
                accentColor: data.accent_color || 'cyan',
                template: data.template || null
            };
            
            // Simpan ke localStorage
            localStorage.setItem('pixelPlazaTheme', JSON.stringify(currentTheme));
            
            updateColorPickers();
            updatePreview();
        })
        .catch(error => {
            console.log('Loading from database failed, checking localStorage...');
            
            // Fallback ke localStorage jika fetch gagal
            const savedTheme = localStorage.getItem('pixelPlazaTheme');
            if (savedTheme) {
                try {
                    currentTheme = JSON.parse(savedTheme);
                    updateColorPickers();
                    updatePreview();
                } catch (e) {
                    console.error('Failed to load saved theme:', e);
                }
            }
            
            // Initialize dengan default theme jika tidak ada
            updatePreview();
        });
    
    // Auto-save theme changes ke localStorage
    setInterval(() => {
        localStorage.setItem('pixelPlazaTheme', JSON.stringify(currentTheme));
    }, 1000);
});

// Export theme configuration
function exportTheme() {
    const themeConfig = {
        ...currentTheme,
        timestamp: new Date().toISOString(),
        version: '1.0'
    };
    
    const dataStr = JSON.stringify(themeConfig, null, 2);
    const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
    
    const exportFileDefaultName = 'pixel-plaza-theme.json';
    
    const linkElement = document.createElement('a');
    linkElement.setAttribute('href', dataUri);
    linkElement.setAttribute('download', exportFileDefaultName);
    linkElement.click();
}

// Import theme configuration
function importTheme(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    const reader = new FileReader();
    reader.onload = function(e) {
        try {
            const importedTheme = JSON.parse(e.target.result);
            currentTheme = {
                layout: importedTheme.layout || 'modern',
                primaryColor: importedTheme.primaryColor || 'blue',
                accentColor: importedTheme.accentColor || 'cyan',
                template: importedTheme.template || null
            };
            
            updateColorPickers();
            updatePreview();
            showSuccessMessage('Theme imported successfully!');
        } catch (error) {
            showErrorMessage('Invalid theme file format.');
        }
    };
    reader.readAsText(file);
}

// Reset to default theme
function resetTheme() {
    if (confirm('Are you sure you want to reset to the default theme? This will override your current settings.')) {
        currentTheme = {
            layout: 'modern',
            primaryColor: 'blue',
            accentColor: 'cyan',
            template: null
        };
        
        // Reset layout selection
        document.querySelectorAll('.layout-option').forEach(option => {
            option.classList.remove('layout-active', 'border-blue-500', 'bg-blue-50');
            option.classList.add('border-gray-200');
        });
        document.querySelector('[data-layout="modern"]').classList.add('layout-active', 'border-blue-500', 'bg-blue-50');
        
        // Reset template selection
        document.querySelectorAll('.template-item').forEach(item => {
            item.classList.remove('ring-2', 'ring-blue-500');
        });
        
        updateColorPickers();
        updatePreview();
        showSuccessMessage('Theme reset to default successfully!');
    }
}
</script>
@endpush

@endsection