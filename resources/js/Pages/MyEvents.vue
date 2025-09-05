<template>
  <div>
    <h2 class="text-2xl font-bold mb-4">My Events</h2>
    <EasyDataTable
      :headers="headers"
      :items="events"
      table-class-name="customize-table"
      header-text-direction="center"
    >
    </EasyDataTable>
  </div>
</template>

<script src="./MyEvents.js"></script>
