<script lang="ts">
    import type { Customer } from '@/types/customer';

    export let isOpen: boolean;
    export let customer: Customer | null;
    export let isDeleting: boolean;
    export let error: string;
    export let onClose: () => void;
    export let onConfirm: () => void;
</script>

{#if isOpen && customer}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4">
        <dialog
            open
            role="alertdialog"
            aria-modal="true"
            aria-labelledby="delete-title"
            aria-describedby="delete-description"
            class="static m-auto w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"
        >
            <div
                class="flex size-11 items-center justify-center rounded-full bg-rose-50 text-rose-600"
            >
                <svg
                    aria-hidden="true"
                    class="size-5"
                    viewBox="0 0 20 20"
                    fill="none"
                >
                    <path
                        d="M10 6.5v4m0 3h.01M8.3 3.8 2.7 13.5A1.7 1.7 0 0 0 4.2 16h11.6a1.7 1.7 0 0 0 1.5-2.5l-5.6-9.7a1.96 1.96 0 0 0-3.4 0Z"
                        stroke="currentColor"
                        stroke-width="1.6"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </div>
            <h2 id="delete-title" class="mt-4 text-lg font-semibold text-slate-950">
                Hapus customer?
            </h2>
            <p
                id="delete-description"
                class="mt-2 text-sm leading-6 text-slate-600"
            >
                Data <span class="font-semibold text-slate-900">{customer.name}</span>
                akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
            </p>
            {#if error}
                <p
                    class="mt-3 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-800"
                    role="alert"
                >
                    {error}
                </p>
            {/if}
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    onclick={onClose}
                    class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Batal
                </button>
                <button
                    type="button"
                    onclick={onConfirm}
                    disabled={isDeleting}
                    class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700 disabled:cursor-wait disabled:opacity-60"
                >
                    {isDeleting ? 'Menghapus...' : 'Ya, hapus'}
                </button>
            </div>
        </dialog>
    </div>
{/if}
