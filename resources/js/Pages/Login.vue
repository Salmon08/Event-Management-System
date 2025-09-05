<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="flex bg-white shadow-xl rounded-lg overflow-hidden max-w-4xl w-full">
      <!-- Left: Image -->
      <div class="hidden md:block md:w-1/2">
        <img
          src="/image/loginn.jpg"
          alt="Login"
          class="w-full h-full "
        />
      </div>

      <!-- Right: Form -->
      <div class="w-full md:w-1/2 p-8">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Login</h2>
        <form @submit.prevent="submitLogin" class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input
              v-model="form.email"
              type="email"
              placeholder="Enter your email"
              class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input
              v-model="form.password"
              type="password"
              placeholder="Enter your password"
              class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>
          <button
            type="submit"
            class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-md"
          >
            Login
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script src="./Login.js"></script>
