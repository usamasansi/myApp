@extends('layouts.app')

@section('title', 'VA Test Applications - Dashboard')

@section('content')
    {{-- Wrap everything in Alpine.js data to handle the toggle --}}
    <div x-data="{ filterOpen: false }" class="min-h-screen bg-gray-950 text-gray-200 font-sans antialiased">

        <!-- Top Navigation -->
        <nav class="bg-gray-900 border-b border-gray-800 px-6 py-5">
            <div class="max-w-screen-2xl mx-auto flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-semibold">Dashboard</h1>
                </div>


            </div>
        </nav>

        <div class="max-w-screen-2xl mx-auto px-6 py-8">

            <!-- Main Header -->
            <div
                class="bg-gradient-to-r from-emerald-800 via-teal-800 to-cyan-900 rounded-[2.5rem] p-8 mb-10 shadow-2xl border border-white/5">
                <div class="max-w-screen-2xl mx-auto flex items-center justify-between">
                    <div class="flex items-start gap-6">
                        <div class="text-5xl bg-white/10 p-4 rounded-2xl backdrop-blur-md">📋</div>
                        <div>
                            <h2 class="text-3xl font-bold text-white tracking-tight">VA Test Applications</h2>
                            <p class="text-emerald-100/80 mt-2 text-lg">
                                Review eligibility results for all Virtual Assistants — last 3 months criteria
                            </p>
                        </div>
                    </div>
                    <!-- Toggle Button for Filters -->
                    <button @click="filterOpen = !filterOpen"
                        class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 rounded-xl transition-all active:scale-95 shadow-lg shadow-emerald-900/20">
                        <span class="text-xl font-bold" x-text="filterOpen ? '−' : '+' ">+</span>
                        <span class="text-sm font-medium">Filters</span>
                    </button>
                </div>
            </div>

            <!-- Collapsible Filters Section -->
            <div x-show="filterOpen" x-collapse x-transition:enter="transition ease-out duration-300 "
                x-transition:enter-start="opacity-0 transform -translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                class="bg-gray-900 border border-emerald-500/30 rounded-[2rem] p-8 mb-8 shadow-2xl">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                    <div class="space-y-2">
                        <label class="block text-gray-500 text-xs font-bold uppercase tracking-widest ml-1">Search VA
                            Name</label>
                        <input type="text" placeholder="VA name or ID..."
                            class="w-full bg-gray-800 border border-gray-700 rounded-xl px-5 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/20 outline-none transition-all placeholder:text-gray-600">
                    </div>

                    @php
                        $fields = [
                            'Eligibility' => ['All', 'Eligible', 'Not Eligible'],
                            'Attendance' => ['All', 'Pass', 'Fail'],
                            'Customer Paid' => ['All', 'Yes', 'No'],
                            'Assets' => ['All', 'Complete', 'Missing'],
                        ];
                    @endphp

                    @foreach ($fields as $label => $options)
                        <div class="space-y-2">
                            <label
                                class="block text-gray-500 text-xs font-bold uppercase tracking-widest ml-1">{{ $label }}</label>
                            <div class="relative">
                                <select
                                    class="w-full appearance-none bg-gray-800 border border-gray-700 rounded-xl px-5 py-3 text-white focus:border-emerald-500 outline-none cursor-pointer">
                                    @foreach ($options as $opt)
                                        <option value="{{ strtolower($opt) }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Stats Cards - Responsive with Tooltips -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 mb-6">
                @php
                    $stats = [
                        [
                            'label' => 'Total Applications',
                            'short' => 'Total',
                            'val' => '1',
                            'emoji' => '👥',
                            'color' => 'blue',
                        ],
                        [
                            'label' => 'Eligible',
                            'short' => 'Eligible',
                            'val' => '0',
                            'emoji' => '✅',
                            'color' => 'emerald',
                        ],
                        [
                            'label' => 'Not Eligible',
                            'short' => 'Not Elig.',
                            'val' => '1',
                            'emoji' => '❌',
                            'color' => 'red',
                        ],
                        [
                            'label' => 'Pending Review',
                            'short' => 'Pending',
                            'val' => '1',
                            'emoji' => '📅',
                            'color' => 'amber',
                        ],
                        [
                            'label' => 'With Customer',
                            'short' => 'Customer',
                            'val' => '1',
                            'emoji' => '👤',
                            'color' => 'sky',
                        ],
                        [
                            'label' => 'Asset Missing',
                            'short' => 'Missing',
                            'val' => '1',
                            'emoji' => '📤',
                            'color' => 'rose',
                        ],
                    ];
                @endphp

                @foreach ($stats as $s)
                    <div class="group relative">
                        <div
                            class="bg-gray-900 border border-gray-800 rounded-xl p-3 hover:border-gray-700 transition-all hover:shadow-lg cursor-pointer">
                            <div class="flex flex-col items-center text-center gap-1.5">
                                <div
                                    class="w-9 h-9 bg-{{ $s['color'] }}-500/10 rounded-xl flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                    {{ $s['emoji'] }}
                                </div>
                                <div>
                                    <p class="text-2xl font-black text-white leading-tight">{{ $s['val'] }}</p>
                                    <p class="text-gray-500 text-[9px] font-bold uppercase tracking-wider mt-0.5">
                                        <!-- Show short label on mobile, full on hover -->
                                        <span class="lg:hidden">{{ $s['short'] }}</span>
                                        <span class="hidden lg:inline">{{ $s['label'] }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- Tooltip for full label on mobile -->
                        <div
                            class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-800 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10 lg:hidden">
                            {{ $s['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>



            <!-- Data Table -->
            <div class="bg-gray-900 border border-gray-800 rounded-[2rem] overflow-hidden shadow-sm">
                <div class="px-8 py-6 border-b border-gray-800 bg-gray-900/50 flex justify-between items-center">
                    <h3 class="text-lg font-bold flex items-center gap-3">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                        All Applications
                    </h3>
                    <span
                        class="text-xs font-bold text-gray-500 bg-gray-800 px-3 py-1 rounded-full uppercase tracking-tighter">1
                        record found</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-950/50">
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    #</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    VA Details</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    Applied At</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    Eligibility</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    Attendance</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    Cust DC</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    Assets</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    Absent</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    Cust DC 2</th>
                                <th
                                    class="px-6 py-4 text-left text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    Missing</th>
                                <th
                                    class="px-6 py-4 text-center text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="px-6 py-6 text-sm text-gray-500">01</td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-emerald-600/20 text-emerald-500 border border-emerald-500/20 rounded-xl flex items-center justify-center font-black text-lg">
                                            M</div>
                                        <div>
                                            <div
                                                class="font-bold text-white group-hover:text-emerald-400 transition-colors">
                                                Muhammad Ishaq</div>
                                            <div class="text-[10px] text-gray-500 font-mono">ID: 001</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-6 text-xs text-gray-400 leading-relaxed">
                                    <span class="text-white">18 Mar 2026</span><br>12:08 AM
                                </td>
                                <td class="px-6 py-6">
                                    <span
                                        class="px-3 py-1 bg-red-500/10 text-red-400 text-[10px] font-black uppercase rounded-lg border border-red-500/10">Not
                                        Eligible</span>
                                </td>
                                <td class="px-6 py-6"><span class="text-red-400/80 text-xs font-bold uppercase">Fail</span>
                                </td>
                                <td class="px-6 py-6"><span class="text-red-400/80 text-xs font-bold uppercase">Fail</span>
                                </td>
                                <td class="px-6 py-6"><span class="text-red-400/80 text-xs font-bold uppercase">Fail</span>
                                </td>
                                <td class="px-6 py-6 font-bold text-orange-400 text-xs">64 / 65</td>
                                <td class="px-6 py-6 text-gray-600 text-[10px] uppercase font-bold">No Assignment</td>
                                <td class="px-6 py-6 font-bold text-red-500 text-xs text-center">65 / 65</td>
                                <td class="px-6 py-6 text-center">
                                    <button
                                        class="w-9 h-9 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl shadow-lg transition-all active:scale-90 flex items-center justify-center mx-auto">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"></path>
                                            <path
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                                stroke-width="2"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
