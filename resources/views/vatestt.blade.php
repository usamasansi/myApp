@extends('layouts.app')

@section('title', 'VA Test Applications - Dashboard')

@section('content')
<div class="min-h-screen bg-[#05070a] text-slate-300 selection:bg-emerald-500/30">

    <!-- Top Navigation -->
    <nav class="sticky top-0 z-50 bg-[#090c10]/80 backdrop-blur-xl border-b border-white/5 px-8 py-4">
        <div class="max-w-[1600px] mx-auto flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-gradient-to-tr from-emerald-500 to-teal-400 rounded-xl shadow-lg shadow-emerald-500/20 flex items-center justify-center text-white font-bold">
                    VA
                </div>
                <h1 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">
                    Insights Dashboard
                </h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> System Live
                </span>
            </div>
        </div>
    </nav>

    <div class="max-w-[1600px] mx-auto px-8 py-10">

        <!-- Main Header Card -->
        <div class="relative overflow-hidden bg-[#0d1117] border border-white/5 rounded-[2.5rem] p-10 mb-12">
            <!-- Decorative Glows -->
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-emerald-600/10 blur-[100px] rounded-full"></div>
            <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-blue-600/10 blur-[100px] rounded-full"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="max-w-2xl">
                    <h2 class="text-4xl font-extrabold text-white tracking-tight mb-3">
                        VA Test Applications
                    </h2>
                    <p class="text-slate-400 text-lg leading-relaxed">
                        Precision tracking for virtual assistant eligibility. Detailed analytics for the <span class="text-emerald-400 font-semibold underline underline-offset-4 decoration-emerald-400/30">last 3 months</span> performance criteria.
                    </p>
                </div>
                <div class="flex flex-col items-end gap-2 text-right">
                    <span class="text-sm uppercase tracking-widest text-slate-500 font-bold">Last Updated</span>
                    <span class="text-2xl font-mono text-white">Apr 07, 2026</span>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-6 mb-12">
            @php
                $stats = [
                    ['label' => 'Total Apps', 'val' => '1', 'color' => 'blue', 'icon' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2'],
                    ['label' => 'Eligible', 'val' => '0', 'color' => 'emerald', 'icon' => 'M5 13l4 4L19 7'],
                    ['label' => 'Not Eligible', 'val' => '1', 'color' => 'rose', 'icon' => 'M6 18L18 6M6 6l12 12'],
                    ['label' => 'Pending', 'val' => '1', 'color' => 'amber', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Active Cust.', 'val' => '1', 'color' => 'indigo', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['label' => 'Missing', 'val' => '1', 'color' => 'orange', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z']
                ];
            @endphp

            @foreach($stats as $stat)
            <div class="group bg-[#0d1117] border border-white/5 hover:border-{{ $stat['color'] }}-500/50 hover:bg-[#121820] transition-all duration-300 rounded-[2rem] p-6 shadow-2xl">
                <div class="flex flex-col gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-{{ $stat['color'] }}-500/10 flex items-center justify-center text-{{ $stat['color'] }}-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"></path></svg>
                    </div>
                    <div>
                        <p class="text-4xl font-black text-white leading-none mb-1">{{ $stat['val'] }}</p>
                        <p class="text-xs uppercase tracking-wider font-bold text-slate-500">{{ $stat['label'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Smart Filters -->
        <div class="bg-[#0d1117] border border-white/5 rounded-[2rem] p-8 mb-10 shadow-sm">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-2 h-6 bg-emerald-500 rounded-full"></div>
                <h3 class="text-lg font-bold text-white">Filter Results</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                @php
                    $filters = ['Search VA Name' => 'VA name or ID...', 'Eligibility' => 'All Status', 'Attendance' => 'All Levels', 'Customer Paid' => 'Payment Status', 'Assets' => 'Asset Status'];
                @endphp
                @foreach($filters as $label => $placeholder)
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 px-1">{{ $label }}</label>
                    <div class="relative">
                        <input type="text" placeholder="{{ $placeholder }}"
                               class="w-full bg-[#161b22] border border-white/5 rounded-2xl px-5 py-3.5 text-sm text-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500/50 outline-none transition-all placeholder:text-slate-600">
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Table Section -->
        <div class="bg-[#0d1117] border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
            <div class="px-10 py-8 border-b border-white/5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-white">Application Ledger</h3>
                    <p class="text-slate-500 text-sm mt-1">Showing the most recent entries</p>
                </div>
                <button class="px-6 py-3 bg-white text-black font-bold rounded-2xl hover:bg-emerald-400 transition-colors text-sm">
                    Export Data (CSV)
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-[#161b22]/50">
                            <th class="px-8 py-5 text-left text-[10px] uppercase tracking-[0.2em] font-black text-slate-500">VA Identity</th>
                            <th class="px-8 py-5 text-left text-[10px] uppercase tracking-[0.2em] font-black text-slate-500">Timeline</th>
                            <th class="px-8 py-5 text-left text-[10px] uppercase tracking-[0.2em] font-black text-slate-500">Status Matrix</th>
                            <th class="px-8 py-5 text-left text-[10px] uppercase tracking-[0.2em] font-black text-slate-500">Assets</th>
                            <th class="px-8 py-5 text-right text-[10px] uppercase tracking-[0.2em] font-black text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <tr class="group hover:bg-emerald-500/[0.02] transition-colors">
                            <td class="px-8 py-8">
                                <div class="flex items-center gap-5">
                                    <div class="relative">
                                        <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-lg">M</div>
                                        <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-rose-500 border-4 border-[#0d1117] rounded-full"></div>
                                    </div>
                                    <div>
                                        <div class="text-lg font-bold text-white group-hover:text-emerald-400 transition-colors">Muhammad Ishaq</div>
                                        <div class="text-xs font-mono text-slate-500 mt-0.5">UID_99201</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-8">
                                <div class="text-sm font-semibold text-slate-300">Mar 18, 2026</div>
                                <div class="text-xs text-slate-500 mt-1">12:08 AM Server Time</div>
                            </td>
                            <td class="px-8 py-8">
                                <div class="flex flex-wrap gap-2">
                                    <span class="px-3 py-1 rounded-lg bg-rose-500/10 text-rose-400 text-[10px] font-bold uppercase tracking-wider border border-rose-500/20">Not Eligible</span>
                                    <span class="px-3 py-1 rounded-lg bg-slate-800 text-slate-400 text-[10px] font-bold uppercase tracking-wider border border-white/5">Att: Fail</span>
                                </div>
                            </td>
                            <td class="px-8 py-8">
                                <div class="flex items-center gap-3">
                                    <div class="flex-1 min-w-[100px] bg-white/5 h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-rose-500 h-full rounded-full" style="width: 98%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-rose-400">64/65</span>
                                </div>
                            </td>
                            <td class="px-8 py-8 text-right">
                                <button class="p-3 bg-[#161b22] hover:bg-emerald-500 hover:text-white text-slate-400 rounded-xl transition-all shadow-xl hover:shadow-emerald-500/20">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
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
