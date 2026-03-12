<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <Link :href="$page.url === '/dashboard' ? '#' : '/dashboard'" class="text-xl font-bold text-gray-900">
                            🏫 School Control
                        </Link>
                    </div>

                    <!-- Navigation Links -->
                    <div class="flex space-x-8">
                        <Link 
                            href="/dashboard" 
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="$page.url === '/dashboard' ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700'"
                        >
                            Dashboard
                        </Link>
                        <Link 
                            href="/students" 
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="$page.url.startsWith('/students') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700'"
                        >
                            Students
                        </Link>
                        <Link 
                            href="/classes" 
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="$page.url.startsWith('/classes') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700'"
                        >
                            Classes
                        </Link>
                    </div>

                    <!-- User Menu -->
                    <div class="flex items-center">
                        <!-- User dropdown would go here -->
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Header -->
        <header class="bg-white shadow" v-if="$slots.header">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                <slot />
            </div>
        </main>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
</script>