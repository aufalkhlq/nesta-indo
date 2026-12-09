<script lang="ts">
    import type {
        ApiErrors,
        Customer,
        CustomerForm,
    } from '@/types/customer';

    export let isOpen: boolean;
    export let editingCustomer: Customer | null;
    export let form: CustomerForm;
    export let fieldErrors: ApiErrors;
    export let formError: string;
    export let isSaving: boolean;
    export let onClose: () => void;
    export let onSubmit: (event: SubmitEvent) => void;
</script>

{#if isOpen}
    <div
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/45 p-4"
    >
        <dialog
            open
            aria-modal="true"
            aria-labelledby="customer-form-title"
            class="static m-auto w-full max-w-xl rounded-2xl bg-white p-6 shadow-2xl sm:p-8"
        >
            <div class="mb-6 flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-indigo-600">
                        {editingCustomer ? 'PERBARUI DATA' : 'DATA BARU'}
                    </p>
                    <h2
                        id="customer-form-title"
                        class="mt-1 text-xl font-semibold tracking-tight text-slate-950"
                    >
                        {editingCustomer ? 'Edit Customer' : 'Tambah Customer'}
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Lengkapi informasi customer di bawah ini.
                    </p>
                </div>
                <button
                    type="button"
                    onclick={onClose}
                    aria-label="Tutup form"
                    class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                >
                    <svg
                        aria-hidden="true"
                        class="size-5"
                        viewBox="0 0 20 20"
                        fill="none"
                    >
                        <path
                            d="m5 5 10 10M15 5 5 15"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                        />
                    </svg>
                </button>
            </div>

            {#if formError}
                <div
                    class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"
                    role="alert"
                >
                    {formError}
                </div>
            {/if}

            <form onsubmit={onSubmit} class="space-y-4">
                <div>
                    <label
                        for="customer-name"
                        class="mb-1.5 block text-sm font-medium text-slate-700"
                    >
                        Nama lengkap <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="customer-name"
                        bind:value={form.name}
                        required
                        maxlength="255"
                        autocomplete="name"
                        aria-invalid={Boolean(fieldErrors.name)}
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 aria-invalid:border-rose-400"
                        placeholder="Contoh: Siti Rahma"
                    />
                    {#if fieldErrors.name?.[0]}
                        <p class="mt-1 text-sm text-rose-600">
                            {fieldErrors.name[0]}
                        </p>
                    {/if}
                </div>

                <div>
                    <label
                        for="customer-email"
                        class="mb-1.5 block text-sm font-medium text-slate-700"
                    >
                        Email <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="customer-email"
                        type="email"
                        bind:value={form.email}
                        required
                        maxlength="255"
                        autocomplete="email"
                        aria-invalid={Boolean(fieldErrors.email)}
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 aria-invalid:border-rose-400"
                        placeholder="nama@email.com"
                    />
                    {#if fieldErrors.email?.[0]}
                        <p class="mt-1 text-sm text-rose-600">
                            {fieldErrors.email[0]}
                        </p>
                    {/if}
                </div>

                <div>
                    <label
                        for="customer-phone"
                        class="mb-1.5 block text-sm font-medium text-slate-700"
                    >
                        Nomor telepon <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="customer-phone"
                        type="tel"
                        bind:value={form.phone_number}
                        required
                        maxlength="20"
                        autocomplete="tel"
                        aria-invalid={Boolean(fieldErrors.phone_number)}
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 aria-invalid:border-rose-400"
                        placeholder="08xxxxxxxxxx"
                    />
                    {#if fieldErrors.phone_number?.[0]}
                        <p class="mt-1 text-sm text-rose-600">
                            {fieldErrors.phone_number[0]}
                        </p>
                    {/if}
                </div>

                <div>
                    <label
                        for="customer-address"
                        class="mb-1.5 block text-sm font-medium text-slate-700"
                    >
                        Alamat
                        <span class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <textarea
                        id="customer-address"
                        bind:value={form.address}
                        maxlength="255"
                        rows="3"
                        autocomplete="street-address"
                        aria-invalid={Boolean(fieldErrors.address)}
                        class="w-full resize-y rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 aria-invalid:border-rose-400"
                        placeholder="Alamat lengkap customer"
                    ></textarea>
                    {#if fieldErrors.address?.[0]}
                        <p class="mt-1 text-sm text-rose-600">
                            {fieldErrors.address[0]}
                        </p>
                    {/if}
                </div>

                <div
                    class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end"
                >
                    <button
                        type="button"
                        onclick={onClose}
                        class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        disabled={isSaving}
                        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-wait disabled:opacity-60"
                    >
                        {isSaving ? 'Menyimpan...' : 'Simpan Data'}
                    </button>
                </div>
            </form>
        </dialog>
    </div>
{/if}
