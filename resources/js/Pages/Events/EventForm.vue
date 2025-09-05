<template>
  <div class="max-w-xl mx-auto bg-white shadow-md rounded-2xl p-6 space-y-5">
    <form @submit.prevent="submit" class="space-y-5">
      <!-- Form Fields -->
      <div class="flex flex-col">
        <label class="text-sm font-semibold text-gray-600 mb-1">Event Name</label>
        <input v-model="formData.name" type="text" placeholder="Enter event name"
          class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" />
      </div>

      <div class="flex flex-col">
        <label class="text-sm font-semibold text-gray-600 mb-1">Description</label>
        <textarea v-model="formData.description" rows="4" placeholder="Enter description"
          class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none"></textarea>
      </div>

      <div class="flex flex-col">
        <label class="text-sm font-semibold text-gray-600 mb-1">Venue</label>
        <input v-model="formData.venue" type="text" placeholder="Enter venue"
          class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" />
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="flex flex-col">
          <label class="text-sm font-semibold text-gray-600 mb-1">Start Date</label>
          <input v-model="formData.start_date" type="date"
            class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" />
        </div>

        <div class="flex flex-col">
          <label class="text-sm font-semibold text-gray-600 mb-1">End Date</label>
          <input v-model="formData.end_date" type="date"
            class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" />
        </div>
      </div>

      <div class="flex flex-col">
        <label class="text-sm font-semibold text-gray-600 mb-1">Capacity</label>
        <input v-model="formData.capacity" type="number" min="1" placeholder="Enter capacity"
          class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" />
      </div>

      <div class="text-right">
        <button type="submit"
          class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-200">
          {{ isEdit ? 'Update' : 'Create' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import formLogic from './Form.js'

export default {
  mixins: [formLogic]
}
</script>
