<x-app-layout>
    <section class="p-6">
        <div class="overflow-x-auto">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded cursor-pointer my-10" onclick="window.location.href='{{ route('products.create') }}'">Add a product</button>
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-md">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($products as $product)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $product->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->details }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex">
                            <a href="{{route("products.show",$product->id)}}" class="text-green-600 hover:text-green-900 mr-4">Show</a>
                            <a href="{{route("products.edit",$product->id)}}" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                            <form action="{{route("products.destroy",$product->id)}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type='submit' class="text-red-600 hover:text-red-900">Delete</button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
