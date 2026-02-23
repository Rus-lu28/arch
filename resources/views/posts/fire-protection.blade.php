@extends('posts.product')

@section('content')

 <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
                <div class="container mb-1 py-3">
                    <div class="row align-items-center">
                           <!-- Logo Column -->
                           <div class="col-12 col-md-4 mb-3 mb-md-0">
                        </div>

                        <!-- Search Bar Column -->
                        <div class="col-12 col-md-8">
                            <div class="d-flex justify-content-center justify-content-md-end">
                                <div class="input-group input-group-sm" style="max-width: 450px;">
                                    <input type="text" class="form-control" id="mainSearch" placeholder="Search brands...">
                                    <button class="btn btn-primary" type="button" id="searchBtn">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            <div class="features-grid">
                <!-- Brand Cards -->
                @php
                    $brandIndex = 1;
                @endphp

                @foreach($productsByBrand as $brandName => $brandData)
                    @if($brandIndex <= 15) {{-- Only show 14 brands as in your design --}}
                        <a href="#portfolioModal{{ $brandIndex }}" class="text-decoration-none brand-card" data-bs-toggle="modal">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <img src="{{ asset('homepage/file/assets/img/brands/' . $brandData['image']) }}" alt="{{ $brandName }}">
                                </div>
                            </div>
                        </a>
                        @php $brandIndex++; @endphp
                    @endif
                @endforeach

            </div>
        </div>
    </section>

    <!-- Brand Modals -->
    @php
        $brandIndex = 1;
    @endphp

    @foreach($productsByBrand as $brandName => $brandData)
        @if($brandIndex <= 15)
            @php
                $modalId = 'portfolioModal' . $brandIndex;
                $brand = $brandData['brand'];
                $groupedProducts = $brandData['grouped_products'];

                // Define category mapping for each brand type
                if ($brandName == 'Viking') {
                    $mainCategories = [
                         'All Products' => 'all',
                        'Control Units' => 'Standard Coverage/Standard Response',
                        'Detection' => 'Standard Coverage/  Quick Response',
                        'Extinguishers' => 'Extended Coverage Sprinklers',
                        'Suppression' => 'Suppression',
                        'Notification' => 'Notification'
                    ];
                } elseif ($brandName == 'HD Fire') {
                    $mainCategories = [
                        'All Products' => 'all',
                        'Accessories' => 'collapse',
                        'Product & Engineered Systems' => 'collapse',
                        'Deluge Valves & Systems' => 'DVS',
                        'Foam Concentrates' => 'Foam Concentrates',
                        'Pre Action Fire Protection' => 'Pre Action Fire Protection',
                        'Sprinklers & Accessories' => 'Sprinklers & Accessories'
                    ];

                    $accessoriesCategories = [
                        'Alarm Valve' => 'Alarm Valve',
                        'Flexible Sprinkler Drops' => 'Flexible Sprinkler Drops',
                        'Water Spray Nozzle' => 'Water Spray Nozzle'
                    ];

                    $systemsCategories = [
                        'Custom Engineered Systems' => 'Custom Engineered Systems',
                        'Foam Equipment & Device' => 'Foam Equipment & Device',
                        'Foam Proportioning Systems' => 'Foam Proportioning Systems'
                    ];
                } elseif ($brandName == 'Kidde') {
                    $mainCategories = [
                        'All Products' => 'all',
                        'Clean Agent Suppression' => 'Clean Agent Suppression',
                        'Fire Detection System' => 'Fire Detection System',
                        'Room Integrity Test' => 'Room Integrity Test',
                        'Water Suppression System' => 'Water Suppression System'
                    ];
                } elseif ($brandName == 'Pentair') {
                    $mainCategories = [
                        'All Products' => 'all',
                        'End Suction Pumps' => 'End Suction Pumps',
                        'In-Line Pumps' => 'In-Line Pumps',
                        'Split Case Pumps' => 'Split Case Pumps',
                        'Vertical Multi-Stage Pumps' => 'Vertical Multi-Stage Pumps',
                        'Vertical Turbine Pumps' => 'Vertical Turbine Pumps',
                        'End Suction Fire Pumps' => 'End Suction Fire Pumps',
                        'Split Case Fire Pumps' => 'Split Case Fire Pumps',
                        'Vertical Turbine Fire Pumps' => 'Vertical Turbine Fire Pumps',
                        'Pool Pumps' => 'Pool Pumps',
                        'Pool Heaters and Heat Pumps' => 'Pool Heaters and Heat Pumps',
                    ];
                } elseif ($brandName == 'Aeton') {
                    $mainCategories = [
                        'All Products' => 'all',
                        'Hydrokraft pumps' => 'Hydrokraft pumps',
                        'Bezares dump pumps' => 'Bezares dump pumps',
                        'Pump systems industrial control' => 'Pump systems industrial control',
                        'Water Suppression System' => 'Water Suppression System'
                    ];

                } elseif ($brandName == 'Buckeye') {
                    $mainCategories = [
                        'Buckeye Products' => 'Buckeye Products',
                    ];

                } elseif ($brandName == 'Lehavot') {
                    $mainCategories = [
                        'Lehavot Products' => 'Lehavot Products',
                    ];

                } else {
                    $mainCategories = [
                        // 'All Products' => 'all',
                        // 'Control Units' => 'Control Units',
                        // 'Detection' => 'Detection',
                        // 'Extinguishers' => 'Extinguishers',
                        // 'Suppression' => 'Suppression',
                        // 'Notification' => 'Notification'
                    ];
                }
            @endphp

            <!-- {{ $brandName }} Modal -->
            <div class="modal fade portfolio-modal" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header mb-2 ">
                            <div class="d-flex align-items-center w-100">
                                <div class="flex-grow-1">
                                    <h5 class="modal-title">{{ $brandName }}</h5>
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>

                        <!-- Modal Body -->
                        <div class="modal-body">
                            <!-- Category Navigation -->
                            <div class="p-3 mb-2">
                                <!-- Search Bar -->
                                <div class="search-bar d-flex justify-content-start mb-3">
                                    <div class="input-group" style="max-width: 350px;">
                                        <button class="btn btn-primary btn-sm search-btn" type="button" data-modal="{{ $modalId }}">
                                            <i class="bi bi-search"></i>
                                        </button>
                                        <input type="text" class="form-control form-control-sm modal-search" data-modal="{{ $modalId }}" placeholder="Search {{ $brandName }} products...">
                                    </div>
                                </div>

                               <!-- Navigation buttons -->
                                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start" id="mainNavigation{{ $brandIndex }}">
                                    @foreach($mainCategories as $categoryName => $categoryType)
                                        @if($categoryType == 'collapse')
                                            @php
                                                // Handle special case for "Product & Engineered Systems"
                                                if ($categoryName == 'Product & Engineered Systems') {
                                                    $cleanName = 'ProductEngineeredSystems';
                                                } else {
                                                    $cleanName = str_replace(' ', '', $categoryName);
                                                }
                                            @endphp
                                            <button class="btn btn-outline-secondary btn-sm main-nav-btn"
                                                    id="{{ $cleanName }}Toggle{{ $brandIndex }}"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#{{ $cleanName }}Buttons{{ $brandIndex }}"
                                                    aria-expanded="false">{{ $categoryName }}</button>
                                        @else
                                            <button class="btn btn-outline-secondary {{ $categoryType == 'all' ? 'bg-light text-dark active' : '' }} btn-sm main-nav-btn"
                                                    data-category="{{ $categoryType }}">{{ $categoryName }}</button>
                                        @endif
                                    @endforeach
                                </div>

                                <!-- Collapsible Accessories buttons -->
                                @if(isset($accessoriesCategories))
                                    <div class="collapse" id="AccessoriesButtons{{ $brandIndex }}">
                                        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start mt-2">
                                            @foreach($accessoriesCategories as $catName => $catValue)
                                                <button class="btn btn-outline-secondary btn-sm accessories-btn" data-category="{{ $catValue }}">{{ $catName }}</button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Collapsible Systems buttons -->
                                @if(isset($systemsCategories))
                                    <div class="collapse" id="ProductEngineeredSystemsButtons{{ $brandIndex }}">
                                        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start mt-2">
                                            @foreach($systemsCategories as $catName => $catValue)
                                                <button class="btn btn-outline-secondary btn-sm accessories-btn" data-category="{{ $catValue }}">{{ $catName }}</button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <!-- End Nav-->

                            <!-- Products Grid -->
                            <div class="products-container" id="productsContainer{{ $brandIndex }}">
                                @if(count($brandData['products']) > 0)
                                    <!-- Display all products initially -->
                                    <div class="all-products-section">
                                        @foreach($groupedProducts as $category => $categoryProducts)
                                            @if(count($categoryProducts) > 0)
                                                <div class="category-section" data-category="{{ $category }}">
                                                    <div class="divider p-2">
                                                        <h4 class="mb-2">{{ $category }}</h4>
                                                        <hr class="mb-3">
                                                    </div>

                                                    <div class="row g-3 product-grid">
                                                        @foreach($categoryProducts as $product)
                                                            <div class="col-6 col-md-4 col-lg-3 product-item"
                                                                 data-category="{{ $category }}"
                                                                 data-name="{{ strtolower($product->product_name ?? $product->title) }}"
                                                                 data-description="{{ strtolower(strip_tags($product->content)) }}"
                                                                 data-tags="{{ strtolower($product->tags ?? '') }}">
                                                                <div class="product-modal-card">
                                                                    <div class="product-image-container">
                                                                        @if($product->featured_image)
                                                                            <img src="{{ Storage::url($product->featured_image) }}"
                                                                                 alt="{{ $product->product_name ?? $product->title }}"
                                                                                 class="img-fluid">
                                                                        @else
                                                                            <img src="{{ asset('homepage/file/assets/img/brands/' . $brandData['image']) }}"
                                                                                 alt="{{ $product->product_name ?? $product->title }}"
                                                                                 class="img-fluid">
                                                                        @endif
                                                                    </div>
                                                                    <div class="product-info">
                                                                        <small class="text-primary-custom fw-bold d-block mb-1">
                                                                            {{ $product->product_type ?? 'PRODUCT' }}
                                                                        </small>
                                                                        <h6 class="product-title mb-2">
                                                                            {{ $product->product_name ?? $product->title }}
                                                                        </h6>
                                                                        <p class="product-description small text-muted mb-3">
                                                                            {{ Str::limit(strip_tags($product->content), 80) }}
                                                                        </p>
                                                                        <div class="d-flex gap-2">
                                                                            <button class="btn btn-primary btn-sm flex-grow-1 view-details">Details</button>
                                                                            <button class="btn btn-outline-primary btn-sm add-to-quote"
                                                                                    title="Add to Quote"
                                                                                    data-product="{{ $product->product_name ?? $product->title }}">
                                                                                <i class="fas fa-file-alt"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                        <h5>No products found for {{ $brandName }}</h5>
                                        <p class="text-muted">Products will appear here once added by admin.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @php $brandIndex++; @endphp
        @endif
    @endforeach

    <!-- Product Details Modal -->
    <div class="modal fade" id="productDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="productModalBody">
                    <!-- Product details loaded via JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
        <div id="quoteToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Quote Added</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Bootstrap Toast
        const quoteToast = new bootstrap.Toast(document.getElementById('quoteToast'));

        // 1. Main Page Filtering
        const mainCategoryButtons = document.querySelectorAll('.features .btn-outline-primary[data-category]');
        const brandCards = document.querySelectorAll('.brand-card');
        const mainSearch = document.getElementById('mainSearch');

        // Category filtering on main page
        mainCategoryButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Update active state
                mainCategoryButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const category = this.dataset.category;
                filterBrands(category);
            });
        });

        function filterBrands(category) {
            // This would filter brands based on their product categories
            // For now, we'll just show all since we don't have brand-level category data
            brandCards.forEach(card => {
                if (category === 'all') {
                    card.style.display = '';
                } else {
                    // In a real implementation, you would check if brand has products in this category
                    card.style.display = '';
                }
            });
        }

        // Main page search
        if (mainSearch) {
            mainSearch.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                brandCards.forEach(card => {
                    const img = card.querySelector('img');
                    if (img) {
                        const altText = img.alt.toLowerCase();
                        if (altText.includes(searchTerm)) {
                            card.style.display = '';
                        } else {
                            card.style.display = 'none';
                        }
                    }
                });
            });
        }

        // 2. Modal Functionality
        document.querySelectorAll('.portfolio-modal').forEach(modal => {
            const modalId = modal.id;
            const modalSearch = modal.querySelector('.modal-search[data-modal="' + modalId + '"]');
            const searchBtn = modal.querySelector('.search-btn[data-modal="' + modalId + '"]');
            const navButtons = modal.querySelectorAll('.main-nav-btn, .accessories-btn');
            const productItems = modal.querySelectorAll('.product-item');
            const categorySections = modal.querySelectorAll('.category-section');

            // Get brand name from modal title
            const modalTitle = modal.querySelector('.modal-title');
            const brandName = modalTitle ? modalTitle.textContent.trim() : '';

            // Function to check if there are any visible products
            function checkAndShowNoProductsMessage() {
                const productsContainer = modal.querySelector('.products-container');
                const visibleProducts = modal.querySelectorAll('.product-item:not(.hidden)');

                // Check if no products message already exists
                let noProductsDiv = productsContainer.querySelector('.no-products-message');

                if (visibleProducts.length === 0) {
                    // Show no products message
                    if (!noProductsDiv) {
                        noProductsDiv = document.createElement('div');
                        noProductsDiv.className = 'text-center py-5 no-products-message';
                        noProductsDiv.innerHTML = `
                         <div class="divider p-2">
                                                        <h4 class="mb-2">${brandName}</h4>
                                                        <hr class="mb-3">
                                                    </div>
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h5>No products found </h5>
                              <p class="text-muted"></p>
                        `;
                        productsContainer.appendChild(noProductsDiv);
                    }
                } else {
                    // Remove no products message if it exists
                    if (noProductsDiv) {
                        noProductsDiv.remove();
                    }
                }
            }

            // Modal search functionality - includes tags search
            if (modalSearch) {
                modalSearch.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();

                    productItems.forEach(item => {
                        const name = item.dataset.name ? item.dataset.name.toLowerCase() : '';
                        const description = item.dataset.description ? item.dataset.description.toLowerCase() : '';
                        const tags = item.dataset.tags ? item.dataset.tags.toLowerCase() : '';

                        if (name.includes(searchTerm) || description.includes(searchTerm) || tags.includes(searchTerm)) {
                            item.classList.remove('hidden');
                        } else {
                            item.classList.add('hidden');
                        }
                    });

                    // Show/hide category sections based on visible products
                    categorySections.forEach(section => {
                        const itemsInSection = section.querySelectorAll('.product-item');
                        const visibleItems = Array.from(itemsInSection).filter(item =>
                            item.classList.contains('hidden') === false
                        );
                        section.style.display = visibleItems.length > 0 ? 'block' : 'none';
                    });

                    // Check and show no products message
                    checkAndShowNoProductsMessage();
                });

                // Search button click
                if (searchBtn) {
                    searchBtn.addEventListener('click', function() {
                        modalSearch.focus();
                    });
                }
            }

            // Modal category filtering
            navButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Skip if it's a collapse toggle button
                    if (this.hasAttribute('data-bs-toggle') && this.getAttribute('data-bs-toggle') === 'collapse') {
                        return;
                    }

                    // Update active state
                    modal.querySelectorAll('.main-nav-btn.active, .accessories-btn.active').forEach(btn => {
                        btn.classList.remove('active', 'bg-light', 'text-dark', 'bg-secondary', 'text-white');
                    });

                    // Add active class
                    if (this.classList.contains('accessories-btn')) {
                        this.classList.add('active', 'bg-secondary', 'text-white');
                    } else {
                        this.classList.add('active', 'bg-light', 'text-dark');
                    }

                    const category = this.dataset.category;
                    filterModalProducts(modalId, category);
                });
            });

            function filterModalProducts(modalId, category) {
                const allCategory = category === 'all';

                categorySections.forEach(section => {
                    if (allCategory || section.dataset.category === category) {
                        section.style.display = 'block';
                        section.querySelectorAll('.product-item').forEach(item => {
                            item.classList.remove('hidden');
                        });
                    } else {
                        section.style.display = 'none';
                        section.querySelectorAll('.product-item').forEach(item => {
                            item.classList.add('hidden');
                        });
                    }
                });

                // Check and show no products message after filtering
                checkAndShowNoProductsMessage();
            }

            // Initial check for no products (if all are hidden initially)
            checkAndShowNoProductsMessage();
        });

        // 3. Add to Quote functionality
        document.querySelectorAll('.add-to-quote').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const productName = this.dataset.product || 'Product';

                // Show toast notification
                document.getElementById('toastMessage').textContent =
                    `"${productName}" has been added to your quote list.`;
                quoteToast.show();

                // Store in localStorage
                let quotes = JSON.parse(localStorage.getItem('fireProtectionQuotes') || '[]');
                quotes.push({
                    name: productName,
                    date: new Date().toISOString(),
                    id: Date.now()
                });
                localStorage.setItem('fireProtectionQuotes', JSON.stringify(quotes));
            });
        });

        // 4. View Details functionality
        document.querySelectorAll('.view-details').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                // Get product info from the card
                const card = this.closest('.product-modal-card');
                const title = card.querySelector('.product-title')?.textContent || 'Product Details';
                const description = card.querySelector('.product-description')?.textContent || 'No description available.';
                const image = card.querySelector('img')?.src || '';

                // Create modal HTML
                const modalHTML = `
                    <div class="modal fade" id="productDetailsModal" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">${title}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <img src="${image}" class="img-fluid rounded" alt="${title}">
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Product Description</h6>
                                            <p>${description}</p>
                                            <div class="mt-4">
                                                <button class="btn btn-primary add-to-quote-from-details" data-product="${title}">
                                                    <i class="fas fa-file-alt me-2"></i>Add to Quote
                                                </button>
                                                <button class="btn btn-outline-secondary ms-2" data-bs-dismiss="modal">
                                                    Close
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                // Remove existing modal if any
                const existingModal = document.getElementById('productDetailsModal');
                if (existingModal) {
                    existingModal.remove();
                }

                // Add modal to DOM
                document.body.insertAdjacentHTML('beforeend', modalHTML);

                // Initialize and show modal
                const productModal = new bootstrap.Modal(document.getElementById('productDetailsModal'));
                productModal.show();

                // Add event listener for the new Add to Quote button
                document.querySelector('.add-to-quote-from-details')?.addEventListener('click', function() {
                    const productName = this.dataset.product;
                    document.getElementById('toastMessage').textContent =
                        `"${productName}" has been added to your quote list.`;
                    quoteToast.show();

                    // Store in localStorage
                    let quotes = JSON.parse(localStorage.getItem('fireProtectionQuotes') || '[]');
                    quotes.push({
                        name: productName,
                        date: new Date().toISOString(),
                        id: Date.now()
                    });
                    localStorage.setItem('fireProtectionQuotes', JSON.stringify(quotes));

                    productModal.hide();
                });
            });
        });

        // 5. Auto-close other collapsible menus when one opens
        document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(button => {
            button.addEventListener('click', function() {
                const target = this.dataset.bsTarget;

                // Close other collapsibles in the same modal
                const modal = this.closest('.modal');
                if (modal) {
                    modal.querySelectorAll('[data-bs-toggle="collapse"]').forEach(otherButton => {
                        if (otherButton !== this && otherButton.getAttribute('aria-expanded') === 'true') {
                            otherButton.click();
                        }
                    });
                }
            });
        });
    });

    // Helper function to get all quotes
    function getQuotes() {
        return JSON.parse(localStorage.getItem('fireProtectionQuotes') || '[]');
    }

    // Helper function to clear quotes
    function clearQuotes() {
        localStorage.removeItem('fireProtectionQuotes');
    }
</script>

@endsection
