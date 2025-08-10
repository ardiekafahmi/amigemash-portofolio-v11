<template>
  <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">
              AMIGEMASH Portfolio
            </h1>
          </div>
          <div class="flex items-center">
            <span class="text-sm text-gray-500 dark:text-gray-400">
              Laravel 11 + Vue 3 + Inertia.js + Tailwind CSS v4
            </span>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="text-center">
        <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-8">
          Super Dynamic Portfolio
        </h2>
        <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
          Welcome to {{ name }}'s modern portfolio built with the latest tech stack!
        </p>
        
        <!-- Feature Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="text-red-500 text-2xl mb-2">⚡</div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Laravel 11</h3>
            <p class="text-gray-600 dark:text-gray-300">Latest PHP framework</p>
          </div>
          
          <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="text-green-500 text-2xl mb-2">🚀</div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Vue 3</h3>
            <p class="text-gray-600 dark:text-gray-300">Modern reactive framework</p>
          </div>
          
          <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="text-purple-500 text-2xl mb-2">🔗</div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Inertia.js</h3>
            <p class="text-gray-600 dark:text-gray-300">SPA without API</p>
          </div>
          
          <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="text-blue-500 text-2xl mb-2">🎨</div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tailwind v4</h3>
            <p class="text-gray-600 dark:text-gray-300">Next-gen CSS framework</p>
          </div>
        </div>

        <!-- Next Steps -->
        <div class="mt-12">
          <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
            Ready for Advanced Features
          </h3>
          <div class="flex flex-wrap justify-center gap-4">
            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">GSAP Animations</span>
            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Three.js 3D</span>
            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">TypeScript</span>
            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">Advanced UI</span>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script>
export default {
  props: {
    name: {
      type: String,
      default: 'Developer'
    }
  }
}
</script>