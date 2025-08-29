<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookRepo - Discover Amazing Books</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'serif': ['Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-indigo-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">BookRepo</h1>
                        <p class="text-sm text-gray-500">Discover Your Next Great Read</p>
                    </div>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="#" class="text-gray-700 hover:text-indigo-600 font-medium transition-colors">Home</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 font-medium transition-colors">Authors</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 font-medium transition-colors">Categories</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 font-medium transition-colors">About</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="py-16 text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-5xl font-bold text-gray-800 mb-4 font-serif">Explore Our Collection</h2>
            <p class="text-xl text-gray-600 mb-8">Discover amazing books from renowned authors across various genres</p>
            <div class="flex justify-center">
                <div class="relative">
                    <input type="text" placeholder="Search books, authors, or categories..." 
                           class="w-96 px-6 py-4 text-lg rounded-full border-2 border-indigo-200 focus:border-indigo-500 focus:outline-none shadow-lg">
                    <button class="absolute right-2 top-2 bg-indigo-500 hover:bg-indigo-600 text-white p-3 rounded-full transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Books Grid -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        @if($books->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($books as $book)
                    <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 overflow-hidden">
                        <div class="relative">
                            <div class="h-64 bg-gradient-to-br {{ $loop->iteration % 6 == 1 ? 'from-red-400 to-red-600' : ($loop->iteration % 6 == 2 ? 'from-gray-700 to-gray-900' : ($loop->iteration % 6 == 3 ? 'from-red-600 to-black' : ($loop->iteration % 6 == 4 ? 'from-yellow-600 to-orange-700' : ($loop->iteration % 6 == 5 ? 'from-blue-500 to-purple-600' : 'from-green-500 to-teal-600')))) }} flex items-center justify-center">
                                <div class="text-center text-white p-4">
                                    <div class="w-16 h-20 bg-white/20 rounded-lg mx-auto mb-2 flex items-center justify-center">
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs font-medium opacity-90">{{ Str::limit($book->title, 15) }}</p>
                                </div>
                            </div>
                            <div class="absolute top-3 right-3">
                                <span class="bg-white/90 text-gray-700 px-2 py-1 rounded-full text-xs font-semibold">
                                    {{ \Carbon\Carbon::parse($book->publication_date)->format('Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-lg text-gray-800 mb-2 group-hover:text-indigo-600 transition-colors">
                                {{ $book->title }}
                            </h3>
                            <p class="text-indigo-600 font-medium mb-3">
                                by {{ $book->author->first_name }} {{ $book->author->last_name }}
                            </p>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                Discover this amazing book published in {{ \Carbon\Carbon::parse($book->publication_date)->format('Y') }}. 
                                A captivating read that will keep you engaged from start to finish.
                            </p>
                            <div class="flex flex-wrap gap-1 mb-4">
                                @foreach($book->categories as $category)
                                    <span class="bg-{{ ['purple', 'blue', 'green', 'yellow', 'red', 'indigo'][array_rand(['purple', 'blue', 'green', 'yellow', 'red', 'indigo'])] }}-100 text-{{ ['purple', 'blue', 'green', 'yellow', 'red', 'indigo'][array_rand(['purple', 'blue', 'green', 'yellow', 'red', 'indigo'])] }}-700 px-2 py-1 rounded-full text-xs font-medium">
                                        {{ $category->category_name }}
                                    </span>
                                @endforeach
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">{{ $book->pages }} pages</span>
                                <button class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full mx-auto mb-6 flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-700 mb-2">No Books Found</h3>
                <p class="text-gray-500 mb-6">Start by adding some books to your collection.</p>
                <a href="/admin" class="bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                    Add Books
                </a>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h3 class="text-2xl font-bold mb-4">BookRepo</h3>
                <p class="text-gray-400 mb-6">Your gateway to amazing literature</p>
                <div class="flex justify-center space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">Terms of Service</a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">Contact</a>
                </div>
                <p class="text-gray-500 mt-6">&copy; 2024 BookRepo. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>