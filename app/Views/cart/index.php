<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Order System | Cart</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
            color: #212529;
        }
        
        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .sidebar .nav-link {
            color: #495057;
            font-weight: 500;
            padding: 0.6rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background-color: #e9ecef;
            color: #000;
        }

        .menu-card {
            display: flex;
            flex-direction: column;
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            background: #fff;
            overflow: hidden;
        }
        .menu-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
        }
        .img-placeholder {
            height: 140px;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ced4da;
        }

        .order-panel {
            background: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.05);
            padding: 1.5rem;
            position: sticky;
            top: 1.5rem;
        }

        .qty-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
        }
        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid #ced4da;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
            padding: 0;
            color: #495057;
            transition: background 0.2s;
        }
        .qty-btn:hover {
            background: #e9ecef;
        }
        .qty-value {
            min-width: 20px;
            text-align: center;
            font-weight: 600;
        }

        .cart-table th {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 600;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 0.5rem;
            text-transform: uppercase;
        }
        .cart-table td {
            padding: 0.85rem 0;
            vertical-align: middle;
            border-bottom: 1px solid #f8f9fa;
        }
        
        .total-section {
            margin-top: 1rem;
            padding-top: 1.25rem;
            border-top: 2px dashed #e9ecef;
        }
        
        .btn-checkout {
            background-color: #4c1d95; /* Deep purple */
            color: white;
        }
        .btn-checkout:hover {
            background-color: #3b0764;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 mb-4">
        <div class="container-fluid px-4">
            <span class="navbar-brand fs-4"><i class="bi bi-shop text-danger me-2"></i>Restaurant Order System</span>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid px-4 pb-5">
        <div class="row g-4">
            
            <!-- Col 1: Sidebar -->
            <div class="col-lg-2">
                <div class="sidebar position-sticky" style="top: 1.5rem;">
                    <h6 class="text-uppercase text-muted fw-bold mb-3 px-3">Categories</h6>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="#">All</a>
                        <a class="nav-link" href="#">Starters</a>
                        <a class="nav-link" href="#">Mains</a>
                        <a class="nav-link" href="#">Drinks</a>
                        <a class="nav-link" href="#">Desserts</a>
                        <a class="nav-link" href="#">Hot Drinks</a>
                    </nav>
                </div>
            </div>

            <!-- Col 2: Item Grid -->
            <div class="col-lg-7">
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4" id="menuGrid">
                    <!-- Cards injected by JS -->
                </div>
            </div>

            <!-- Col 3: Order Summary -->
            <div class="col-lg-3">
                <div class="order-panel" id="orderPanel">
                    <!-- Rendered by JS -->
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ============================================================
        //  DATA
        // ============================================================
        const items = [
            { id: 1, name: 'Item 1', price: 10.00 },
            { id: 2, name: 'Item 2', price: 7.50 },
            { id: 3, name: 'Item 3', price: 5.00 },
            { id: 4, name: 'Item 4', price: 2.50 },
            { id: 5, name: 'Item 5', price: 3.00 }
        ];

        let cart = []; // {id, name, price, qty}

        // ============================================================
        //  RENDER MENU GRID
        // ============================================================
        function renderMenu() {
            const grid = document.getElementById('menuGrid');
            grid.innerHTML = items.map(item => {
                const inCart = cart.find(c => c.id === item.id);
                
                let actionHtml = '';
                if (inCart) {
                    actionHtml = `
                        <div class="qty-controls w-100">
                            <button class="qty-btn" onclick="updateQty(${item.id}, -1)" aria-label="Decrease quantity">−</button>
                            <span class="qty-value">${inCart.qty}</span>
                            <button class="qty-btn" onclick="updateQty(${item.id}, 1)" aria-label="Increase quantity">+</button>
                        </div>
                    `;
                } else {
                    actionHtml = `
                        <button class="btn btn-danger w-100 fw-semibold" onclick="addToCart(${item.id})">
                            Add
                        </button>
                    `;
                }

                return `
                <div class="col">
                    <div class="menu-card h-100">
                        <div class="img-placeholder">
                            <i class="bi bi-image fs-1"></i>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="fw-bold mb-1">${item.name}</div>
                            <div class="text-secondary fw-semibold mb-2">£${item.price.toFixed(2)}</div>
                            <div class="mt-auto">
                                ${actionHtml}
                            </div>
                        </div>
                    </div>
                </div>
                `;
            }).join('');
        }

        // ============================================================
        //  CART LOGIC
        // ============================================================
        function addToCart(itemId) {
            const item = items.find(i => i.id === itemId);
            if (!item) return;

            const existing = cart.find(c => c.id === itemId);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ id: item.id, name: item.name, price: item.price, qty: 1 });
            }

            renderCart();
            renderMenu();
        }

        function updateQty(itemId, delta) {
            const entry = cart.find(c => c.id === itemId);
            if (!entry) return;

            entry.qty += delta;
            if (entry.qty <= 0) {
                cart = cart.filter(c => c.id !== itemId);
            }
            renderCart();
            renderMenu();
        }

        function clearCart() {
            cart = [];
            renderCart();
            renderMenu();
        }

        function calculateTotals() {
            const cartTotal = cart.reduce((sum, c) => sum + c.price * c.qty, 0);
            const taxAmount = cartTotal * (12.5 / 112.5);
            const subtotalExclTax = cartTotal - taxAmount;
            return { cartTotal, taxAmount, subtotalExclTax };
        }

        // ============================================================
        //  RENDER CART
        // ============================================================
        function renderCart() {
            const panel = document.getElementById('orderPanel');

            if (cart.length === 0) {
                panel.innerHTML = `
                    <h5 class="mb-4 fw-bold">Order Summary</h5>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-cart3 fs-1 d-block mb-3"></i>
                        <p class="mb-0 fw-medium">Your cart is empty</p>
                    </div>`;
                return;
            }

            let rows = cart.map(c => `
                <tr data-cart-id="${c.id}">
                    <td class="fw-semibold">${c.name}</td>
                    <td>
                        <div class="qty-controls">
                            <button class="qty-btn" onclick="updateQty(${c.id}, -1)">−</button>
                            <span class="qty-value">${c.qty}</span>
                            <button class="qty-btn" onclick="updateQty(${c.id}, 1)">+</button>
                        </div>
                    </td>
                    <td class="text-end fw-semibold">£${(c.price * c.qty).toFixed(2)}</td>
                </tr>`).join('');

            const { cartTotal, taxAmount, subtotalExclTax } = calculateTotals();
            const totalItems = cart.reduce((sum, c) => sum + c.qty, 0);

            panel.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold">Order Summary</h5>
                    <span class="badge bg-secondary rounded-pill">${totalItems} items</span>
                </div>
                
                <div class="table-responsive mb-2">
                    <table class="table table-borderless cart-table w-100 mb-0">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Price</th>
                            </tr>
                        </thead>
                        <tbody>${rows}</tbody>
                    </table>
                </div>

                <div class="total-section">
                    <div class="d-flex justify-content-between mb-2 text-secondary">
                        <span>Subtotal (excl. tax)</span>
                        <span>£${subtotalExclTax.toFixed(2)}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-secondary">
                        <span>Tax (12.5%)</span>
                        <span>£${taxAmount.toFixed(2)}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fs-5 fw-bold">Total (Incl Tax)</span>
                        <span class="fs-4 fw-bold text-dark">£${cartTotal.toFixed(2)}</span>
                    </div>
                    
                    <button class="btn btn-checkout w-100 py-2 fw-bold fs-6">
                        Checkout →
                    </button>
                    <button class="btn btn-outline-danger w-100 py-2 fw-semibold mt-2" onclick="clearCart()">
                        Clear Cart
                    </button>
                </div>`;
        }

        // ============================================================
        //  INIT
        // ============================================================
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                renderMenu();
                renderCart();
            });
        } else {
            renderMenu();
            renderCart();
        }
    </script>
</body>
</html>
