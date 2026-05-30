<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <h1 class="text-2xl font-bold text-blue-600">🛍️ E-Store</h1>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-blue-600">Products</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button class="text-gray-700 hover:text-blue-600">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        <!-- Hero Section -->
        <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h1 class="text-5xl font-bold mb-4">Welcome to E-Store</h1>
                <p class="text-xl mb-2">Premium Products with Intelligent AI Shopping Assistant</p>
                <p class="text-lg text-blue-100 mb-8">Find what you need with our smart chatbot</p>
                <div class="flex gap-4 justify-center">
                    <a href="{{ route('products.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition">Browse Products</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-blue-500 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-600 transition">Go to Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="bg-blue-500 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-600 transition">Get Started</a>
                    @endauth
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-16">
            <div class="max-w-7xl mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12">Why Choose E-Store?</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white p-8 rounded-lg shadow hover:shadow-lg transition">
                        <h3 class="text-2xl font-bold mb-3">🛒 Wide Selection</h3>
                        <p class="text-gray-600">Browse hundreds of quality products across multiple categories</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow hover:shadow-lg transition">
                        <h3 class="text-2xl font-bold mb-3">🤖 Smart Assistant</h3>
                        <p class="text-gray-600">Our AI chatbot helps you find products and answers your questions instantly</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow hover:shadow-lg transition">
                        <h3 class="text-2xl font-bold mb-3">⭐ Customer Reviews</h3>
                        <p class="text-gray-600">Make informed decisions with honest reviews from verified buyers</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="bg-blue-50 py-16">
            <div class="max-w-7xl mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12">How It Works</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 text-xl font-bold">1</div>
                        <h3 class="font-semibold mb-2">Browse</h3>
                        <p class="text-gray-600">Explore our product catalog</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 text-xl font-bold">2</div>
                        <h3 class="font-semibold mb-2">Ask</h3>
                        <p class="text-gray-600">Use our AI to find what you need</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 text-xl font-bold">3</div>
                        <h3 class="font-semibold mb-2">Order</h3>
                        <p class="text-gray-600">Add to cart and checkout</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 text-xl font-bold">4</div>
                        <h3 class="font-semibold mb-2">Review</h3>
                        <p class="text-gray-600">Share your experience</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold mb-4">Ready to Shop?</h2>
                <p class="text-lg mb-8 text-blue-100">Join thousands of happy customers</p>
                @auth
                    <a href="{{ route('products.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition inline-block">Start Shopping</a>
                @else
                    <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition inline-block">Create Account</a>
                @endauth
            </div>
        </section>
    </main>

    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2026 E-Store. All rights reserved. | Built with Laravel & AI</p>
        </div>
    </footer>
</body>
</html>
