<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-Commerce')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #0dcaf0;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }
        
        .navbar .nav-link {
            margin: 0 8px;
            transition: all 0.3s ease;
        }
        
        .navbar .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .badge-cart {
            background-color: var(--danger-color);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            margin-left: 4px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0,0,0,.15);
        }
        
        .stat-card h6 {
            color: #6c757d;
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 8px;
        }
        
        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,.15);
        }
        
        .table {
            border-collapse: collapse;
        }
        
        .table thead {
            background-color: #f8f9fa;
        }
        
        .table tbody tr {
            transition: background-color 0.3s ease;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .btn {
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }
        
        .btn-primary:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3);
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .page-title {
            font-weight: 700;
            color: #212529;
            margin-bottom: 24px;
        }
        
        main {
            min-height: calc(100vh - 200px);
        }
        
        footer {
            background-color: #212529;
            color: white;
            margin-top: 48px;
            padding: 48px 0 24px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-shop"></i> E-Store
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">
                            <i class="bi bi-box"></i> Products
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.index') }}">
                                <i class="bi bi-bag"></i> Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                <i class="bi bi-cart"></i> Cart
                                <span class="badge badge-cart" id="cart-count">0</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('wishlists.index') }}">
                                <i class="bi bi-heart"></i> Wishlist
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link btn btn-sm btn-danger text-white ms-2" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-shield-lock"></i> Admin
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="nav-link btn btn-link text-decoration-none">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-sm btn-primary text-white ms-2" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> Register
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Alerts -->
    <div class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="container py-5">
        @yield('content')
    </main>

    @auth
        <!-- AI Chatbot -->
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
            <button id="chatbot-toggle" class="btn btn-primary rounded-circle" style="width: 60px; height: 60px; font-size: 24px;">
                💬
            </button>

            <div id="chatbot-window" class="card d-none position-fixed bottom-0 end-0 me-3 mb-5" style="width: 400px; height: 500px; z-index: 1051;">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-robot"></i> AI Assistant</h5>
                    <button id="chatbot-close" type="button" class="btn-close btn-close-white"></button>
                </div>
                <div id="chat-messages" class="flex-grow-1 overflow-y-auto p-3" style="background-color: #f8f9fa; flex: 1;"></div>
                <div class="card-footer border-top p-3">
                    <div class="input-group">
                        <input type="text" id="chat-input" class="form-control" placeholder="Ask me...">
                        <button id="chat-send" class="btn btn-primary" type="button">
                            <i class="bi bi-send"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            const toggleBtn = document.getElementById('chatbot-toggle');
            const closeBtn = document.getElementById('chatbot-close');
            const chatWindow = document.getElementById('chatbot-window');
            const messagesDiv = document.getElementById('chat-messages');
            const inputField = document.getElementById('chat-input');
            const sendBtn = document.getElementById('chat-send');

            toggleBtn.addEventListener('click', () => chatWindow.classList.toggle('d-none'));
            closeBtn.addEventListener('click', () => chatWindow.classList.add('d-none'));
            sendBtn.addEventListener('click', sendMessage);
            inputField.addEventListener('keypress', (e) => e.key === 'Enter' && sendMessage());

            async function sendMessage() {
                const message = inputField.value.trim();
                if (!message) return;

                messagesDiv.innerHTML += `<div class="d-flex justify-content-end mb-2"><div class="bg-primary text-white rounded px-3 py-2" style="max-width: 70%;">${message}</div></div>`;
                inputField.value = '';
                messagesDiv.scrollTop = messagesDiv.scrollHeight;

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                    console.log('CSRF Token available:', !!csrfToken);
                    console.log('Sending message to chatbot...', message);
                    
                    const response = await fetch('/api/chatbot', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || '',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ message }),
                        credentials: 'same-origin'
                    });

                    console.log('Response status:', response.status);
                    console.log('Response ok:', response.ok);

                    if (!response.ok) {
                        const errorData = await response.json().catch(() => ({}));
                        console.error('Error response:', errorData);
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }

                    const data = await response.json();
                    console.log('Response data:', data);
                    
                    const reply = data.success ? data.reply : 'Error: ' + (data.reply || data.error || 'Unknown error');
                    messagesDiv.innerHTML += `<div class="d-flex justify-content-start mb-2"><div class="bg-light border rounded px-3 py-2" style="max-width: 70%;">${reply}</div></div>`;
                    messagesDiv.scrollTop = messagesDiv.scrollHeight;
                } catch (error) {
                    console.error('Chatbot error:', error);
                    messagesDiv.innerHTML += `<div class="d-flex justify-content-start mb-2"><div class="alert alert-danger m-0 rounded px-3 py-2">Error: ${error.message}</div></div>`;
                }
            }

            // Cart and Wishlist Functions
            async function addToCart(productId) {
                try {
                    const response = await fetch(`/cart/add/${productId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify({ quantity: 1 }),
                        credentials: 'same-origin'
                    });

                    const data = await response.json();
                    if (data.success) {
                        showToast('Success', data.message);
                        updateCartCount();
                    } else {
                        showToast('Error', data.message, 'danger');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('Error', 'Failed to add to cart', 'danger');
                }
            }

            async function toggleWishlist(productId, button) {
                try {
                    const response = await fetch(`/wishlist/${productId}/toggle`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        credentials: 'same-origin'
                    });

                    if (response.ok) {
                        const data = await response.json();
                        
                        if (data.in_wishlist) {
                            button.classList.remove('btn-outline-danger');
                            button.classList.add('btn-danger');
                        } else {
                            button.classList.remove('btn-danger');
                            button.classList.add('btn-outline-danger');
                        }
                        
                        showToast('Success', data.message);
                    } else {
                        showToast('Error', 'Error updating wishlist', 'danger');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('Error', 'Failed to update wishlist', 'danger');
                }
            }

            async function updateCartCount() {
                try {
                    const response = await fetch('/cart/count');
                    const data = await response.json();
                    const cartCountEl = document.getElementById('cart-count');
                    if (cartCountEl) {
                        cartCountEl.textContent = data.count;
                    }
                } catch (error) {
                    console.error('Error updating cart count:', error);
                }
            }

            function showToast(title, message, type = 'success') {
                const toastHtml = `
                    <div class="toast align-items-center text-white bg-${type}" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">${message}</div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                `;
                const toastContainer = document.createElement('div');
                toastContainer.className = 'position-fixed bottom-0 end-0 p-3';
                toastContainer.style.zIndex = '1100';
                toastContainer.innerHTML = toastHtml;
                document.body.appendChild(toastContainer);
                
                const toast = new bootstrap.Toast(toastContainer.querySelector('.toast'));
                toast.show();
            }

            // Initialize cart count on page load
            document.addEventListener('DOMContentLoaded', updateCartCount);
        </script>
    @endauth

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <h5 class="mb-3"><i class="bi bi-shop"></i> E-Store</h5>
                    <p class="text-secondary">Your trusted online marketplace for quality products.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled text-secondary">
                        <li><a href="{{ route('products.index') }}" class="text-decoration-none text-secondary">Products</a></li>
                        <li><a href="{{ url('/') }}" class="text-decoration-none text-secondary">Home</a></li>
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a></li>
                        @endauth
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Contact</h5>
                    <p class="text-secondary">
                        <i class="bi bi-envelope"></i> support@estore.com<br>
                        <i class="bi bi-telephone"></i> +1 (555) 000-0000
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-secondary py-3">
                <p class="mb-0">&copy; 2026 E-Store. All rights reserved. | <a href="#" class="text-decoration-none text-secondary">Privacy Policy</a></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
