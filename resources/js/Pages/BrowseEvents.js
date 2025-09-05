import { router } from '@inertiajs/vue3'
import EasyDataTable from 'vue3-easy-data-table'
import 'vue3-easy-data-table/dist/style.css'
import Layout from '@/Layouts/Layout.vue'

export default {
    layout: Layout,
  components: {
    EasyDataTable,
  },
  props: {
    events: Object,
    filters: Object,
  },
  data() {
    return {
      headers: [
        { text: 'ID', value: 'id' },
        { text: 'Name', value: 'name' },
        { text: 'Venue', value: 'venue' },
        { text: 'Start Date', value: 'start_date' },
        { text: 'End Date', value: 'end_date' },
      ],
      search: this.filters.search || '',
      startFrom: this.filters.start_from || '',
      startTo: this.filters.start_to || '',
    }
  },
  computed: {
    pagination() {
      return {
        total: this.events.total,
        perPage: this.events.per_page,
        currentPage: this.events.current_page,
        lastPage: this.events.last_page,
        links: this.events.links,
      }
    }
  },
  methods: {
    applyFilters() {
      router.get('/browse-events', {
        search: this.search,
        start_from: this.startFrom,
        start_to: this.startTo,
      }, {
        preserveState: true,
        preserveScroll: true,
      });
    },
  }
}
