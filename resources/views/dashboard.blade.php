<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <!-- Welcome Header -->
                <div class="p-10 text-center border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                    <h1 class="text-4xl font-extrabold text-gray-900">
                        Welcome, {{ auth()->user()->name }}!
                    </h1>
                    <p class="mt-3 text-lg text-gray-600">
                        Laravel 12 • Breeze • Tailwind • SQLite • AJAX Working Perfectly
                    </p>
                </div>

                <!-- AJAX Demo Card -->
                <div class="p-10">
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-10 rounded-2xl shadow-lg border border-purple-100">

                        <h2 class="text-2xl font-bold text-purple-800 mb-8 text-center">
                            AJAX Functionality with Axios (Click Below)
                        </h2>

                        <div class="text-center">
                            <button id="ajaxButton"
                            class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 
                                   text-white font-bold py-4 px-10 rounded-xl text-xl shadow-lg">
                        Click Me – Load My Data with AJAX!
                    </button>
                        </div>

                        <!-- Result appears here -->
                        <div id="result" class="mt-10"></div>
                    </div>

                    <div class="mt-12 text-center text-gray-500 text-sm">
                        <p>Laravel</p>
                        <p class="font-semibold text-indigo-600">Laravel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed AJAX Script - 100% Working -->
    <script>
        // Automatically send CSRF token with every Axios request
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        document.getElementById('ajaxButton').addEventListener('click', function () {
            // Show loading
            document.getElementById('result').innerHTML = `
                <div class="text-center bg-blue-100 p-8 rounded-xl">
                    <div class="inline-flex items-center">
                        <svg class="animate-spin h-8 w-8 text-blue-600 mr-3" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-xl font-semibold text-blue-800">Loading your data via AJAX...</span>
                    </div>
                </div>`;

            // Call Laravel's built-in API route
            axios.get('/api/user')
                .then(response => {
                    const user = response.data;
                    document.getElementById('result').innerHTML = `
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 border-4 border-green-300 p-10 rounded-2xl shadow-2xl">
                            <h3 class="text-3xl font-bold text-green-800 mb-6 text-center">AJAX SUCCESS!</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-lg bg-white p-8 rounded-xl shadow-inner">
                                <div class="text-right font-semibold text-gray-700">User ID:</div>
                                <div class="text-left text-gray-900">${user.id}</div>
                                
                                <div class="text-right font-semibold text-gray-700">Name:</div>
                                <div class="text-left text-gray-900 font-bold">${user.name}</div>
                                
                                <div class="text-right font-semibold text-gray-700">Email:</div>
                                <div class="text-left text-gray-900">${user.email}</div>
                                
                                <div class="text-right font-semibold text-gray-700">Member Since:</div>
                                <div class="text-left text-gray-900">${new Date(user.created_at).toLocaleString()}</div>
                            </div>
                            <p class="text-center mt-8 text-2xl text-green-700 font-bold">
                                Data loaded instantly using Axios + Laravel API
                            </p>
                        </div>`;
                })
                .catch(error => {
                    document.getElementById('result').innerHTML = `
                        <div class="bg-red-100 border-2 border-red-400 p-8 rounded-xl">
                            <p class="text-xl font-bold text-red-800">Error: Could not load data</p>
                            <p class="text-red-600 mt-2">Make sure you added the CSRF meta tag in app.blade.php</p>
                        </div>`;
                });
        });
    </script>
</x-app-layout>