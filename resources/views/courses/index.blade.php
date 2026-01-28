@extends('layouts.app')

@section('title', 'Daftar Mata Kuliah')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8 animate-slide-down">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Daftar Mata Kuliah</h1>
        <p class="text-gray-600">Temukan dan jelajahi mata kuliah yang tersedia</p>
    </div>

    <!-- Search Bar -->
    <div class="mb-8 animate-slide-down">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input 
                type="text" 
                id="search-input"
                class="block w-full pl-12 pr-4 py-4 border border-gray-200 bg-gray-50/100 rounded-xl focus:ring-2 focus:ring-emerald-700 transition-all shadow-sm hover:shadow-md outline-none"
                placeholder="Cari mata kuliah berdasarkan nama, kode, atau dosen..."
            >
        </div>
        <div id="search-status" class="mt-2 text-sm text-gray-500 hidden"></div>
    </div>

    <!-- Loading State -->
    <div id="loading-state" class="hidden text-center py-12">
        <div class="inline-block spinner"></div>
        <p class="text-gray-600 mt-4">Mencari mata kuliah...</p>
    </div>

    <!-- Courses Grid -->
    <div id="courses-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($courses as $course)
        <div class="course-card bg-white/70 backdrop-blur-md rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-white/20 hover:border-emerald-400/50 hover:-translate-y-2 ring-1 ring-black/5">
            <div class="bg-gradient-to-r from-emerald-600/90 to-emerald-700/90 px-6 py-4 backdrop-blur-sm">
                <div class="flex justify-between items-start">
                    <span class="text-white font-mono text-sm font-semibold bg-emerald-800 px-3 py-1 rounded-full">
                        {{ $course->course_code }}
                    </span>
                    <span class="text-emerald-100 text-sm font-medium bg-emerald-700 px-3 py-1 rounded-full">
                        {{ $course->SKS }} SKS
                    </span>
                </div>
            </div>
            
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">
                    {{ $course->name }}
                </h3>
                
                <div class="flex items-center text-gray-600 mb-3">
                    <svg class="h-5 w-5 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="text-sm">{{ $course->lecturer }}</span>
                </div>
                
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                    {{ $course->description }}
                </p>
                
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $course->category === 'Wajib' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800' }}">
                        {{ $course->category }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden text-center py-12">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Tidak ada hasil</h3>
        <p class="mt-2 text-gray-500">Coba gunakan kata kunci yang berbeda</p>
    </div>

    <!-- Pagination -->
    <div id="pagination-container" class="mt-8">
        {{ $courses->links('vendor.pagination.tailwind') }}
    </div>
</div>
@endsection

@section('scripts')
<script>
    const searchInput = document.getElementById('search-input');
    const coursesContainer = document.getElementById('courses-container');
    const paginationContainer = document.getElementById('pagination-container');
    const loadingState = document.getElementById('loading-state');
    const emptyState = document.getElementById('empty-state');
    const searchStatus = document.getElementById('search-status');
    
    let debounceTimer;
    
    // Debounce function to prevent too many API calls
    function debounce(callback, delay) {
        return function(...args) {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => callback.apply(this, args), delay);
        };
    }
    
    // Search courses via API
    async function searchCourses(query) {
        try {
            loadingState.classList.remove('hidden');
            coursesContainer.classList.add('hidden');
            emptyState.classList.add('hidden');
            paginationContainer.classList.add('hidden');
            searchStatus.classList.add('hidden');
            
            const response = await fetch(`/api/courses/search?query=${encodeURIComponent(query)}`);
            const data = await response.json();
            
            loadingState.classList.add('hidden');
            
            if (data.success && data.data.length > 0) {
                renderCourses(data.data);
                coursesContainer.classList.remove('hidden');
                
                searchStatus.textContent = `Ditemukan ${data.count} mata kuliah`;
                searchStatus.classList.remove('hidden');
            } else {
                emptyState.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Error searching courses:', error);
            loadingState.classList.add('hidden');
            coursesContainer.classList.remove('hidden');
            alert('Terjadi kesalahan saat mencari mata kuliah');
        }
    }
    
    // Render courses dynamically
    function renderCourses(courses) {
        coursesContainer.innerHTML = courses.map(course => `
            <div class="course-card bg-white/70 backdrop-blur-md rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-white/20 hover:border-emerald-400/50 hover:-translate-y-2 ring-1 ring-black/5 animate-slide-down">
                <div class="bg-gradient-to-r from-emerald-600/90 to-emerald-700/90 px-6 py-4 backdrop-blur-sm">
                    <div class="flex justify-between items-start">
                        <span class="text-white font-mono text-sm font-semibold bg-emerald-800 px-3 py-1 rounded-full">
                            ${course.course_code}
                        </span>
                        <span class="text-emerald-100 text-sm font-medium bg-emerald-700 px-3 py-1 rounded-full">
                            ${course.sks} SKS
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">
                        ${course.name}
                    </h3>
                    
                    <div class="flex items-center text-gray-600 mb-3">
                        <svg class="h-5 w-5 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="text-sm">${course.lecturer}</span>
                    </div>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        ${course.description}
                    </p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium ${course.category === 'Wajib' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800'}">
                            ${course.category}
                        </span>
                    </div>
                </div>
            </div>
        `).join('');
    }
    
    // Event listener for search input
    searchInput.addEventListener('input', debounce(function(e) {
        const query = e.target.value.trim();
        
        if (query.length > 0) {
            searchCourses(query);
        } else {
            // Reload page to show all courses with pagination
            window.location.href = '{{ route("courses.index") }}';
        }
    }, 500));
</script>
@endsection
