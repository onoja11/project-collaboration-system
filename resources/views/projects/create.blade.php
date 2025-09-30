@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in">
    <!-- Main Card -->
    <div class=" shadow-2xl rounded-3xl border border-white/20 overflow-hidden">
        <!-- Gradient Header with Icon -->
        <div class="bg-indigo-600 px-8 py-10 relative overflow-hidden">
            
            <div class="relative z-10">
                <div class="flex items-center space-x-4 mb-4">

                    <div>
                        <h1 class="text-4xl font-bold text-white mb-1">Create New Project</h1>
                        <p class="text-purple-100 text-lg">Bring your ideas to life and start collaborating</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="p-8 md:p-10">
            <form action="{{ route('projects.store') }}" method="POST" class="space-y-7">
                @csrf
                
                <!-- Project Name Field -->
                <div class="group">
                    <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center space-x-2">
                        <div class="w-6 h-6 gradient-bg rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <span>Project Name</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input 
                            type="text" 
                            name="name" 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl shadow-sm focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-300 group-hover:border-gray-300 text-gray-900 font-medium placeholder:text-gray-400" 
                            placeholder="e.g., Website Redesign, Mobile App Launch..."
                            required>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-0 group-focus-within:opacity-100 transition-opacity">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                        </div>
                    </div>
                    
                </div>

                <!-- Description Field -->
                <div class="group">
                    <label class="block text-sm font-bold text-gray-800 mb-3 flex items-center space-x-2">
                        <div class="w-6 h-6 gradient-bg rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                        </div>
                        <span>Description</span>
                        <span class="text-gray-400 text-xs">(Optional)</span>
                    </label>
                    <div class="relative">
                        <textarea 
                            name="description" 
                            rows="6" 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-2xl shadow-sm focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-300 group-hover:border-gray-300 resize-none text-gray-900 placeholder:text-gray-400" 
                            placeholder="What's this project about? Share the vision, goals, and key objectives..."></textarea>
                       
                    </div>
                    
                </div>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t-2 border-gray-200"></div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-2">
                    <a 
                        href="{{ route('projects.index') }}" 
                        class="group flex items-center space-x-2 px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 hover:border-gray-400 transition-all duration-300">
                        <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Cancel</span>
                    </a>
                    
                    <button 
                        type="submit" 
                        class="group bg-indigo-600 text-white px-8 py-3.5 rounded-xl font-bold hover:shadow-2xl transform hover:scale-105 transition-all duration-300 flex items-center space-x-3">
                        <span class="text-lg">Create Project</span>
                        <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    
</div>


@endsection