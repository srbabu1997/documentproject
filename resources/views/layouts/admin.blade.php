<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #0f1115;
            font-family: Inter, sans-serif;
        }
    </style>
</head>
<body class="flex text-gray-200">

<!-- Sidebar -->
<aside class="w-64 bg-[#111418] h-screen border-r border-[#23262d] p-6 flex flex-col">

    <h1 class="text-xl font-semibold mb-10 text-white">Admin Panel</h1>

    <nav class="space-y-2 text-gray-400 text-sm">
        <a href="#" class="block px-4 py-3 rounded-lg bg-[#161a21] text-white">Dashboard</a>
       <a href="{{ route('documents.index') }}"
   class="block px-4 py-3 rounded-lg hover:bg-[#161a21] hover:text-white">
   Documents
</a>

        <a href="#" class="block px-4 py-3 rounded-lg hover:bg-[#161a21] hover:text-white">Users</a>
        <a href="#" class="block px-4 py-3 rounded-lg hover:bg-[#161a21] hover:text-white">Settings</a>
    </nav>

    <div class="mt-auto">
        <a href="#" class="block px-4 py-3 rounded-lg text-red-400 hover:bg-[#161a21]">Logout</a>
    </div>
</aside>

<!-- Main Content -->
<main class="flex-1 p-10">

    <!-- Header -->
    <div class="flex justify-between items-center mb-10">
        <h2 class="text-2xl font-semibold text-white">Dashboard</h2>
        <span class="text-sm text-gray-400">Welcome back, Admin</span>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-4 gap-6 mb-10">

        <div class="bg-[#161a21] p-6 rounded-xl border border-[#23262d]">
            <p class="text-sm text-gray-400">Total Documents</p>
            <h3 class="text-3xl font-semibold mt-2 text-white">120</h3>
        </div>

        <div class="bg-[#161a21] p-6 rounded-xl border border-[#23262d]">
            <p class="text-sm text-gray-400">Total Users</p>
            <h3 class="text-3xl font-semibold mt-2 text-white">35</h3>
        </div>

        <div class="bg-[#161a21] p-6 rounded-xl border border-[#23262d]">
            <p class="text-sm text-gray-400">Approved</p>
            <h3 class="text-3xl font-semibold mt-2 text-green-400">90</h3>
        </div>

        <div class="bg-[#161a21] p-6 rounded-xl border border-[#23262d]">
            <p class="text-sm text-gray-400">Pending</p>
            <h3 class="text-3xl font-semibold mt-2 text-yellow-400">30</h3>
        </div>

    </div>

    <!-- Chart -->
    <div class="bg-[#161a21] p-8 rounded-xl border border-[#23262d] mb-10">
        <h3 class="text-lg font-semibold mb-6 text-white">Monthly Uploads</h3>
        <canvas id="myChart" height="80"></canvas>
    </div>

    <!-- Table -->
    <div class="bg-[#161a21] p-8 rounded-xl border border-[#23262d]">
        <h3 class="text-lg font-semibold mb-6 text-white">Recent Documents</h3>

        <table class="w-full text-sm">
            <thead class="text-gray-500 border-b border-[#23262d]">
                <tr>
                    <th class="pb-4 text-left">Title</th>
                    <th class="pb-4 text-left">Uploaded By</th>
                    <th class="pb-4 text-left">Status</th>
                    <th class="pb-4 text-left">Date</th>
                </tr>
            </thead>
            <tbody class="text-gray-300">
                <tr class="border-b border-[#23262d] hover:bg-[#1b2028]">
                    <td class="py-4">Document 1</td>
                    <td>John</td>
                    <td class="text-green-400">Approved</td>
                    <td>12 Feb 2026</td>
                </tr>
                <tr class="border-b border-[#23262d] hover:bg-[#1b2028]">
                    <td class="py-4">Document 2</td>
                    <td>Smith</td>
                    <td class="text-yellow-400">Pending</td>
                    <td>10 Feb 2026</td>
                </tr>
            </tbody>
        </table>
    </div>

</main>

<script>
    const ctx = document.getElementById('myChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun'],
            datasets: [{
                data: [10, 20, 15, 25, 30, 18],
                borderColor: '#ffffff',
                tension: 0.4
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    ticks: { color: '#9ca3af' },
                    grid: { color: '#23262d' }
                },
                y: {
                    ticks: { color: '#9ca3af' },
                    grid: { color: '#23262d' }
                }
            }
        }
    });
</script>

</body>
</html>
