import { Inertia } from '@inertiajs/inertia'
import axios from 'axios';
import Layout from '@/Layouts/Layout.vue'
import Swal from 'sweetalert2'
import loginn from '../images/loginn.jpg'
import { toast } from 'vue3-toastify'

export default {
    layout: Layout,
  data() {
    return {
      form: {
        email: '',
        password: '',
      },
       errors: {}
    }
  },
  methods: {
    submitLogin() {
      axios.post('/login', this.form)
        .then(() => {
    toast.success('Login successful!')
    location.href = '/events'
            })

         .catch((error) => {
    if (error.response) {
      this.errors = error.response.data.errors || {}
      toast.error(error.response.data.message || 'Login failed.')
    } else {
      toast.error('Network error. Please try again.')
    }
  })
    }
  }
}
