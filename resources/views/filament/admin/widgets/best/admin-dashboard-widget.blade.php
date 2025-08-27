<x-filament::widget>
    <x-filament::card>
        <!-- هذا هو الـ container الرئيسي للـ widget -->
        <div class="space-y-6">

            <!-- عناصر التحكم في التصفية والفرز -->
            <div
                class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-4 border-b border-gray-200 dark:border-gray-700">
                <!-- أزرار التصفية -->
                <div class="flex-1">
                    <h4 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">تصفية حسب الفترة:</h4>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($this->getFilters() as $key => $label)
                            <button wire:click="$set('filter', '{{ $key }}')"
                                class="px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200
                                @if ($filter === $key) bg-primary-500 text-white shadow-md
                                @else bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 @endif">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- أزرار الفرز -->
                <div class="flex-1">
                    <h4 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2 md:text-end">فرز حسب العدد:
                    </h4>
                    <div class="flex flex-wrap items-center justify-start md:justify-end gap-2">
                        @foreach ($this->getSorts() as $key => $label)
                            <button wire:click="$set('sortField', '{{ $key }}')"
                                class="px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200 flex items-center gap-1
                                @if (($sortField === 'total' && $key === 'total') || ($sortDirection === $key && $sortField === 'value')) bg-primary-500 text-white shadow-md
                                @else bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 @endif">
                                @if ($sortField === 'value' && $sortDirection === $key)
                                    @if ($sortDirection === 'asc')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                        </svg>
                                    @endif
                                @endif
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- إحصائيات لوحة التحكم المخصصة (Stats) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- إحصائيات المستخدمين -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 transition transform hover:scale-105 duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">المستخدمون</h3>
                        <span class="text-3xl text-primary-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>الإجمالي</span>
                            <span
                                class="font-bold text-gray-700 dark:text-gray-200">{{ $this->getStats()['users']['total'] }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>النشطون</span>
                            <span
                                class="font-bold text-success-600 dark:text-success-400">{{ $this->getStats()['users']['active'] }}
                                ({{ $this->getStats()['users']['percentage'] }}%)</span>
                        </div>
                    </div>
                </div>

                <!-- إحصائيات الحجوزات -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 transition transform hover:scale-105 duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">الحجوزات</h3>
                        <span class="text-3xl text-warning-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h.01M16 11h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>الإجمالي</span>
                            <span
                                class="font-bold text-gray-700 dark:text-gray-200">{{ $this->getStats()['bookings']['total'] }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>اليوم</span>
                            <span
                                class="font-bold text-gray-700 dark:text-gray-200">{{ $this->getStats()['bookings']['today'] }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>المؤكدة</span>
                            <span
                                class="font-bold text-success-600 dark:text-success-400">{{ $this->getStats()['bookings']['confirmed'] }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>متوسط الوقود</span>
                            <span
                                class="font-bold text-gray-700 dark:text-gray-200">{{ $this->getStats()['bookings']['avg_fuel'] }}
                                لتر</span>
                        </div>
                    </div>
                </div>

                <!-- إحصائيات المركبات -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 transition transform hover:scale-105 duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">المركبات</h3>
                        <span class="text-3xl text-info-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>الإجمالي</span>
                            <span
                                class="font-bold text-gray-700 dark:text-gray-200">{{ $this->getStats()['vehicles']['total'] }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>النشطة</span>
                            <span
                                class="font-bold text-success-600 dark:text-success-400">{{ $this->getStats()['vehicles']['active'] }}
                                ({{ $this->getStats()['vehicles']['percentage'] }}%)</span>
                        </div>
                    </div>
                </div>

                <!-- إحصائيات المحطات -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 transition transform hover:scale-105 duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">المحطات</h3>
                        <span class="text-3xl text-danger-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>الإجمالي</span>
                            <span
                                class="font-bold text-gray-700 dark:text-gray-200">{{ $this->getStats()['stations']['total'] }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>النشطة</span>
                            <span
                                class="font-bold text-success-600 dark:text-success-400">{{ $this->getStats()['stations']['active'] }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <span>تقرير اليوم</span>
                            <span
                                class="font-bold text-gray-700 dark:text-gray-200">{{ $this->getStats()['stations']['today_infos'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الرسوم البيانية -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <!-- مخطط الحجوزات الشهري -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">الحجوزات خلال الشهر الماضي</h3>
                    <div x-data="{
                        chart: null,
                        data: @js($this->getMonthlyBookingsData()),
                        init() {
                            this.chart = new Chart(this.$refs.monthlyBookingsChart, this.chartConfig('line', this.data));
                            Livewire.on('chart-data-updated', () => {
                                this.data = Livewire.find(this.$el.closest('[wire:id]')).get('monthlyBookingsData');
                                this.chart.data = this.chartConfig('line', this.data).data;
                                this.chart.update();
                            });
                        },
                        chartConfig: (type, data) => ({
                            type: type,
                            data: data,
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom', labels: { font: { family: 'Cairo, sans-serif' }, color: '#9ca3af' } },
                                    tooltip: { rtl: true, bodyFont: { family: 'Cairo, sans-serif' } }
                                },
                                scales: {
                                    x: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(156, 163, 175, 0.2)' } },
                                    y: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(156, 163, 175, 0.2)' } }
                                }
                            }
                        })
                    }" wire:ignore>
                        <canvas x-ref="monthlyBookingsChart"></canvas>
                    </div>
                </div>

                <!-- مخطط توزيع أنواع الحجوزات -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">توزيع أنواع الحجوزات</h3>
                    <div x-data="{
                        chart: null,
                        data: @js($this->getBookingTypesData()),
                        init() {
                            this.chart = new Chart(this.$refs.bookingTypesChart, this.chartConfig('pie', this.data));
                            Livewire.on('chart-data-updated', () => {
                                this.data = Livewire.find(this.$el.closest('[wire:id]')).get('bookingTypesData');
                                this.chart.data = this.chartConfig('pie', this.data).data;
                                this.chart.update();
                            });
                        },
                        chartConfig: (type, data) => ({
                            type: type,
                            data: data,
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom', labels: { font: { family: 'Cairo, sans-serif' }, color: '#9ca3af' } },
                                    tooltip: { rtl: true, bodyFont: { family: 'Cairo, sans-serif' } }
                                }
                            }
                        })
                    }" wire:ignore>
                        <canvas x-ref="bookingTypesChart"></canvas>
                    </div>
                </div>

                <!-- مخطط توزيع أنواع الوقود -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">توزيع أنواع الوقود في الحجوزات
                    </h3>
                    <div x-data="{
                        chart: null,
                        data: @js($this->getFuelTypesData()),
                        init() {
                            this.chart = new Chart(this.$refs.fuelTypesChart, this.chartConfig('bar', this.data));
                            Livewire.on('chart-data-updated', () => {
                                this.data = Livewire.find(this.$el.closest('[wire:id]')).get('fuelTypesData');
                                this.chart.data = this.chartConfig('bar', this.data).data;
                                this.chart.update();
                            });
                        },
                        chartConfig: (type, data) => ({
                            type: type,
                            data: data,
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom', labels: { font: { family: 'Cairo, sans-serif' }, color: '#9ca3af' } },
                                    tooltip: { rtl: true, bodyFont: { family: 'Cairo, sans-serif' } }
                                },
                                scales: {
                                    x: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(156, 163, 175, 0.2)' } },
                                    y: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(156, 163, 175, 0.2)' } }
                                }
                            }
                        })
                    }" wire:ignore>
                        <canvas x-ref="fuelTypesChart"></canvas>
                    </div>
                </div>

                <!-- مخطط كميات الوقود في المحطات -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">كميات الوقود في المحطات اليوم
                    </h3>
                    <div x-data="{
                        chart: null,
                        data: @js($this->getStationsFuelData()),
                        init() {
                            this.chart = new Chart(this.$refs.stationsFuelChart, this.chartConfig('bar', this.data));
                            Livewire.on('chart-data-updated', () => {
                                this.data = Livewire.find(this.$el.closest('[wire:id]')).get('stationsFuelData');
                                this.chart.data = this.chartConfig('bar', this.data).data;
                                this.chart.update();
                            });
                        },
                        chartConfig: (type, data) => ({
                            type: type,
                            data: data,
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom', labels: { font: { family: 'Cairo, sans-serif' }, color: '#9ca3af' } },
                                    tooltip: { rtl: true, bodyFont: { family: 'Cairo, sans-serif' } }
                                },
                                scales: {
                                    x: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(156, 163, 175, 0.2)' } },
                                    y: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(156, 163, 175, 0.2)' } }
                                }
                            }
                        })
                    }" wire:ignore>
                        <canvas x-ref="stationsFuelChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::card>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style>
            canvas {
                max-width: 100%;
                height: 300px;
                /* يمكن تعديل الارتفاع حسب الحاجة */
            }
        </style>
    @endpush
</x-filament::widget>
