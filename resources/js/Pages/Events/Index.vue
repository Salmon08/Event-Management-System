<template>
  <div>
    <h2 class="text-2xl font-bold mb-4">Event Management</h2>

     <!-- Create Button -->
     <!-- Use Inertia link to navigate -->
    <Link  v-if="canManage"
      href="/events/create"
      class="mb-4 inline-block px-4 py-2 bg-blue-500 text-white rounded"
    >
      + Create Event
    </Link>

    <EasyDataTable
      :headers="headers"
      :items="events"
      :loading="loading"
    >
      <template #item-operation="{ id, name, is_registered }">
        <div v-if="isUser">
    <button
      v-if="!is_registered"
      @click="payWithPayU({ id, name })"
      class="text-green-600 font-semibold"
    >
      Register
    </button>
    <button
      v-else
      @click="unregister(id)"
      class="text-red-600 font-semibold"
    >
      Unregister
    </button>

    <!-- PayPal Button Container -->
    <div :id="`paypal-button-container-${id}`" class="mt-2"></div>
  </div>

        <!-- Admin/EventManager: Edit/Delete -->
        <div v-if="canManage">
          <Link :href="`/events/${id}/edit`" class="text-blue-500 mr-2">Edit</Link>
          <button @click="deleteEvent(id)" class="text-red-600">Delete</button>
        </div>
      </template>
    </EasyDataTable>

    <!-- <Form :form="form" :is-edit="isEdit" @submit="submitForm" /> -->
  </div>
</template>

<script src="./Index.js"></script>
