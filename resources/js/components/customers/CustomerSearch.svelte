<script lang="ts">
    export let searchTerm: string;
    export let isLoading: boolean;
    export let onSearch: (term: string) => void;
    export let onClear: () => void;

    function submitSearch(event: SubmitEvent): void {
        event.preventDefault();
        onSearch(searchTerm);
    }
</script>

<form
    onsubmit={submitSearch}
    class="mb-5 flex flex-col gap-2 sm:max-w-xl sm:flex-row"
>
    <label for="customer-search" class="sr-only">Cari customer</label>
    <div class="relative flex-1">
        <svg
            aria-hidden="true"
            class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400"
            viewBox="0 0 20 20"
            fill="none"
        >
            <circle
                cx="8.75"
                cy="8.75"
                r="5.75"
                stroke="currentColor"
                stroke-width="1.5"
            />
            <path
                d="m13 13 4 4"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
            />
        </svg>
        <input
            id="customer-search"
            bind:value={searchTerm}
            type="search"
            placeholder="Cari nama, email, telepon, atau alamat"
            class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pr-3 pl-10 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
        />
    </div>
    <button
        type="submit"
        disabled={isLoading}
        class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 disabled:cursor-wait disabled:opacity-60"
    >
        Cari
    </button>
    {#if searchTerm}
        <button
            type="button"
            onclick={onClear}
            disabled={isLoading}
            class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 disabled:opacity-60"
        >
            Reset
        </button>
    {/if}
</form>
