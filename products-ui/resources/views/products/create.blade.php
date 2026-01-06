@extends('layouts.app')

@section('title', 'Add Product')

@section("content")
    <nav class="mb-6 flex items-center text-sm text-gray-500 dark:text-gray-400">
        <a class="hover:text-primary transition-colors" href="#">Products</a>
        <span class="mx-2">/</span>
        <span class="font-medium text-[#130e1b] dark:text-white">Add New Product</span>
    </nav>
    <div class="mb-8">
        <h1 class="text-3xl font-black tracking-tight text-[#130e1b] dark:text-white">Add New Product</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">Enter the essential details for the new product.</p>
    </div>
    <div class="rounded-xl bg-surface-light dark:bg-surface-dark p-8 shadow-sm border border-gray-100 dark:border-gray-800">
        <form class="space-y-6">
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Product Name</label>
                <input class="w-full rounded-lg border-gray-200 bg-background-light dark:bg-background-dark dark:border-gray-700 py-3 px-4 text-sm focus:border-primary focus:ring-primary text-[#130e1b] dark:text-white placeholder-gray-400 transition-shadow" placeholder="e.g. Ergonomic Office Chair" type="text"/>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Description</label>
                <textarea class="w-full rounded-lg border-gray-200 bg-background-light dark:bg-background-dark dark:border-gray-700 py-3 px-4 text-sm focus:border-primary focus:ring-primary text-[#130e1b] dark:text-white placeholder-gray-400 min-h-[140px] transition-shadow" placeholder="Enter a description of the product..."></textarea>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Product Category</label>
                    <select class="w-full rounded-lg border-gray-200 bg-background-light dark:bg-background-dark dark:border-gray-700 py-3 px-4 text-sm focus:border-primary focus:ring-primary text-[#130e1b] dark:text-white transition-shadow">
                        <option disabled="" selected="" value="">Select a category</option>
                        <option value="electronics">Electronics</option>
                        <option value="office">Office Supplies</option>
                        <option value="furniture">Furniture</option>
                        <option value="clothing">Clothing</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Image URL</label>
                    <input class="w-full rounded-lg border-gray-200 bg-background-light dark:bg-background-dark dark:border-gray-700 py-3 px-4 text-sm focus:border-primary focus:ring-primary text-[#130e1b] dark:text-white placeholder-gray-400 transition-shadow" placeholder="https://example.com/image.jpg" type="url"/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Price</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500">₹</span>
                        <input class="w-full rounded-lg border-gray-200 bg-background-light dark:bg-background-dark dark:border-gray-700 py-3 pl-8 pr-4 text-sm focus:border-primary focus:ring-primary text-[#130e1b] dark:text-white placeholder-gray-400 transition-shadow" placeholder="0.00" type="number"/>
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Quantity</label>
                    <input class="w-full rounded-lg border-gray-200 bg-background-light dark:bg-background-dark dark:border-gray-700 py-3 px-4 text-sm focus:border-primary focus:ring-primary text-[#130e1b] dark:text-white placeholder-gray-400 transition-shadow" placeholder="0" type="number"/>
                </div>
            </div>

            <div class="rounded-lg border border-gray-100 bg-background-light/50 p-4 dark:border-gray-700 dark:bg-background-dark/30">
                <div class="flex items-center justify-between">
                    <div class="flex flex-col">
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Is Active</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Make this product visible to customers immediately.</span>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input checked="" class="peer sr-only" type="checkbox" value=""/>
                        <div class="peer h-6 w-11 rounded-full bg-gray-200 after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:bg-gray-700 dark:border-gray-600 peer-checked:bg-primary peer-checked:after:translate-x-full peer-checked:after:border-white"></div>
                    </label>
                </div>
            </div>

            <div class="mt-10 flex items-center justify-end gap-4 border-t border-gray-100 dark:border-gray-700 pt-8">
                <button class="rounded-lg border border-gray-200 dark:border-gray-700 bg-surface-light dark:bg-surface-dark px-6 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-200 transition-colors hover:bg-gray-50 dark:hover:bg-gray-800" type="button">
                    Cancel
                </button>
                <button class="rounded-lg bg-primary px-8 py-2.5 text-sm font-bold text-white shadow-lg shadow-primary/30 transition-all hover:bg-primary/90 hover:shadow-primary/50 active:scale-95" type="submit">
                    Save
                </button>
            </div>
        </form>
    </div>
@endsection
