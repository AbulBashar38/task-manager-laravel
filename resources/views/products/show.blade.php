<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white shadow-md rounded-lg p-6">
            <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>

            <div class="mb-6">
                <h2 class="text-xl font-semibold mb-2">Product Details</h2>
                <p class="text-gray-700 mb-2"><strong>Description:</strong> {{ $product->details }}</p>
                <!-- Add more details as needed -->
            </div>

            <a href="{{ route('products.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Go Back
            </a>
        </div>
    </div>
</x-app-layout>
