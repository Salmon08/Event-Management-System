import axios from 'axios'
import { toast } from 'vue3-toastify'
import Layout from '@/Layouts/Layout.vue'

export default {
    layout: Layout,
  data() {
    return {
      form: {
        name: '',
        email: '',
        password: '',
        password_confirmation: ''
      }
    }
  },
  methods: {
    submitRegister() {
      axios.post('/register', this.form)
        .then(() => {
            toast.success('Registration successful!')
            location.href = '/login'
    })
        .catch(error => alert(error.response.data.message || 'Registration failed'))
    }
  }
}
