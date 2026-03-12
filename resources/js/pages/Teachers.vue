<template>
  <SchoolManagement>
    <div class="py-8">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="flex justify-between items-center mb-8">
          <div>
            <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Teachers</h2>
            <p class="mt-1 text-sm text-gray-500">Manage all staff members, update info, and assign specific classes.</p>
          </div>
          <button
            @click="showCreateModal = true"
            class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors rounded-xl shadow-sm hover:shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 gap-2"
          >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Teacher
          </button>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
              <thead class="bg-gray-50/80">
                <tr>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Teacher Profile</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Contact Info</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Classes</th>
                  <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-50">
                <tr v-for="teacher in teachers" :key="teacher.id" class="hover:bg-gray-50/50 transition-colors group">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-rose-100 to-orange-50 flex items-center justify-center text-rose-700 font-bold shadow-inner border border-rose-100/50 uppercase">
                        {{ teacher.first_name[0] }}{{ teacher.last_name[0] }}
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-semibold text-gray-900">{{ teacher.first_name }} {{ teacher.last_name }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex flex-col text-sm text-gray-600">
                      <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>{{ teacher.email }}</span>
                      <span class="flex items-center gap-1.5 mt-1"><svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>{{ teacher.phone }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                      {{ teacher.classes ? teacher.classes.length : 1 }} Assigned
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end gap-3 transition-opacity">
                      <button @click="editTeacher(teacher)" class="text-indigo-600 hover:text-indigo-900 p-2 hover:bg-indigo-50 rounded-lg transition-colors">
                        Edit
                      </button>
                      <button @click="deleteTeacher(teacher.id)" class="text-rose-600 hover:text-rose-900 p-2 hover:bg-rose-50 rounded-lg transition-colors">
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="!teachers || teachers.length === 0">
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                            <p class="text-base font-medium text-gray-900">No teachers found</p>
                            <p class="text-sm mt-1">Get started by adding a new teacher.</p>
                        </div>
                    </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <teleport to="body">
    <div v-if="showCreateModal || showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="z-index: 9999;">
      <div class="flex items-center justify-center min-h-screen p-4 text-center">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="closeModal">
          <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="sm:flex sm:items-start">
              <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    {{ showCreateModal ? 'Add New Teacher' : 'Edit Teacher Details' }}
                </h3>
                
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                        <input v-model="form.first_name" type="text" class=" block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 px-4 py-2 bg-gray-50/50 text-black" placeholder="Jane" />
                        </div>
                        <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                        <input v-model="form.last_name" type="text" class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 px-4 py-2 bg-gray-50/50 text-black" placeholder="Smith" />
                        </div>
                    </div>
                    <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input v-model="form.email" type="email" class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 px-4 py-2 bg-gray-50/50 text-black" placeholder="jane.smith@school.com" />
                    </div>
                    <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input v-model="form.phone" type="text" class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 px-4 py-2 bg-gray-50/50 text-black" placeholder="+1 (555) 000-0000" />
                    </div>
                    <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assign Classes</label>
                    <select v-model="form.classes" multiple class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2 bg-gray-50/50 min-h-[100px]">
                        <option v-for="classItem in classes" :key="classItem.id" :value="classItem.id" class="p-2 hover:bg-indigo-50 rounded-lg text-black">
                        {{ classItem.name }}
                        </option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1.5 flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>Hold cmd/ctrl to select multiple classes</p>
                    </div>
                </div>
              </div>
            </div>
          </div>
          <div class="bg-gray-50/80 px-4 py-4 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
            <button @click="showCreateModal ? createTeacher() : updateTeacher()" type="button" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2.5 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
              {{ showCreateModal ? 'Create Teacher' : 'Save Changes' }}
            </button>
            <button @click="closeModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-5 py-2.5 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
    </teleport>
  </SchoolManagement>
</template>

<script>
import SchoolManagement from './SchoolManagement.vue';
import { router } from '@inertiajs/vue3';

export default {
  components: { SchoolManagement },
  props: {
    teachers: Array,
    classes: Array,
  },
  data() {
    return {
      showCreateModal: false,
      showEditModal: false,
      form: {
        id: null,
        first_name: '',
        last_name: '',
        email: '',
        phone: '',
        classes: [],
      },
    };
  },
  methods: {
    createTeacher() {
      router.post('/teachers', this.form, {
        onSuccess: () => {
          this.closeModal();
        },
      });
    },
    editTeacher(teacher) {
      this.form = {
        id: teacher.id,
        first_name: teacher.first_name,
        last_name: teacher.last_name,
        email: teacher.email,
        phone: teacher.phone,
        classes: teacher.classes.map(c => c.id),
      };
      this.showEditModal = true;
    },
    updateTeacher() {
      router.put(`/teachers/${this.form.id}`, this.form, {
        onSuccess: () => {
          this.closeModal();
        },
      });
    },
    deleteTeacher(id) {
      if (confirm('Are you sure you want to delete this teacher?')) {
        router.delete(`/teachers/${id}`);
      }
    },
    closeModal() {
      this.showCreateModal = false;
      this.showEditModal = false;
      this.form = {
        id: null,
        first_name: '',
        last_name: '',
        email: '',
        phone: '',
        classes: [],
      };
    },
  },
};
</script>