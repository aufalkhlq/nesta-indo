<script lang="ts">
    import type { Customer, Pagination } from '@/types/customer';

    export let customers: Customer[];
    export let pagination: Pagination;
    export let isLoading: boolean;
    export let onCreate: () => void;
    export let onEdit: (customer: Customer) => void;
    export let onDelete: (customer: Customer) => void;

    function initials(name: string): string {
        return name
            .trim()
            .split(/\s+/)
            .slice(0, 2)
            .map((part) => part.charAt(0))
            .join('')
            .toUpperCase();
    }
</script>

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div
        class="flex items-center justify-between border-b border-slate-200 px-5 py-4 sm:px-6"
    >
        <div>
            <h2 class="font-semibold text-slate-900">Semua customer</h2>
            <p class="mt-1 text-sm text-slate-500">
                {pagination.total} data terdaftar
            </p>
        </div>
        {#if isLoading}
            <span class="text-sm text-slate-500">Memuat data...</span>
        {/if}
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead
                class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase"
            >
                <tr>
                    <th class="px-6 py-3.5">Customer</th>
                    <th class="px-6 py-3.5">Nomor telepon</th>
                    <th class="px-6 py-3.5">Alamat</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                {#if isLoading && customers.length === 0}
                    <tr>
                        <td
                            colspan="4"
                            class="px-6 py-16 text-center text-slate-500"
                        >
                            Sedang mengambil data customer...
                        </td>
                    </tr>
                {:else if customers.length === 0}
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div
                                class="mx-auto flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500"
                            >
                                <svg
                                    aria-hidden="true"
                                    class="size-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                >
                                    <path
                                        d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m14-9a3 3 0 1 0-2.4-4.8M20 20v-1.5a4.5 4.5 0 0 0-3.1-4.28M13 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"
                                        stroke="currentColor"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </div>
                            <p class="mt-3 font-semibold text-slate-900">
                                Belum ada customer
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Tambahkan customer pertama untuk mulai mengelola data.
                            </p>
                            <button
                                type="button"
                                onclick={onCreate}
                                class="mt-4 text-sm font-semibold text-indigo-600 hover:text-indigo-700"
                            >
                                Tambah customer
                            </button>
                        </td>
                    </tr>
                {:else}
                    {#each customers as customer (customer.id)}
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-10 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-xs font-semibold text-indigo-700"
                                    >
                                        {initials(customer.name)}
                                    </span>
                                    <div>
                                        <p class="font-semibold text-slate-900">
                                            {customer.name}
                                        </p>
                                        <p class="mt-0.5 text-slate-500">
                                            {customer.email}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {customer.phone_number}
                            </td>
                            <td class="max-w-xs truncate px-6 py-4 text-slate-600">
                                {customer.address || '—'}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        onclick={() => onEdit(customer)}
                                        aria-label={`Edit ${customer.name}`}
                                        class="rounded-md border border-slate-200 p-2 text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700 focus:ring-4 focus:ring-indigo-100 focus:outline-none"
                                    >
                                        <svg
                                            aria-hidden="true"
                                            class="size-4"
                                            viewBox="0 0 20 20"
                                            fill="none"
                                        >
                                            <path
                                                d="m13.5 3.5 3 3M4 16l3.5-.7L16 6.8a1.77 1.77 0 0 0-2.5-2.5L5 12.8 4 16Z"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            />
                                        </svg>
                                    </button>
                                    <button
                                        type="button"
                                        onclick={() => onDelete(customer)}
                                        aria-label={`Hapus ${customer.name}`}
                                        class="rounded-md border border-slate-200 p-2 text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 focus:ring-4 focus:ring-rose-100 focus:outline-none"
                                    >
                                        <svg
                                            aria-hidden="true"
                                            class="size-4"
                                            viewBox="0 0 20 20"
                                            fill="none"
                                        >
                                            <path
                                                d="M4.5 6h11m-9.5 0 .6 10h5.8l.6-10M8 6V4h4v2m-3 3v4m2-4v4"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    {/each}
                {/if}
            </tbody>
        </table>
    </div>
</section>
