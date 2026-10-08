<div x-data="adminOmniSearch()" 
     x-init="init()"
     @keydown.window.prevent.ctrl.k="openModal()"
     @keydown.window.prevent.meta.k="openModal()"
     @keydown.window.escape="closeModal()"
     x-cloak>

    <!-- Backdrop & Modal -->
    <div x-show="isOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm p-4 sm:p-6 md:p-20 flex justify-center items-start">

        <div @click.away="closeModal()"
             x-show="isOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden mt-6 sm:mt-12">

            <!-- Search Input Bar -->
            <div class="relative border-b border-slate-200 bg-white px-4 py-3 sm:px-6 flex items-center gap-3">
                <i class="fas fa-search text-slate-400 text-lg"></i>
                <input x-ref="searchInput" 
                       x-model="searchQuery" 
                       @input.debounce.250ms="performSearch()"
                       type="text" 
                       placeholder="Omni-search properties, colonies, users, brokers, staff, txns..." 
                       class="w-full border-0 bg-transparent text-slate-800 placeholder:text-slate-400 text-sm sm:text-base focus:ring-0 focus:outline-none font-medium">
                
                <span x-show="loading" class="animate-spin text-indigo-600 text-sm">
                    <i class="fas fa-circle-notch"></i>
                </span>

                <button @click="closeModal()" class="px-2 py-1 text-xs font-semibold text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-100 transition">
                    <kbd class="font-mono">ESC</kbd>
                </button>
            </div>

            <!-- Search Body -->
            <div class="max-h-[60vh] overflow-y-auto p-4 sm:p-6 divide-y divide-slate-100">
                <!-- Initial Helper State -->
                <div x-show="!searchQuery && total === 0" class="py-8 text-center text-slate-400">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3 text-lg">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-700">Quick Global Command Search</p>
                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                        Type at least 2 characters to search across Properties, Colonies, Registered Members, Brokers, Staff, and Transactions.
                    </p>
                    <div class="mt-4 flex flex-wrap justify-center gap-2">
                        <button type="button" @click="searchQuery = 'room'; performSearch()" class="px-2.5 py-1 text-xs rounded-full bg-slate-100 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 font-medium transition">Rooms</button>
                        <button type="button" @click="searchQuery = 'active'; performSearch()" class="px-2.5 py-1 text-xs rounded-full bg-slate-100 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 font-medium transition">Active Listings</button>
                        <button type="button" @click="searchQuery = 'broker'; performSearch()" class="px-2.5 py-1 text-xs rounded-full bg-slate-100 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 font-medium transition">Brokers</button>
                    </div>
                </div>

                <!-- No Results State -->
                <div x-show="searchQuery && total === 0 && !loading" class="py-10 text-center text-slate-400">
                    <i class="fas fa-search-minus text-3xl mb-2 text-slate-300"></i>
                    <p class="text-sm font-semibold text-slate-700">No matching records found</p>
                    <p class="text-xs text-slate-400 mt-1">Try searching by listing title, user phone number, colony name, or transaction ID.</p>
                </div>

                <!-- Results Categories -->
                <template x-for="(items, category) in results" :key="category">
                    <div x-show="items.length > 0" class="py-3 first:pt-0 last:pb-0">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 capitalize" x-text="category"></span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600" x-text="items.length"></span>
                        </div>
                        <div class="space-y-1">
                            <template x-for="item in items" :key="item.id">
                                <a :href="item.url" 
                                   class="group flex items-center justify-between p-2.5 rounded-xl hover:bg-indigo-50/70 border border-transparent hover:border-indigo-100 transition duration-150">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-slate-100 group-hover:bg-indigo-600 group-hover:text-white text-slate-500 flex items-center justify-center shrink-0 text-xs transition">
                                            <i :class="item.icon || 'fas fa-arrow-right'"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-800 group-hover:text-indigo-900 truncate" x-text="item.title"></p>
                                            <p class="text-[11px] text-slate-400 truncate" x-text="item.subtitle"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0 ml-3">
                                        <span x-show="item.badge" 
                                              class="text-[10px] font-extrabold px-2 py-0.5 rounded-md bg-slate-100 text-slate-600" 
                                              x-text="item.badge"></span>
                                        <i class="fas fa-chevron-right text-slate-300 group-hover:text-indigo-600 text-[10px]"></i>
                                    </div>
                                </a>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Modal Footer -->
            <div class="border-t border-slate-100 bg-slate-50 px-4 py-2.5 sm:px-6 flex items-center justify-between text-[11px] text-slate-400 font-medium">
                <div class="flex items-center gap-4">
                    <span><kbd class="px-1.5 py-0.5 font-mono bg-white border rounded shadow-xs text-slate-600 font-bold">↵</kbd> Select</span>
                    <span><kbd class="px-1.5 py-0.5 font-mono bg-white border rounded shadow-xs text-slate-600 font-bold">ESC</kbd> Close</span>
                </div>
                <div class="flex items-center gap-1.5 text-indigo-600 font-semibold">
                    <i class="fas fa-shield-alt text-xs"></i>
                    <span>SaaS Control Center</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function adminOmniSearch() {
    return {
        isOpen: false,
        searchQuery: '',
        loading: false,
        results: {},
        total: 0,
        init() {
            window.addEventListener('open-omni-search', () => {
                this.openModal();
            });
        },
        openModal() {
            this.isOpen = true;
            this.$nextTick(() => {
                this.$refs.searchInput?.focus();
            });
        },
        closeModal() {
            this.isOpen = false;
        },
        async performSearch() {
            const q = this.searchQuery.trim();
            if (q.length < 2) {
                this.results = {};
                this.total = 0;
                return;
            }
            this.loading = true;
            try {
                const res = await fetch(`{{ route('admin.search') }}?q=${encodeURIComponent(q)}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (res.ok) {
                    const data = await res.json();
                    this.results = data.results || {};
                    this.total = data.total || 0;
                }
            } catch (e) {
                console.error('Omni-search error:', e);
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
