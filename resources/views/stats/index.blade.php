<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Statistik Mood Mingguan 📈</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <!-- Info Box -->
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-8">
                <p class="text-blue-800 text-sm">
                    Grafik ini menunjukkan pola suasana hatimu selama 7 hari terakhir.
                    Setiap mood bernilai <strong>1 poin</strong>. Lihat kemajuanmu! 💖
                </p>
            </div>

            <!-- Chart Container -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <canvas id="moodChart" height="100"></canvas>
            </div>

            <!-- Legend Manual -->
            <div class="mt-6 flex flex-wrap justify-center gap-4 text-sm text-gray-600">
                <span class="flex items-center"><span class="w-4 h-4 bg-blue-500 rounded-full mr-2"></span> Senang 😊</span>
                <span class="flex items-center"><span class="w-4 h-4 bg-gray-400 rounded-full mr-2"></span> Sedih 😢</span>
                <span class="flex items-center"><span class="w-4 h-4 bg-red-500 rounded-full mr-2"></span> Stres 😣</span>
                <span class="flex items-center"><span class="w-4 h-4 bg-green-500 rounded-full mr-2"></span> Tenang 😌</span>
                <span class="flex items-center"><span class="w-4 h-4 bg-yellow-500 rounded-full mr-2"></span> Gugup 🫣</span>
                <span class="flex items-center"><span class="w-4 h-4 bg-purple-500 rounded-full mr-2"></span> Semangat 💪</span>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('moodChart').getContext('2d');
        const moodChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($labels), // ['Mon', 'Tue', ...]
                datasets: [
                    {
                        label: 'Senang 😊',
                        data: @json($data['senang']),
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Sedih 😢',
                        data: @json($data['sedih']),
                        borderColor: '#6B7280',
                        backgroundColor: 'rgba(107, 114, 128, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Stres 😣',
                        data: @json($data['stres']),
                        borderColor: '#EF4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Tenang 😌',
                        data: @json($data['tenang']),
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Gugup 🫣',
                        data: @json($data['gugup']),
                        borderColor: '#F59E0B',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Semangat 💪',
                        data: @json($data['semangat']),
                        borderColor: '#8B5CF6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1,
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                return value === 1 ? 'Ya' : '';
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>