<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Todo List UI</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

  <div class="max-w-xl mx-auto bg-white shadow-lg rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4 text-center">Todo List</h1>

    <!-- Todo Form -->
    <form class="space-y-4" action="{{ route('todo.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <!-- Title -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1">Title</label>
        <input name="title" type="text" placeholder="Enter todo title"
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <!-- Date & Time -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1">Date & Time</label>
        <input name="datetime" type="datetime-local"
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <!-- Status -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1">Status</label>
        <select name="status"
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>

      <!-- Image Upload -->
      <div>
        <label class="block text-gray-700 font-semibold mb-1">Upload Image</label>
        <input name="image" type="file"
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <!-- Submit Button -->
      <div class="text-center">
        <button type="submit"
          class="bg-blue-500 text-white font-semibold px-6 py-2 rounded hover:bg-blue-600 transition">Add Todo</button>
      </div>
    </form>

    <!-- Todo List (Example Items) -->
    <div class="mt-6">
      <h2 class="text-xl font-bold mb-2">Your Todos</h2>
      <ul class="space-y-4">
        <li class="bg-gray-50 border border-gray-200 rounded p-4 flex items-center justify-between">
          <div>
            <p class="font-semibold">Buy Groceries</p>
            <p class="text-gray-500 text-sm">2025-10-02 17:00</p>
            <p class="text-green-600 font-medium">Active</p>
          </div>
          <img src="https://via.placeholder.com/50" alt="Todo Image" class="w-12 h-12 rounded">
        </li>
        <li class="bg-gray-50 border border-gray-200 rounded p-4 flex items-center justify-between">
          <div>
            <p class="font-semibold">Finish Project</p>
            <p class="text-gray-500 text-sm">2025-10-03 12:00</p>
            <p class="text-red-600 font-medium">Inactive</p>
          </div>
          <img src="https://via.placeholder.com/50" alt="Todo Image" class="w-12 h-12 rounded">
        </li>
      </ul>
    </div>
  </div>

</body>
</html>
