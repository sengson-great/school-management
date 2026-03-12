<template>
  <div class="min-h-screen bg-[#F8FAFC]">
    <!-- Display Flash Messages -->
    <div v-if="$page.props.flash?.message" class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 mx-4 mt-4 rounded-xl shadow-sm flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
      {{ $page.props.flash.message }}
    </div>
    
    <!-- Modern Navigation -->
    <nav class="bg-white/80 backdrop-blur-lg border-b border-gray-100 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center gap-8">
            <Link href="/" class="flex-shrink-0 flex items-center gap-2 group">
              <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold group-hover:scale-105 transition-transform shadow-md">
                S
              </div>
              <h1 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-gray-900 to-gray-600 tracking-tight hidden sm:block">SchoolApp</h1>
            </Link>
            <div class="hidden sm:flex sm:space-x-1">
              <Link
                v-for="item in navigation"
                :key="item.name"
                :href="item.href"
                :class="[
                  $page.url.startsWith(item.href)
                    ? 'bg-indigo-50/50 text-indigo-600 font-semibold'
                    : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50',
                  'px-4 py-2 rounded-xl text-sm font-medium transition-colors duration-200 flex items-center gap-2'
                ]"
              >
                <!-- Dashboard Icon -->
                <svg v-if="item.name === 'Dashboard'" class="w-4 h-4" :class="$page.url.startsWith(item.href) ? 'text-indigo-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                <!-- Courses Icon -->
                <svg v-if="item.name === 'Courses'" class="w-4 h-4" :class="$page.url.startsWith(item.href) ? 'text-indigo-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                <!-- Classes Icon -->
                <svg v-if="item.name === 'Classes'" class="w-4 h-4" :class="$page.url.startsWith(item.href) ? 'text-indigo-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                <!-- Students Icon -->
                <svg v-if="item.name === 'Students'" class="w-4 h-4" :class="$page.url.startsWith(item.href) ? 'text-indigo-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                <!-- Teachers Icon -->
                <svg v-if="item.name === 'Teachers'" class="w-4 h-4" :class="$page.url.startsWith(item.href) ? 'text-indigo-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                
                {{ item.name }}
              </Link>
            </div>
          </div>
          <div class="flex items-center gap-4">
            <div class="hidden sm:flex items-center gap-3 mr-4 pl-4 border-l border-gray-100" v-if="$page.props.auth?.user">
                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 text-white flex items-center justify-center text-sm font-bold shadow-sm uppercase">
                    {{ $page.props.auth.user.name?.[0] || 'U' }}
                </div>
                <div class="text-sm">
                    <p class="font-medium text-gray-700 leading-none">{{ $page.props.auth.user.name || 'User' }}</p>
                    <p class="text-xs text-gray-500 mt-1">Administrator</p>
                </div>
            </div>
            <button
              @click="logout"
              class="text-sm font-medium text-gray-500 hover:text-red-600 px-3 py-2 rounded-lg hover:bg-red-50 transition-colors flex items-center gap-2"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
              <span class="hidden sm:inline">Log Out</span>
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Header Slot -->
    <header class="bg-white border-b border-gray-100/60 shadow-sm shadow-indigo-100/20" v-if="$slots.header">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <slot name="header" />
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full relative">
        <slot />
    </main>
  </div>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();

const navigation = [
  { name: 'Dashboard', href: '/dashboard' },
  { name: 'Courses', href: '/courses' },
  { name: 'Classes', href: '/classes' },
  { name: 'Students', href: '/students' },
  { name: 'Teachers', href: '/teachers' },
];

const logout = () => {
    if (confirm('Are you sure you want to log out?')) {
        router.post('/logout');
    }
};
</script>