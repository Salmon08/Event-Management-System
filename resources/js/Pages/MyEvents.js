import EasyDataTable from "vue3-easy-data-table";
import "vue3-easy-data-table/dist/style.css";
import { router } from "@inertiajs/vue3";
import Layout from "@/Layouts/Layout.vue";

export default {
    layout: Layout,
  components: {
    EasyDataTable,
  },
  props: {
    events: {
      type: Array,
      default: () => [],
    },
  },
  data() {
    return {
      headers: [
        { text: "ID", value: "id" },
        { text: "Name", value: "name" },
        { text: "Description", value: "description" },
        { text: "Venue", value: "venue" },
        { text: "Start Date", value: "start_date" },
        { text: "End Date", value: "end_date" },
      ],
    };
  },
};
