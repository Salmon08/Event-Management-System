import axios from 'axios'
import { router } from '@inertiajs/vue3'
import Layout from '@/Layouts/Layout.vue'
import { toast } from 'vue3-toastify'

export default {
    layout: Layout,
  props: {
    form: {
      type: Object,
      default: () => ({
      id: null,
      name: '',
      description: '',
      venue: '',
      start_date: '',
      end_date: '',
      capacity: 1,
    })
    },
    isEdit: {
      type: Boolean,
      default: false,
    },
  },

  data() {
    return {
      formData: {
        id: null,
        name: '',
        description: '',
        venue: '',
        start_date: '',
        end_date: '',
        capacity: 1,
      }
    }
  },
   mounted() {
    console.log('Form received:', this.form);
  },

  created() {
    if (this.form !== null) {
      this.formData = {
        id: this.form.id || null,
        name: this.form.name || '',
        description: this.form.description || '',
        venue: this.form.venue || '',
        start_date: this.form.start_date || '',
        end_date: this.form.end_date || '',
        capacity: this.form.capacity || 1,
      }
    }
  },

  methods: {
submit() {
  const payload = { ...this.formData };
  console.log('Submit form payload:', payload);

  if (this.isEdit) {
    if (!payload.id) {
      console.error('Missing event ID for update');
      return;
    }

    axios.put(`/events/${payload.id}`, payload)
      .then(() => {
        toast.success('Event updated successfully!');
        window.location.href = '/events'
  })
      .catch(error => console.error('Save failed:', error));
  } else {
    const { id, ...createPayload } = payload;

    axios.post('/events', createPayload)
      .then(() => {
        toast.success('Event created successfully!')
        window.location.href = '/events'
  })
      .catch(error => console.error('Save failed:', error));
  }
}


  }
}
