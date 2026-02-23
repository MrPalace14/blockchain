<x-guest-layout>
    <div class="mb-4 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4">
            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Registration Link Invalid</h2>
        
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <p class="text-red-800">{{ $message }}</p>
        </div>

        @if($showLoginButton ?? false)
            <div class="space-y-3">
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Go to Login
                </a>
            </div>
        @else
            <div class="text-sm text-gray-600">
                <p>Please contact the University Registry Office:</p>
                <p class="mt-2">
                    <strong>Email:</strong> registry@ubuea.cm<br>
                    <strong>Phone:</strong> +237 XXX XXX XXX
                </p>
            </div>
        @endif
    </div>
</x-guest-layout>