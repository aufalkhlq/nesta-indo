<script lang="ts">
    import type { Pagination } from '@/types/customer';

    export let pagination: Pagination;
    export let isLoading: boolean;
    export let onPageChange: (page: number) => void;

    function paginationItems(): (number | '…')[] {
        const { current_page: currentPage, last_page: lastPage } = pagination;

        if (lastPage <= 5) {
            return Array.from({ length: lastPage }, (_, index) => index + 1);
        }

        const pages = Array.from(
            new Set([1, currentPage - 1, currentPage, currentPage + 1, lastPage]),
        )
            .filter((page) => page >= 1 && page <= lastPage)
            .sort((a, b) => a - b);
        const items: (number | '…')[] = [];

        pages.forEach((page, index) => {
            if (index > 0 && page - pages[index - 1] > 1) {
                items.push('…');
            }

            items.push(page);
        });

        return items;
    }
</script>

<div
    class="flex flex-col gap-3 border-t border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6"
>
    <p class="text-sm text-slate-500">
        Menampilkan {pagination.from ?? 0}–{pagination.to ?? 0} dari {pagination.total} data
    </p>
    <nav aria-label="Pagination" class="flex flex-wrap items-center gap-1">
        <button
            type="button"
            onclick={() => onPageChange(pagination.current_page - 1)}
            disabled={pagination.current_page <= 1 || isLoading}
            class="rounded-lg border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
        >
            Sebelumnya
        </button>
        {#each paginationItems() as page}
            {#if typeof page === 'number'}
                <button
                    type="button"
                    onclick={() => onPageChange(page)}
                    disabled={isLoading}
                    aria-label={`Halaman ${page}`}
                    aria-current={page === pagination.current_page ? 'page' : undefined}
                    class={`size-9 rounded-lg border text-sm font-medium transition disabled:cursor-not-allowed disabled:opacity-40 ${
                        page === pagination.current_page
                            ? 'border-indigo-600 bg-indigo-600 text-white'
                            : 'border-slate-200 text-slate-700 hover:bg-slate-50'
                    }`}
                >
                    {page}
                </button>
            {:else}
                <span
                    aria-hidden="true"
                    class="flex size-9 items-center justify-center text-sm text-slate-400"
                >
                    {page}
                </span>
            {/if}
        {/each}
        <button
            type="button"
            onclick={() => onPageChange(pagination.current_page + 1)}
            disabled={pagination.current_page >= pagination.last_page || isLoading}
            class="rounded-lg border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
        >
            Selanjutnya
        </button>
    </nav>
</div>
