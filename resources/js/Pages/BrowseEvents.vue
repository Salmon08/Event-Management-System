<template>
  <div>
    <h2 class="text-2xl font-bold mb-4">Browse Events</h2>

    <!-- Filters -->
    <div class="flex gap-4 mb-4 items-end">
      <div>
        <label class="block mb-1">Search</label>
        <input type="text" v-model="search" class="border px-2 py-1 rounded w-64" placeholder="Search by event name" />
      </div>

      <div>
        <label class="block mb-1">Start Date From</label>
        <input type="date" v-model="startFrom" class="border px-2 py-1 rounded" />
      </div>

      <div>
        <label class="block mb-1">Start Date To</label>
        <input type="date" v-model="startTo" class="border px-2 py-1 rounded" />
      </div>

      <button @click="applyFilters" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
    </div>

    <!-- Table -->
    <EasyDataTable
      :headers="headers"
      :items="events.data"
      :pagination="pagination"
    />

    <!-- Pagination (if needed) -->
  </div>
</template>

<script src="./BrowseEvents.js"></script>
