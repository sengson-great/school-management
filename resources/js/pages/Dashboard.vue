<template>
    <SchoolManagement>
        <template #header>
                <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-3xl text-gray-900 leading-tight tracking-tight">
                        Overview
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">Welcome back! Here's what's happening today.</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Students -->
                    <div class="bg-white/70 backdrop-blur-xl overflow-hidden shadow-sm border border-gray-100 rounded-2xl p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Students</p>
                        <p class="text-3xl font-bold text-gray-900 tracking-tight">{{ stats?.students || 0 }}</p>
                    </div>

                    <!-- Teachers -->
                    <div class="bg-white/70 backdrop-blur-xl overflow-hidden shadow-sm border border-gray-100 rounded-2xl p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Teachers</p>
                        <p class="text-3xl font-bold text-gray-900 tracking-tight">{{ stats?.teachers || 0 }}</p>
                    </div>

                    <!-- Courses -->
                    <div class="bg-white/70 backdrop-blur-xl overflow-hidden shadow-sm border border-gray-100 rounded-2xl p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Active Courses</p>
                        <p class="text-3xl font-bold text-gray-900 tracking-tight">{{ stats?.courses || 0 }}</p>
                    </div>

                    <!-- Classes -->
                    <div class="bg-white/70 backdrop-blur-xl overflow-hidden shadow-sm border border-gray-100 rounded-2xl p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-rose-50 text-rose-600 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Active Classes</p>
                        <p class="text-3xl font-bold text-gray-900 tracking-tight">{{ stats?.classes || 0 }}</p>
                    </div>
                </div>

                <!-- Recent Students List & Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-3 bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                            <h3 class="text-lg font-semibold text-gray-900">Recently Added Students</h3>
                            <Link href="/students" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition">View all →</Link>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead>
                                    <tr class="bg-gray-50/50">
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Student</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date of Birth</th>
                                        <th class="px-6 py-4 pl-8 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-50">
                                    <tr v-for="student in recentStudents" :key="student.id" class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold shadow-inner uppercase">
                                                    {{ student.first_name[0] }}{{ student.last_name[0] }}
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ student.first_name }} {{ student.last_name }}</div>
                                                    <div class="text-sm text-gray-500">{{ student.email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                {{ formatDate(student.date_of_birth) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                Active
                                            </span>
                                        </td>
                                    </tr>
                                    <tr v-if="!recentStudents || recentStudents.length === 0">
                                        <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">
                                            No recent students found.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </SchoolManagement>
</template>

<script setup>
import SchoolManagement from './SchoolManagement.vue';
import { defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';
import { format } from 'date-fns';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({ students: 0, teachers: 0, courses: 0, classes: 0 })
    },
    recentStudents: {
        type: Array,
        default: () => []
    },
});

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    try {
        return format(new Date(dateString), 'MMM dd, yyyy');
    } catch(e) {
        return dateString;
    }
};
</script>