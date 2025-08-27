<x-filament-panels::page>
    <div class="flex flex-col items-center justify-center min-h-screen py-12 bg-gray-50 dark:bg-gray-900">
        <div class="w-full max-w-md p-8 space-y-8 bg-white rounded-lg shadow-xl dark:bg-gray-800">
            <div class="flex flex-col items-center">
                <x-heroicon-o-shield-exclamation 
                    class="w-16 h-16 text-danger-500 dark:text-danger-400" />
                
                <h2 class="mt-6 text-3xl font-extrabold text-center text-gray-900 dark:text-white">
                    صلاحيات محدودة
                </h2>
                
                <p class="mt-2 text-sm text-center text-gray-600 dark:text-gray-400">
                    ليس لديك الصلاحيات الكافية للوصول إلى هذه الصفحة.
                    <br>
                    يرجى التواصل مع المسؤول إذا كنت تعتقد أن هذا خطأ.
                </p>
            </div>

            <div class="flex justify-center mt-8 space-x-4">
                <a href="{{ route('filament.admin.auth.login') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-danger-600 rounded-md hover:bg-danger-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-danger-500">
                    العودة لتسجيل الدخول
                </a>
                
                <a href="{{ url('/') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 dark:text-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600">
                    الصفحة الرئيسية
                </a>
            </div>
        </div>
    </div>
</x-filament-panels::page>
