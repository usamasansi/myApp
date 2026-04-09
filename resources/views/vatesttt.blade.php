@extends('layouts.app')

@section('title', 'VA Test Applications - Dashboard')

@section('content')
<div class="min-h-screen bg-[#05070a] text-slate-300 selection:bg-emerald-500/30 font-sans">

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
                <div class="flex items-center gap-2 px-4 py-2 rounded-2xl bg-[#161b22] border border-white/5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-medium text-slate-400 uppercase tracking-widest">Live Updates</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-[1600px] mx-auto px-8 py-10">

        <!-- Main Header Card -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#0d1117] to-[#090c10] border border-white/5 rounded-[2.5rem] p-10 mb-12 shadow-2xl">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-emerald-600/10 blur-[100px] rounded-full"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 text-[10px] font-bold uppercase tracking-widest rounded-full border border-emerald-500/20">Active Criteria</span>
                    </div>
                    <h2 class="text-4xl font-extrabold text-white tracking-tight mb-3">
                        VA Test Applications
                    </h2>
                    <p class="text-slate-400 text-lg max-w-xl leading-relaxed">
                        Reviewing eligibility results for all Virtual Assistants based on the <span class="text-white font-semibold italic">last 3 months</span> performance data.
                    </p>
                </div>
                <div class="bg-white/5 backdrop-blur-md rounded-3xl p-6 border border-white/5">
                    <p class="text-[10px] uppercase tracking-[0.2em] font-black text-slate-500 mb-1 text-center">Current Period</p>
                    <p class="text-2xl font-mono text-white tracking-tighter">JAN 2026 — APR 2026</p>
                </div>
            </div>
        </div>

        <!-- Stats Grid (Micro-SaaS Style) -->
        <div class="grid grid-cols-2 lg:grid-cols-6 gap-6 mb-12">
            @php
                $stats = [
                    ['l' => 'Total Apps', 'v' => '1', 'c' => 'blue', 'i' => '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 00-3-3.87"></path><path d="M16 3.13a4 4 0 010 7.75"></path>'],
                    ['l' => 'Eligible', 'v' => '0', 'c' => 'emerald', 'i' => '<path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path><path d="M22 4L12 14.01l-3-3"></path>'],
                    ['l' => 'Not Eligible', 'v' => '1', 'c' => 'rose', 'i' => '<circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line>'],
                    ['l' => 'Pending', 'v' => '1', 'c' => 'amber', 'i' => '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>'],
                    ['l' => 'With Cust.', 'v' => '1', 'c' => 'indigo', 'i' => '<path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>'],
                    ['l' => 'Missing', 'v' => '1', 'c' => 'orange', 'i' => '<path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line>']
                ];
            @endphp

            @foreach($stats as $s)
            <div class="bg-[#0d1117] border border-white/5 rounded-[2rem] p-6 group hover:bg-[#121820] transition-all cursor-default">
                <div class="w-10 h-10 rounded-xl bg-{{ $s['c'] }}-500/10 flex items-center justify-center text-{{ $s['c'] }}-400 mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">{!! $s['i'] !!}</svg>
                </div>
                <h4 class="text-3xl font-black text-white mb-1 tracking-tighter">{{ $s['v'] }}</h4>
                <p class="text-[10px] uppercase tracking-widest font-bold text-slate-500">{{ $s['l'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- Filters Section -->
        <div class="bg-[#0d1117] border border-white/5 rounded-[2.5rem] p-8 mb-10">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-1.5 h-5 bg-emerald-500 rounded-full"></div>
                <h3 class="font-bold text-white tracking-wide">Advanced Filtering</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                <!-- Text Input -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">VA Search</label>
                    <input type="text" placeholder="Name or ID..."
                        class="w-full bg-[#161b22] border border-white/5 rounded-2xl px-5 py-3.5 text-sm text-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500/50 outline-none transition-all">
                </div>

                <!-- Custom Styled Selects -->
                @php
                    $selects = [
                        ['label' => 'Eligibility', 'options' => ['All Status', 'Eligible', 'Not Eligible']],
                        ['label' => 'Attendance', 'options' => ['All Levels', 'Pass', 'Fail']],
                        ['label' => 'Customer Paid', 'options' => ['Payment Status', 'Yes', 'No']],
                        ['label' => 'Assets', 'options' => ['Asset Status', 'Complete', 'Missing']]
                    ];
                @endphp

                @foreach($selects as $sel)
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">{{ $sel['label'] }}</label>
                    <div class="relative group">
                        <select class="w-full appearance-none bg-[#161b22] border border-white/5 rounded-2xl px-5 py-3.5 text-sm text-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500/50 outline-none transition-all cursor-pointer">
                            @foreach($sel['options'] as $opt)
                                <option value="{{ strtolower(str_replace(' ', '_', $opt)) }}">{{ $opt }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-500 group-hover:text-emerald-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Table -->
        <div class="bg-[#0d1117] border border-white/5 rounded-[2.5rem] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-[#161b22]/50">
                            <th class="px-8 py-6 text-left text-[10px] uppercase tracking-[0.2em] font-black text-slate-500 border-b border-white/5">Candidate</th>
                            <th class="px-8 py-6 text-left text-[10px] uppercase tracking-[0.2em] font-black text-slate-500 border-b border-white/5">Applied Date</th>
                            <th class="px-8 py-6 text-left text-[10px] uppercase tracking-[0.2em] font-black text-slate-500 border-b border-white/5">Eligibility Status</th>
                            <th class="px-8 py-6 text-left text-[10px] uppercase tracking-[0.2em] font-black text-slate-500 border-b border-white/5">Completion</th>
                            <th class="px-8 py-6 text-right text-[10px] uppercase tracking-[0.2em] font-black text-slate-500 border-b border-white/5">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <tr class="group hover:bg-emerald-500/[0.02] transition-colors">
                            <td class="px-8 py-8">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center justify-center font-black text-lg">MI</div>
                                    <div>
                                        <div class="font-bold text-white group-hover:text-emerald-400 transition-colors">Muhammad Ishaq</div>
                                        <div class="text-[10px] font-mono text-slate-500 mt-1 uppercase tracking-widest italic">REF_001</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-8">
                                <div class="text-sm font-semibold text-slate-300">18 Mar 2026</div>
                                <div class="text-xs text-slate-500 mt-1 italic">12:08 AM</div>
                            </td>
                            <td class="px-8 py-8">
                                <div class="flex flex-col gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-500/10 text-rose-500 text-[10px] font-black uppercase tracking-tighter w-fit border border-rose-500/10">
                                        <span class="w-1 h-1 rounded-full bg-rose-500"></span> Not Eligible
                                    </span>
                                    <span class="text-[10px] text-slate-500 font-bold ml-1 uppercase tracking-widest">Criteria Fail</span>
                                </div>
                            </td>
                            <td class="px-8 py-8">
                                <div class="space-y-2">
                                    <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest">
                                        <span class="text-slate-500 text-[9px]">Asset Ratio</span>
                                        <span class="text-rose-400">64/65</span>
                                    </div>
                                    <div class="w-48 bg-white/5 h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-rose-500 h-full rounded-full" style="width: 98.4%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-8 text-right">
                                <button class="group/btn relative inline-flex items-center justify-center w-12 h-12 bg-[#161b22] hover:bg-emerald-500 text-slate-400 hover:text-white rounded-2xl transition-all shadow-xl overflow-hidden">
                                    <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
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
