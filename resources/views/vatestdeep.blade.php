@extends('layouts.app')

@section('title', 'VA Test Applications - Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-950 via-gray-900 to-gray-950">

    <!-- Animated Background Decor -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
    </div>

    <!-- Top Navigation with Glass Effect -->
    <nav class="sticky top-0 z-50 bg-gray-900/80 backdrop-blur-xl border-b border-gray-800/50 px-6 py-4">
        <div class="max-w-screen-2xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-white text-xl">VA</span>
                </div>
                <div>
                    <h1 class="text-xl font-bold bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">
                        Virtual Assistant Hub
                    </h1>
                    <p class="text-xs text-gray-500">Test Applications Dashboard</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="flex items-center gap-3">
                <button class="px-4 py-2 text-sm bg-gray-800/50 hover:bg-gray-700/50 rounded-xl transition-all duration-300 backdrop-blur-sm border border-gray-700/50">
                    🔄 Sync
                </button>
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-cyan-500 rounded-xl flex items-center justify-center cursor-pointer hover:scale-105 transition-transform">
                    <span class="text-white text-sm font-bold">JD</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-screen-2xl mx-auto px-4 md:px-6 py-6 md:py-8 relative z-10">

        <!-- Hero Section with Stats Overview -->
        <div class="mb-8">
            <div class="bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm rounded-3xl border border-gray-700/50 p-6 md:p-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold text-white mb-2">
                            Welcome back, <span class="bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">Admin</span>
                        </h2>
                        <p class="text-gray-400 text-sm">
                            Here's what's happening with your VA test applications today.
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <button class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 rounded-xl font-medium transition-all duration-300 shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30">
                            + New Application
                        </button>
                    </div>
                </div>

                <!-- Quick Stats Row -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                    @php
                        $stats = [
                            ['icon' => '👥', 'label' => 'Total Apps', 'value' => '1', 'color' => 'blue'],
                            ['icon' => '✅', 'label' => 'Eligible', 'value' => '0', 'color' => 'emerald'],
                            ['icon' => '❌', 'label' => 'Not Eligible', 'value' => '1', 'color' => 'red'],
                            ['icon' => '⏳', 'label' => 'Pending', 'value' => '1', 'color' => 'amber'],
                            ['icon' => '👤', 'label' => 'With Customer', 'value' => '1', 'color' => 'sky'],
                            ['icon' => '📦', 'label' => 'Asset Missing', 'value' => '1', 'color' => 'rose'],
                        ];
                    @endphp

                    @foreach($stats as $stat)
                    <div class="group bg-gray-900/50 hover:bg-gray-900/70 rounded-2xl p-4 border border-gray-800/50 hover:border-{{ $stat['color'] }}-500/30 transition-all duration-300 cursor-pointer">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-{{ $stat['color'] }}-500/10 rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                                {{ $stat['icon'] }}
                            </div>
                            <div>
                                <p class="text-2xl font-bold text-white">{{ $stat['value'] }}</p>
                                <p class="text-xs text-gray-500">{{ $stat['label'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Advanced Filter Section with Rounded Dropdowns -->
        <div class="mb-8">
            <div class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 p-[1px] rounded-3xl">
                <div class="bg-gray-950 rounded-3xl p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <span class="text-xl">🔍</span> Advanced Filters
                        </h3>
                        <button class="text-sm text-emerald-400 hover:text-emerald-300 transition-colors">
                            Reset All
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                        <!-- Search Input -->
                        <div class="relative">
                            <label class="block text-gray-400 text-xs font-medium mb-2">Search VA</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">🔎</span>
                                <input type="text"
                                       placeholder="Name or ID..."
                                       class="w-full bg-gray-900 border border-gray-700 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none transition-all">
                            </div>
                        </div>

                        <!-- Custom Rounded Dropdown - Eligibility -->
                        <div class="custom-select-wrapper">
                            <label class="block text-gray-400 text-xs font-medium mb-2">Eligibility Status</label>
                            <div class="custom-select" data-value="">
                                <div class="custom-select-trigger rounded-xl">
                                    <span class="select-text">All Status</span>
                                    <span class="select-arrow">▼</span>
                                </div>
                                <div class="custom-options rounded-2xl">
                                    <div class="custom-option" data-value="all">All Status</div>
                                    <div class="custom-option" data-value="eligible">✅ Eligible</div>
                                    <div class="custom-option" data-value="not_eligible">❌ Not Eligible</div>
                                    <div class="custom-option" data-value="pending">⏳ Pending Review</div>
                                </div>
                            </div>
                        </div>

                        <!-- Custom Rounded Dropdown - Attendance -->
                        <div class="custom-select-wrapper">
                            <label class="block text-gray-400 text-xs font-medium mb-2">Attendance</label>
                            <div class="custom-select" data-value="">
                                <div class="custom-select-trigger rounded-xl">
                                    <span class="select-text">All</span>
                                    <span class="select-arrow">▼</span>
                                </div>
                                <div class="custom-options rounded-2xl">
                                    <div class="custom-option" data-value="all">All</div>
                                    <div class="custom-option" data-value="pass">✅ Pass ✓</div>
                                    <div class="custom-option" data-value="fail">❌ Fail ✗</div>
                                </div>
                            </div>
                        </div>

                        <!-- Custom Rounded Dropdown - Customer Payment -->
                        <div class="custom-select-wrapper">
                            <label class="block text-gray-400 text-xs font-medium mb-2">Customer Payment</label>
                            <div class="custom-select" data-value="">
                                <div class="custom-select-trigger rounded-xl">
                                    <span class="select-text">All</span>
                                    <span class="select-arrow">▼</span>
                                </div>
                                <div class="custom-options rounded-2xl">
                                    <div class="custom-option" data-value="all">All</div>
                                    <div class="custom-option" data-value="paid">✅ Paid ✓</div>
                                    <div class="custom-option" data-value="pending">⏳ Pending ⏳</div>
                                </div>
                            </div>
                        </div>

                        <!-- Custom Rounded Dropdown - Assets Status -->
                        <div class="custom-select-wrapper">
                            <label class="block text-gray-400 text-xs font-medium mb-2">Assets Status</label>
                            <div class="custom-select" data-value="">
                                <div class="custom-select-trigger rounded-xl">
                                    <span class="select-text">All</span>
                                    <span class="select-arrow">▼</span>
                                </div>
                                <div class="custom-options rounded-2xl">
                                    <div class="custom-option" data-value="all">All</div>
                                    <div class="custom-option" data-value="complete">✅ Complete ✓</div>
                                    <div class="custom-option" data-value="missing">❌ Missing ✗</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active Filters -->
                    <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-gray-800">
                        <span class="text-xs text-gray-500">Active filters:</span>
                        <span class="px-2 py-1 bg-gray-800 rounded-lg text-xs text-gray-300 flex items-center gap-1">
                            All VAs ✕
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table with Premium Styling -->
        <div class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 p-[1px] rounded-3xl">
            <div class="bg-gray-950 rounded-3xl overflow-hidden">
                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-gray-800 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            📊 Applications Overview
                            <span class="px-2 py-0.5 bg-emerald-500/20 text-emerald-400 text-xs rounded-full">1 Total</span>
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">Last updated: Today at 12:08 AM</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="px-3 py-1.5 text-xs bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors">
                            📥 Export
                        </button>
                        <button class="px-3 py-1.5 text-xs bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors">
                            🖨️ Print
                        </button>
                    </div>
                </div>

                <!-- Responsive Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-900/50">
                            <tr class="border-b border-gray-800">
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">#</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Virtual Assistant</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Applied</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Eligibility</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Attendance</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Performance</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Assets</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <tr class="hover:bg-gray-900/50 transition-colors duration-300 group">
                                <td class="px-6 py-6 text-sm font-medium text-gray-400">1</td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                            MI
                                        </div>
                                        <div>
                                            <div class="font-semibold text-white">Muhammad Ishaq</div>
                                            <div class="text-xs text-gray-500 mt-0.5">ID: VA-001</div>
                                            <div class="text-xs text-emerald-400 mt-1">Active</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="text-sm text-white">Mar 18, 2026</div>
                                    <div class="text-xs text-gray-500">12:08 AM</div>
                                </td>
                                <td class="px-6 py-6">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-500/10 text-red-400 border border-red-500/20">
                                        <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-1.5"></span>
                                        Not Eligible
                                    </span>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                                        <span class="text-sm text-red-400">Fail</span>
                                        <span class="text-xs text-gray-500">(64/65)</span>
                                    </div>
                                    <!-- Progress Bar -->
                                    <div class="w-full bg-gray-800 rounded-full h-1 mt-2">
                                        <div class="bg-red-500 h-1 rounded-full" style="width: 98.5%"></div>
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="space-y-2">
                                        <div class="flex justify-between text-xs">
                                            <span class="text-gray-500">Customer DC</span>
                                            <span class="text-red-400">Fail</span>
                                        </div>
                                        <div class="flex justify-between text-xs">
                                            <span class="text-gray-500">Daily Assets</span>
                                            <span class="text-red-400">65/65</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center gap-1">
                                        <span class="text-red-400 text-lg">⚠️</span>
                                        <span class="text-sm text-red-400">Missing</span>
                                        <span class="text-xs text-gray-500">(65 assets)</span>
                                    </div>
                                </td>
                                <td class="px-6 py-6 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button class="w-10 h-10 bg-emerald-600/20 hover:bg-emerald-600 rounded-xl text-emerald-400 hover:text-white transition-all duration-300 flex items-center justify-center group-hover:scale-105">
                                            👁️
                                        </button>
                                        <button class="w-10 h-10 bg-blue-600/20 hover:bg-blue-600 rounded-xl text-blue-400 hover:text-white transition-all duration-300 flex items-center justify-center">
                                            📝
                                        </button>
                                        <button class="w-10 h-10 bg-gray-700/20 hover:bg-gray-700 rounded-xl text-gray-400 hover:text-white transition-all duration-300 flex items-center justify-center">
                                            📊
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer with Pagination -->
                <div class="px-6 py-4 border-t border-gray-800 flex flex-col sm:flex-row justify-between items-center gap-3">
                    <div class="text-sm text-gray-500">
                        Showing <span class="text-white">1</span> of <span class="text-white">1</span> results
                    </div>
                    <div class="flex gap-2">
                        <button class="px-3 py-1.5 text-sm bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors disabled:opacity-50" disabled>
                            Previous
                        </button>
                        <button class="px-3 py-1.5 text-sm bg-emerald-600 hover:bg-emerald-500 rounded-lg transition-colors">
                            1
                        </button>
                        <button class="px-3 py-1.5 text-sm bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors disabled:opacity-50" disabled>
                            Next
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Insights Section -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="bg-gray-900/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-800/50">
                <h4 class="text-white font-semibold mb-4 flex items-center gap-2">
                    <span>🕐</span> Recent Activity
                </h4>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 p-3 bg-gray-800/30 rounded-xl">
                        <div class="w-8 h-8 bg-emerald-500/20 rounded-lg flex items-center justify-center text-sm">📋</div>
                        <div class="flex-1">
                            <p class="text-sm text-white">New application submitted</p>
                            <p class="text-xs text-gray-500">Muhammad Ishaq • 2 hours ago</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Summary -->
            <div class="bg-gray-900/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-800/50">
                <h4 class="text-white font-semibold mb-4 flex items-center gap-2">
                    <span>📈</span> Performance Summary
                </h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-400">Pass Rate</span>
                        <span class="text-sm text-white font-semibold">0%</span>
                    </div>
                    <div class="w-full bg-gray-800 rounded-full h-2">
                        <div class="bg-red-500 h-2 rounded-full" style="width: 0%"></div>
                    </div>
                    <div class="flex justify-between items-center mt-3">
                        <span class="text-sm text-gray-400">Asset Completion</span>
                        <span class="text-sm text-white font-semibold">0%</span>
                    </div>
                    <div class="w-full bg-gray-800 rounded-full h-2">
                        <div class="bg-red-500 h-2 rounded-full" style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #1f2937;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: #374151;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #4b5563;
    }

    /* Smooth animations */
    * {
        -webkit-tap-highlight-color: transparent;
    }

    @keyframes pulse {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 0.6; }
    }

    .animate-pulse {
        animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    .delay-1000 {
        animation-delay: 1s;
    }

    /* ======================================== */
    /* CUSTOM ROUNDED DROPDOWN STYLES */
    /* ======================================== */

    .custom-select-wrapper {
        position: relative;
        width: 100%;
    }

    .custom-select {
        position: relative;
        width: 100%;
    }

    .custom-select-trigger {
        background: #111827;
        border: 1px solid #374151;
        padding: 0.625rem 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
        font-size: 0.875rem;
        color: #e5e7eb;
    }

    .custom-select-trigger:hover {
        border-color: #10b981;
        background: #1f2937;
    }

    .custom-select.open .custom-select-trigger {
        border-color: #10b981;
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }

    .select-arrow {
        transition: transform 0.3s ease;
        font-size: 0.75rem;
        color: #6b7280;
    }

    .custom-select.open .select-arrow {
        transform: rotate(180deg);
    }

    .select-text {
        user-select: none;
    }

    .custom-options {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #1f2937;
        border: 1px solid #374151;
        border-top: none;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 50;
        max-height: 250px;
        overflow-y: auto;
        margin-top: -1px;
        backdrop-filter: blur(10px);
        background: rgba(31, 41, 55, 0.95);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
    }

    .custom-select.open .custom-options {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .custom-option {
        padding: 0.625rem 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.875rem;
        color: #e5e7eb;
    }

    .custom-option:hover {
        background: #10b981;
        color: white;
        padding-left: 1.5rem;
    }

    .custom-option.selected {
        background: #10b981;
        color: white;
        font-weight: 500;
    }

    /* Custom scrollbar for dropdown options */
    .custom-options::-webkit-scrollbar {
        width: 6px;
    }

    .custom-options::-webkit-scrollbar-track {
        background: #374151;
        border-radius: 10px;
    }

    .custom-options::-webkit-scrollbar-thumb {
        background: #10b981;
        border-radius: 10px;
    }

    /* Rounded corners for specific elements */
    .rounded-xl {
        border-radius: 0.75rem !important;
    }

    .rounded-2xl {
        border-radius: 1rem !important;
    }

    /* Animation for dropdown */
    @keyframes dropdownFadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .custom-options {
        animation: dropdownFadeIn 0.2s ease-out;
    }
</style>
@endpush

@push('scripts')
<script>
    // Custom dropdown functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all custom selects
        const customSelects = document.querySelectorAll('.custom-select');

        customSelects.forEach(select => {
            const trigger = select.querySelector('.custom-select-trigger');
            const options = select.querySelectorAll('.custom-option');
            const selectText = select.querySelector('.select-text');

            // Toggle dropdown
            trigger.addEventListener('click', function(e) {
                e.stopPropagation();

                // Close all other open dropdowns
                document.querySelectorAll('.custom-select.open').forEach(openSelect => {
                    if (openSelect !== select) {
                        openSelect.classList.remove('open');
                    }
                });

                select.classList.toggle('open');
            });

            // Handle option selection
            options.forEach(option => {
                option.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const value = this.getAttribute('data-value');
                    const text = this.textContent;

                    // Update trigger text
                    selectText.textContent = text;

                    // Update selected attribute
                    select.setAttribute('data-value', value);

                    // Update selected class
                    options.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');

                    // Close dropdown
                    select.classList.remove('open');

                    // Trigger change event for any listeners
                    const changeEvent = new Event('change', { bubbles: true });
                    select.dispatchEvent(changeEvent);
                });
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function() {
            document.querySelectorAll('.custom-select.open').forEach(select => {
                select.classList.remove('open');
            });
        });

        // Prevent closing when clicking inside dropdown
        document.querySelectorAll('.custom-options').forEach(options => {
            options.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    });
</script>
@endpush

@endsection
