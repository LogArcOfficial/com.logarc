<div
    x-data="{
        text: '{{ $key }}',
        copied: false,
        copyToClipboard() {
            navigator.clipboard.writeText(this.text).then(() => {
                this.copied = true;
                setTimeout(() => this.copied = false, 1500);
            });
        }
    }"
    class="flex items-center gap-2"
>
    <span class="font-mono text-sm truncate" x-text="text"></span>

    <button
        type="button"
        x-on:click="copyToClipboard"
        class="p-1 rounded transition-colors flex items-center justify-center"
        style="min-width: 28px; min-height: 28px;"
        :class="{
            'bg-green-500 hover:bg-green-500': copied,
            'hover:bg-gray-200 dark:hover:bg-gray-700': !copied
        }"
    >
        <!-- Clipboard Icon -->
        <svg x-show="!copied" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 0h6m-3 6h.01" />
        </svg>

        <!-- Check Icon -->
        <svg x-show="copied" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white transform scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7" />
        </svg>
    </button>
</div>
