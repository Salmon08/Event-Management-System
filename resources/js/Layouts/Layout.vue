<template>
    <div class="min-h-screen bg-gray-100 flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h1 class="text-2xl font-semibold text-gray-800">EMS
                <!-- <span v-if="userRole" class="ml-2 text-sm text-gray-600 font-normal">
                    ({{ userRole }})
                </span> -->
            </h1>

            <div class=" flex items-center space-x-4">
                <!-- Notification bell placed before dashboard -->
                <!-- <NotificationBell v-if="hasRole(['admin'])" /> -->

                <Link v-if="hasRole(['admin'])" href="/dashboard"
                    class="text-dark-800 hover:underline">Dashboard</Link>

                    <Link v-if="user" href="/events"
                    class="text-dark-800 hover:underline">Event</Link>

                <Link v-if="hasRole(['user'])" href="/my-events"
                    class="text-dark-800 hover:underline">My Event</Link>

                <Link v-if="hasRole(['admin', 'user', 'event manager'])" href="/browse-events" class="text-dark-800 hover:underline"> Browse
                </Link>

                <!-- <Link v-if="hasRole(['user'])" href="/my-events" class="text-dark-800 hover:underline">My Events</Link> -->

                <!-- <Link v-if="hasRole(['admin'])" href="/permissions" class="text-dark-800 hover:underline">Permissions
                </Link> -->

                <Link v-if="user" href="/profile" class="mr-4 text-dark-800 hover:underline"><v-icon name="bi-person-video2" /></Link>

                <Link v-if="user" @click="logout()" as="button" class="text-red-600 hover:underline">Logout</Link>
            </div>

        </header>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-black text-center text-white p-4 border-t">
            &copy; {{ new Date().getFullYear() }} EMS System
        </footer>
    </div>
</template>

<script>
import { Link, router } from '@inertiajs/vue3'
import Swal from 'sweetalert2'
// import NotificationBell from '@/Components/NotificationBell.vue'
import { BiPersonVideo2 } from "oh-vue-icons/icons";



export default {
    components: { Link, BiPersonVideo2 },

    computed: {
        user() {
            return this.$page.props.auth.user
        },
        userRole() {
            return this.user?.roles?.[0] || null  // show first role
        }
    },

    methods: {
        hasRole(roles) {
        const userRoles = this.$page.props.auth.roles || []
        return roles.some(role => userRoles.includes(role))
    },

        logout() {
            Swal.fire({
                title: 'Are you sure you want to logout?',
                text: "You will need to log in again to access the dashboard.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, Logout!'
            }).then((result) => {
                if (result.isConfirmed) {
                    router.post('/logout', {}, {
                        onSuccess: () => {
                            window.location.reload()
                        }
                    })
                }
            })
        }
    }
}
</script>
