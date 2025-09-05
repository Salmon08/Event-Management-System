import axios from 'axios'
import { Link } from '@inertiajs/vue3'
import Form from './EventForm.vue'
import { toast } from 'vue3-toastify'
import Layout from '@/Layouts/Layout.vue'

export default {
  layout: Layout,
  components: { Link, Form },

  data() {
    return {
      events: this.$page.props.events || [],
      loading: false,
      form: {
        id: null,
        name: '',
        description: '',
        venue: '',
        start_date: '',
        end_date: '',
        capacity: 1
      },
      isEdit: false,
      headers: [
        { text: 'Id', value: 'id' },
        { text: 'Name', value: 'name' },
        { text: 'Venue', value: 'venue' },
        { text: 'Start Date', value: 'start_date' },
        { text: 'End Date', value: 'end_date' },
        { text: 'Capacity', value: 'capacity' },
        { text: 'Operation', value: 'operation' }
      ]
    }
  },

  mounted() {
    console.log('Auth prop:', this.$page.props.auth);
  },

  computed: {
    isUser() {
      return this.$page.props.auth.roles?.includes('user') || false;
    },
    canManage() {
      const roles = this.$page.props.auth.roles || [];
      return roles.includes('admin') || roles.includes('event manager');
    }
  },

  methods: {
    editEvent(item) {
      this.form = { ...item }
      this.isEdit = true
    },

    deleteEvent(id) {
      if (confirm("Are you sure you want to delete this event?")) {
        axios.delete(`/events/${id}`)
          .then(() => {
            toast.success("Event deleted")
            location.reload()
          })
          .catch(error => {
            console.error('Delete failed:', error)
            toast.error("Failed to delete event")
          })
      }
    },

    register(eventId) {
      axios.post(`/events/${eventId}/register`)
        .then(() => {
          toast.success("Registered successfully")
          location.reload()
        })
        .catch(() => toast.error("Registration failed"))
    },

    unregister(eventId) {
      axios.delete(`/events/${eventId}/unregister`)
        .then(() => {
          toast.success("Unregistered successfully")
          location.reload()
        })
        .catch(() => toast.error("Unregistration failed"))
    },

    async payWithPayU(event) {
      try {
        await this.loadBoltScript();

        const res = await axios.post('/payu/get-hash', {
          amount: 1.00,
          productinfo: event.name,
          firstname: this.$page.props.auth.user.name,
          email: this.$page.props.auth.user.email,
          phone: '9999999999',
          event_id: event.id
        });

        const data = res.data;

        window.bolt.launch({
          key: data.key,
          txnid: data.txnid,
          hash: data.hash,
          amount: data.amount,
          firstname: data.firstname,
          email: data.email,
          phone: data.phone,
          productinfo: data.productinfo,
          surl: data.surl,
          furl: data.furl,
          mode: 'dropout'
        }, {
          responseHandler: async (BOLT) => {
            if (BOLT.response.txnStatus === 'SUCCESS') {
              await axios.post(`/events/${event.id}/register`, {
                payu_txnid: BOLT.response.txnid,
                payu_payment_id: BOLT.response.mihpayid
              });
              toast.success('Registered successfully with PayU!');
              location.reload();
            } else {
              toast.error('Payment failed');
            }
          },
          catchException: (BOLT) => {
            console.error(BOLT);
            toast.error('Payment popup error');
          }
        });

      } catch (err) {
        console.error("PayU Init Error:", err);
        toast.error("Unable to load payment gateway");
      }
    },

    async loadBoltScript() {
      return new Promise((resolve, reject) => {
        if (window.bolt) {
          resolve();
          return;
        }
        const script = document.createElement('script');
        script.src = "https://checkout-static.payu.in/bolt/run/bolt.min.js";
        script.id = "bolt";
        script.onload = resolve;
        script.onerror = reject;
        document.body.appendChild(script);
      });
    }
  }
}
