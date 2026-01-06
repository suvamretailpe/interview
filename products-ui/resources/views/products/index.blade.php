@extends('layouts.app')

@section('title', 'Product Management')

@section("content")
    <!-- Page Heading & Actions -->
    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-[#130e1b] dark:text-white">Products</h1>
            <p class="mt-1 text-gray-500 dark:text-gray-400">Manage your product inventory and catalog details.</p>
        </div>
        <button
            class="group relative flex items-center justify-center gap-2 overflow-hidden rounded-lg bg-primary px-6 py-3 text-white shadow-lg shadow-primary/30 transition-all hover:bg-primary/90 hover:shadow-primary/50 active:scale-95">
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span class="font-bold text-sm tracking-wide">Add New Product</span>
        </button>
    </div>

    <!-- Filters & Sorting -->
    {{-- <div class="mb-8 grid grid-cols-1 gap-4 rounded-xl bg-surface-light dark:bg-surface-dark p-4 shadow-sm border border-gray-100 dark:border-gray-800 md:grid-cols-4 md:items-end">
        <div class="md:col-span-2">
            <label
                class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Search</label>
            <div class="relative">
                <input
                    class="w-full rounded-lg border-gray-200 bg-background-light dark:bg-background-dark dark:border-gray-700 py-2.5 px-4 text-sm focus:border-primary focus:ring-primary"
                    placeholder="Quick find by name or tag..." type="text"/>
            </div>
        </div>
        <div>
            <label
                class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Category</label>
            <select
                class="w-full rounded-lg border-gray-200 bg-background-light dark:bg-background-dark dark:border-gray-700 py-2.5 px-4 text-sm focus:border-primary focus:ring-primary text-[#130e1b] dark:text-white">
                <option>All Categories</option>
                <option>Furniture</option>
                <option>Electronics</option>
                <option>Accessories</option>
                <option>Office</option>
            </select>
        </div>
        <div>
            <label
                class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Sort
                By</label>
            <select
                class="w-full rounded-lg border-gray-200 bg-background-light dark:bg-background-dark dark:border-gray-700 py-2.5 px-4 text-sm focus:border-primary focus:ring-primary text-[#130e1b] dark:text-white">
                <option>Newest Added</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
                <option>Name: A-Z</option>
            </select>
        </div>
    </div> --}}

    <!-- Product Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <!-- Product Card 1 -->
        <article class="product-card group relative flex flex-col overflow-hidden rounded-xl bg-surface-light dark:bg-surface-dark shadow-sm border border-gray-100 dark:border-gray-800 transition-all hover:-translate-y-1 hover:shadow-lg dark:hover:shadow-black/40">
            <div class="relative aspect-[4/3] w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="Modern ergonomic grey office chair on white background" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC1d2ylFODpYgOLJrSn7UI8zZviA9FzRejh7gUnVlIiJr4Yv8Wtd6luCEG4UqqNVXpBECuunY7W5rHamIB2P2nXQCGjy14aLN1zVfrLRVL-mb1GlAO7D8_14GbFAGHBHsA8TpiviJHLsiC_m65hb1_TnLDoSXx1jF6y03bCS6X00X7cxQoHl6GBQxHE7UHELWcztDTRkd5s2DLrQBDFPNh7l4rd_RWNnqTABz2miqloBo2epOSEuHSNFSqQeUzuCqy97oxqhfiPTVs_");'></div>
{{--                <div class="absolute right-3 top-3 rounded-full bg-white/90 px-2 py-1 text-xs font-bold text-primary shadow-sm backdrop-blur-sm dark:bg-black/70 dark:text-primary">--}}
{{--                    In Stock--}}
{{--                </div>--}}
            </div>
            <div class="flex flex-1 flex-col p-5">
                <div class="mb-2 flex items-start justify-between">
                    <span class="inline-block rounded-md bg-primary/10 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-primary">Furniture</span>
                    <span class="product-price text-lg font-bold text-[#130e1b] dark:text-white">₹299.00</span>
                </div>
                <h3 class="product-name mb-2 text-lg font-bold leading-tight text-[#130e1b] dark:text-white">
                    Ergonomic Office Chair
                </h3>
                <p class="mb-4 flex-1 text-sm leading-relaxed text-gray-500 dark:text-gray-400 line-clamp-2">
                    Adjustable lumbar support with breathable mesh back and padded armrests for all-day comfort.
                </p>
                <div class="mt-auto grid grid-cols-2 gap-3 border-t border-gray-100 dark:border-gray-800 pt-4">
                    <button class="flex items-center justify-center gap-2 rounded-lg bg-background-light dark:bg-background-dark py-2 text-sm font-semibold text-[#130e1b] dark:text-white transition-colors hover:bg-gray-200 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit
                    </button>
                    <button class="delete-btn flex items-center justify-center gap-2 rounded-lg border border-transparent py-2 text-sm font-semibold text-red-500 hover:border-red-100 hover:bg-red-50 dark:hover:bg-red-900/20 dark:hover:border-red-900/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                        Delete
                    </button>
                </div>
            </div>
        </article>

        <!-- Product Card 2 -->
        <article class="product-card group relative flex flex-col overflow-hidden rounded-xl bg-surface-light dark:bg-surface-dark shadow-sm border border-gray-100 dark:border-gray-800 transition-all hover:-translate-y-1 hover:shadow-lg dark:hover:shadow-black/40">
            <div class="relative aspect-[4/3] w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="Minimalist wooden desk lamp with warm light" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCPCtaKWnWO3fLc0-bNM9DLHU6jtyaeuJ3me_OjIyiGwnML2Af5qavB7Q-P5Cv6gwwZPQmrX71KZZ5X3mX2kcVbw3SBbpNXM7qRIRzp7HitT32aCM2HvRez4gucGlK1LRY7l86Sj8mRbW5iMhfSvnNY8_gvdeEB9hwhsnv7XVrrifVegoWNcNH_PZevU-n5egP4cJY3ZZNMxaT1AVohywpsZJ_pa83AJoF2Bd7pmQDSXbjnyRe4FeM6an6axAziOSyXxDqqYtS0yjSP");'></div>
{{--                <div class="absolute right-3 top-3 rounded-full bg-red-100 px-2 py-1 text-xs font-bold text-red-600 shadow-sm dark:bg-red-900/70 dark:text-red-200">--}}
{{--                    Low Stock--}}
{{--                </div>--}}
            </div>
            <div class="flex flex-1 flex-col p-5">
                <div class="mb-2 flex items-start justify-between">
                            <span
                                class="inline-block rounded-md bg-primary/10 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-primary">Lighting</span>
                    <span class="product-price text-lg font-bold text-[#130e1b] dark:text-white">₹89.50</span>
                </div>
                <h3 class="product-name mb-2 text-lg font-bold leading-tight text-[#130e1b] dark:text-white">
                    Nordic Desk Lamp
                </h3>
                <p class="mb-4 flex-1 text-sm leading-relaxed text-gray-500 dark:text-gray-400 line-clamp-2">
                    Minimalist wooden base with adjustable arm and warm LED lighting suitable for reading.
                </p>
                <div class="mt-auto grid grid-cols-2 gap-3 border-t border-gray-100 dark:border-gray-800 pt-4">
                    <button class="flex items-center justify-center gap-2 rounded-lg bg-background-light dark:bg-background-dark py-2 text-sm font-semibold text-[#130e1b] dark:text-white transition-colors hover:bg-gray-200 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit
                    </button>
                    <button class="delete-btn flex items-center justify-center gap-2 rounded-lg border border-transparent py-2 text-sm font-semibold text-red-500 hover:border-red-100 hover:bg-red-50 dark:hover:bg-red-900/20 dark:hover:border-red-900/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                        Delete
                    </button>
                </div>
            </div>
        </article>

        <!-- Product Card 3 -->
        <article class="product-card group relative flex flex-col overflow-hidden rounded-xl bg-surface-light dark:bg-surface-dark shadow-sm border border-gray-100 dark:border-gray-800 transition-all hover:-translate-y-1 hover:shadow-lg dark:hover:shadow-black/40">
            <div class="relative aspect-[4/3] w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="Sleek silver noise cancelling headphones on stand" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD-2Hbks9ra64UVQ398-zSGt7AaQ9tOxH0JyGAxM5LaKK-0X7_y4sFrx5bAOo6ugodK7UvJyehFywkuHoN9TDVuGUMbEE-0zGTGRR9gSU-dnNyIY6CFSJg3zkYmLaqyf7d-joE_AJpWPH46dUiz51xQrFlcLG1pfMNLFXoKieZ7Heb585EGzEFW1L-Fxh74E-QAeuogkJucvt9XIKnXYR_HRSLbeCAkpApj76AssfYlq7QHvwnLm9QXF0d7FMAkD972__69FhflFl4X");'></div>
            </div>
            <div class="flex flex-1 flex-col p-5">
                <div class="mb-2 flex items-start justify-between">
                    <span class="inline-block rounded-md bg-primary/10 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-primary">Electronics</span>
                    <span class="product-price text-lg font-bold text-[#130e1b] dark:text-white">₹199.99</span>
                </div>
                <h3 class="product-name mb-2 text-lg font-bold leading-tight text-[#130e1b] dark:text-white">
                    Studio Headphones Pro
                </h3>
                <p class="mb-4 flex-1 text-sm leading-relaxed text-gray-500 dark:text-gray-400 line-clamp-2">
                    High-fidelity active noise cancelling headphones with 30-hour battery life.
                </p>
                <div class="mt-auto grid grid-cols-2 gap-3 border-t border-gray-100 dark:border-gray-800 pt-4">
                    <button class="flex items-center justify-center gap-2 rounded-lg bg-background-light dark:bg-background-dark py-2 text-sm font-semibold text-[#130e1b] dark:text-white transition-colors hover:bg-gray-200 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit
                    </button>
                    <button class="delete-btn flex items-center justify-center gap-2 rounded-lg border border-transparent py-2 text-sm font-semibold text-red-500 hover:border-red-100 hover:bg-red-50 dark:hover:bg-red-900/20 dark:hover:border-red-900/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                        Delete
                    </button>
                </div>
            </div>
        </article>

        <!-- Product Card 4 -->
        <article class="product-card group relative flex flex-col overflow-hidden rounded-xl bg-surface-light dark:bg-surface-dark shadow-sm border border-gray-100 dark:border-gray-800 transition-all hover:-translate-y-1 hover:shadow-lg dark:hover:shadow-black/40">
            <div class="relative aspect-[4/3] w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="Mechanical keyboard with RGB lighting on desk" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAtaLlUjurY6-mUXf2RKXp2RWvgplzTP2rECkMjgAGWC7gU-qh7V9opaVH4LAHDYdRg6aiCAwF2__1mq4CZrye5A21OoYwo_cFOQv25N0iO3ydqqrJWkPNZhbJMofjdrubLaRahaUn2zJolFU3PSsef8pCSGf3xF1A4uWxCRF_vbPi4wHyAyIagbX1tNMUbeMEjkOBUkr6oqQrqHc9nUoRQmEGUTd-yhcfQo15bp4wGVkGW_GMvLgmIGl2SILtsxWXziJa2u0LZ0Xuy");'></div>
            </div>
            <div class="flex flex-1 flex-col p-5">
                <div class="mb-2 flex items-start justify-between">
                    <span class="inline-block rounded-md bg-primary/10 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-primary">Electronics</span>
                    <span class="product-price text-lg font-bold text-[#130e1b] dark:text-white">₹149.00</span>
                </div>
                <h3 class="product-name mb-2 text-lg font-bold leading-tight text-[#130e1b] dark:text-white">
                    Mechanical Keyboard
                </h3>
                <p class="mb-4 flex-1 text-sm leading-relaxed text-gray-500 dark:text-gray-400 line-clamp-2">
                    RGB backlit mechanical keyboard with hot-swappable switches and aluminum frame.
                </p>
                <div class="mt-auto grid grid-cols-2 gap-3 border-t border-gray-100 dark:border-gray-800 pt-4">
                    <button class="flex items-center justify-center gap-2 rounded-lg bg-background-light dark:bg-background-dark py-2 text-sm font-semibold text-[#130e1b] dark:text-white transition-colors hover:bg-gray-200 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit
                    </button>
                    <button class="delete-btn flex items-center justify-center gap-2 rounded-lg border border-transparent py-2 text-sm font-semibold text-red-500 hover:border-red-100 hover:bg-red-50 dark:hover:bg-red-900/20 dark:hover:border-red-900/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                        Delete
                    </button>
                </div>
            </div>
        </article>

        <!-- Product Card 5 -->
        <article class="product-card group relative flex flex-col overflow-hidden rounded-xl bg-surface-light dark:bg-surface-dark shadow-sm border border-gray-100 dark:border-gray-800 transition-all hover:-translate-y-1 hover:shadow-lg dark:hover:shadow-black/40">
            <div class="relative aspect-[4/3] w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                <div
                    class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                    data-alt="Abstract ceramic vase set on wooden table"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCt3XPqgOMC0Olg85BPVJ7x3RKMwKkFwP_EGRUf33v4k6PHtqOIHGI54O5Ko-OngdvVZKlkANkFE_kcgnr6Z59DEdNh4xxq7AJTCGq_tudG0iBErFgSVQgs0DMuh3X1N34I0a_7H0GxrjTmsvD4MRQQFsangh5oEyiKPgMJr1RwH3dGM6bSHQO_9An_7zhIq-VjUS5azZ1JKWk_OPZkHmPr5oKwkdg0yGUXP4CAGiRmQHSkZaaoNIZzagN9z5i9zpr0xZW6MrJdjogT");'></div>
{{--                <div class="absolute right-3 top-3 rounded-full bg-yellow-100 px-2 py-1 text-xs font-bold text-yellow-700 shadow-sm dark:bg-yellow-900/70 dark:text-yellow-200">--}}
{{--                    Sale--}}
{{--                </div>--}}
            </div>
            <div class="flex flex-1 flex-col p-5">
                <div class="mb-2 flex items-start justify-between">
                    <span class="inline-block rounded-md bg-primary/10 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-primary">Home Decor</span>
{{--                    <div class="flex flex-col items-end">--}}
{{--                        <span class="text-xs text-gray-400 line-through">₹65.00</span>--}}
{{--                        <span class="text-lg font-bold text-[#130e1b] dark:text-white">₹45.00</span>--}}
{{--                    </div>--}}
                    <span class="product-price text-lg font-bold text-[#130e1b] dark:text-white">₹45.00</span>
                </div>
                <h3 class="product-name mb-2 text-lg font-bold leading-tight text-[#130e1b] dark:text-white">
                    Ceramic Vase Set
                </h3>
                <p class="mb-4 flex-1 text-sm leading-relaxed text-gray-500 dark:text-gray-400 line-clamp-2">
                    Set of 3 handcrafted ceramic vases with matte finish.</p>
                <div class="mt-auto grid grid-cols-2 gap-3 border-t border-gray-100 dark:border-gray-800 pt-4">
                    <button class="flex items-center justify-center gap-2 rounded-lg bg-background-light dark:bg-background-dark py-2 text-sm font-semibold text-[#130e1b] dark:text-white transition-colors hover:bg-gray-200 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit
                    </button>
                    <button class="delete-btn flex items-center justify-center gap-2 rounded-lg border border-transparent py-2 text-sm font-semibold text-red-500 hover:border-red-100 hover:bg-red-50 dark:hover:bg-red-900/20 dark:hover:border-red-900/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                        Delete
                    </button>
                </div>
            </div>
        </article>

        <!-- Product Card 6 -->
        <article class="product-card group relative flex flex-col overflow-hidden rounded-xl bg-surface-light dark:bg-surface-dark shadow-sm border border-gray-100 dark:border-gray-800 transition-all hover:-translate-y-1 hover:shadow-lg dark:hover:shadow-black/40">
            <div class="relative aspect-[4/3] w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                <div
                    class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                    data-alt="Smart watch on wrist showing health metrics"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAqxMMIGmTaPtQ6j2Ge1pCErhrqqDmQ-uDgz4kOSOxfB3rFjJs67UhPCkQ7Ld2ezuhuRBunWGblLTrj8sXLXhAweqhL0hWOX3590zrgRFpk1pP6YoVzQFXaZ11AszqRteNIYc3SyoGP894ukRNiq_U1QJN5geZ3Ea4WLh6lJmn0oFAv7kBMSDR3kKOeyrBriQNFLRvipH7pGKJCTSBTG_-WB9cYBrgk_3xIK6x_YajS9FnTMmauISBFx3uMlumKDkwVjN6GEclGlrPS");'></div>
            </div>
            <div class="flex flex-1 flex-col p-5">
                <div class="mb-2 flex items-start justify-between">
                    <span class="inline-block rounded-md bg-primary/10 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-primary">Wearables</span>
                    <span class="product-price text-lg font-bold text-[#130e1b] dark:text-white">₹349.00</span>
                </div>
                <h3 class="product-name mb-2 text-lg font-bold leading-tight text-[#130e1b] dark:text-white">
                    Smart Watch Series 5
                </h3>
                <p class="mb-4 flex-1 text-sm leading-relaxed text-gray-500 dark:text-gray-400 line-clamp-2">
                    Advanced fitness tracking, ECG app, and always-on Retina display.
                </p>
                <div class="mt-auto grid grid-cols-2 gap-3 border-t border-gray-100 dark:border-gray-800 pt-4">
                    <button class="flex items-center justify-center gap-2 rounded-lg bg-background-light dark:bg-background-dark py-2 text-sm font-semibold text-[#130e1b] dark:text-white transition-colors hover:bg-gray-200 dark:hover:bg-gray-700">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit
                    </button>
                    <button class="delete-btn flex items-center justify-center gap-2 rounded-lg border border-transparent py-2 text-sm font-semibold text-red-500 hover:border-red-100 hover:bg-red-50 dark:hover:bg-red-900/20 dark:hover:border-red-900/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                        Delete
                    </button>
                </div>
            </div>
        </article>
    </div>

    <!-- Pagination -->
    <div class="mt-12 flex items-center justify-center gap-2">
        <button
            class="flex size-10 items-center justify-center rounded-lg bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-700 text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-800 disabled:opacity-50">
            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
        </button>
        <button
            class="flex size-10 items-center justify-center rounded-lg bg-primary text-white font-bold text-sm shadow-md shadow-primary/30">
            1
        </button>
        <button
            class="flex size-10 items-center justify-center rounded-lg bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 font-medium text-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
            2
        </button>
        <button
            class="flex size-10 items-center justify-center rounded-lg bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 font-medium text-sm hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
            3
        </button>
        <span class="text-gray-400">...</span>
        <button
            class="flex size-10 items-center justify-center rounded-lg bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-700 text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
        </button>
    </div>
@endsection

<div id="deleteModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6" aria-modal="false" role="dialog">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-[2px] transition-opacity"></div>
    <div class="relative w-full max-w-md transform overflow-hidden rounded-xl bg-surface-light dark:bg-surface-dark shadow-2xl transition-all border border-gray-100 dark:border-gray-700 scale-100 opacity-100">
        <button class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 focus:outline-none" aria-label="Close Delete Modal" data-close-modal>
            <span class="material-symbols-outlined">close</span>
        </button>
        <div class="p-6 pt-8">
            <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-red-50 dark:bg-red-900/20 mb-5 ring-1 ring-red-100 dark:ring-red-900/40">
                <span class="material-symbols-outlined text-red-600 dark:text-red-400 text-3xl">delete_forever</span>
            </div>
            <div class="text-center">
                <h3 class="text-xl font-bold text-[#130e1b] dark:text-white mb-2">Delete Product?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                    Are you sure you want to permanently delete this item from your catalog?
                </p>
                <div class="my-5 flex items-center gap-3 rounded-lg border border-gray-100 dark:border-gray-700 bg-background-light dark:bg-background-dark p-3 text-left">
                    <div class="modal-product-image h-14 w-14 rounded-md bg-cover bg-center shrink-0 border border-gray-200 dark:border-gray-600" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC1d2ylFODpYgOLJrSn7UI8zZviA9FzRejh7gUnVlIiJr4Yv8Wtd6luCEG4UqqNVXpBECuunY7W5rHamIB2P2nXQCGjy14aLN1zVfrLRVL-mb1GlAO7D8_14GbFAGHBHsA8TpiviJHLsiC_m65hb1_TnLDoSXx1jF6y03bCS6X00X7cxQoHl6GBQxHE7UHELWcztDTRkd5s2DLrQBDFPNh7l4rd_RWNnqTABz2miqloBo2epOSEuHSNFSqQeUzuCqy97oxqhfiPTVs_");'></div>
                    <div class="flex-1 min-w-0">
                        <p class="modal-product-name font-bold text-sm text-[#130e1b] dark:text-white truncate">Ergonomic Office Chair</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="modal-product-category inline-flex items-center rounded-md bg-gray-200 dark:bg-gray-700 px-1.5 py-0.5 text-[10px] font-medium text-gray-700 dark:text-gray-300">Furniture</span>
{{--                            <span class="text-xs text-gray-500 dark:text-gray-400 truncate">SKU: FUR-2024-001</span>--}}
                        </div>
                    </div>
                    <div class="modal-product-price text-sm font-bold text-[#130e1b] dark:text-white pl-2">
                        $299
                    </div>
                </div>
                <div class="flex items-start gap-2 rounded-lg bg-red-50 dark:bg-red-900/10 p-3 text-left border border-red-100 dark:border-red-900/30">
                    <span class="material-symbols-outlined text-red-600 dark:text-red-400 text-lg shrink-0 mt-0.5">warning</span>
                    <p class="text-xs text-red-700 dark:text-red-300">
                        This action <span class="font-bold">cannot be undone</span>. All sales history and inventory data associated with this product will be lost.
                    </p>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 border-t border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-black/20 p-4">
            <button class="flex w-full items-center justify-center rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-transparent px-4 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-200 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-gray-900 dark:hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-200 transition-all" data-close-modal>
                Cancel
            </button>
            <button class="flex w-full items-center justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all">
                Confirm Delete
            </button>
        </div>
    </div>
</div>

@push("scripts")
    <script>
        // // Delete Modal Logic
        // const deleteModal = document.getElementById('deleteModal');
        // const deleteButtons = document.querySelectorAll('button:has(.material-symbols-outlined:text("delete"))');
        // const closeModalButton = deleteModal.querySelector('button.absolute.right-4.top-4');
        // const cancelButton = deleteModal.querySelector('button:has-text("Cancel")');
        //
        // deleteButtons.forEach(button => {
        //     button.addEventListener('click', () => {
        //         deleteModal.setAttribute('aria-modal', 'true');
        //         deleteModal.classList.remove('pointer-events-none', 'opacity-0', 'scale-95');
        //     });
        // });
        //
        // const closeModal = () => {
        //     deleteModal.setAttribute('aria-modal', 'false');
        //     deleteModal.classList.add('pointer-events-none', 'opacity-0', 'scale-95');
        // };
        //
        // closeModalButton.addEventListener('click', closeModal);
        // cancelButton.addEventListener('click', closeModal);


        const modal = document.getElementById('deleteModal');

        const deleteButtons = document.querySelectorAll('.delete-btn');
        const closeButtons = modal.querySelectorAll('[data-close-modal]');

        const modalName = modal.querySelector('.modal-product-name');
        const modalPrice = modal.querySelector('.modal-product-price');
        const modalImage = modal.querySelector('.modal-product-image');
        const modalCategory = modal.querySelector('.modal-product-category');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                const card = button.closest('.product-card');

                const name = card.querySelector('.product-name').innerText;
                const price = card.querySelector('.product-price').innerText;
                const imageUrl = card.querySelector('div[style*="background-image"]').style.backgroundImage.slice(5, -2);
                const category = card.querySelector('span').innerText;

                modalName.innerText = name;
                modalPrice.innerText = price;
                modalImage.style.backgroundImage = `url("${imageUrl}")`;
                modalCategory.innerText = category;


                openModal();
            });
        });

        closeButtons.forEach(btn => {
            btn.addEventListener('click', closeModal);
        });

        modal.addEventListener('click', e => {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeModal();
        });

        function openModal() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endpush
