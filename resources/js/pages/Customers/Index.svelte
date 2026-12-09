<script lang="ts">
    import { onMount } from 'svelte';
    import AppHead from '@/components/AppHead.svelte';
    import CustomerDeleteDialog from '@/components/customers/CustomerDeleteDialog.svelte';
    import CustomerFormDialog from '@/components/customers/CustomerFormDialog.svelte';
    import CustomerPagination from '@/components/customers/CustomerPagination.svelte';
    import CustomerSearch from '@/components/customers/CustomerSearch.svelte';
    import CustomerTable from '@/components/customers/CustomerTable.svelte';
    import type {
        ApiErrors,
        Customer,
        CustomerForm,
        Pagination,
    } from '@/types/customer';

    type ApiResponse = {
        message?: string;
        errors?: ApiErrors;
    };

    class ApiRequestError extends Error {
        constructor(
            message: string,
            readonly errors?: ApiErrors,
        ) {
            super(message);
        }
    }

    const emptyForm = (): CustomerForm => ({
        name: '',
        email: '',
        phone_number: '',
        address: '',
    });

    let customers: Customer[] = [];
    let pagination: Pagination = {
        current_page: 1,
        last_page: 1,
        from: null,
        to: null,
        total: 0,
    };
    let form = emptyForm();
    let searchTerm = '';
    let editingCustomer: Customer | null = null;
    let customerToDelete: Customer | null = null;
    let fieldErrors: ApiErrors = {};
    let isLoading = true;
    let isSaving = false;
    let isDeleting = false;
    let isFormOpen = false;
    let isDeleteDialogOpen = false;
    let errorMessage = '';
    let formError = '';
    let deleteError = '';
    let successMessage = '';

    async function apiRequest<T>(
        url: string,
        options: RequestInit = {},
    ): Promise<T> {
        const response = await fetch(url, {
            ...options,
            headers: {
                Accept: 'application/json',
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...options.headers,
            },
        });
        const payload = (await response.json().catch(() => ({}))) as T &
            ApiResponse;

        if (!response.ok) {
            throw new ApiRequestError(
                payload.message ?? `Permintaan gagal (${response.status}).`,
                payload.errors,
            );
        }

        return payload;
    }

    async function loadCustomers(
        page = 1,
        search = searchTerm,
    ): Promise<void> {
        isLoading = true;
        errorMessage = '';

        try {
            const params = new URLSearchParams({ page: String(page) });
            if (search.trim()) {
                params.set('search', search.trim());
            }

            const response = await apiRequest<{
                data: Customer[];
                meta: Pagination;
            }>(`/api/customers?${params}`);

            customers = response.data;
            pagination = response.meta;
            updatePageUrl(response.meta.current_page, search);
        } catch (error) {
            errorMessage =
                error instanceof Error
                    ? error.message
                    : 'Daftar customer gagal dimuat.';
        } finally {
            isLoading = false;
        }
    }

    function updatePageUrl(page: number, search: string): void {
        const url = new URL(window.location.href);

        if (page === 1) {
            url.searchParams.delete('page');
        } else {
            url.searchParams.set('page', String(page));
        }

        if (search.trim()) {
            url.searchParams.set('search', search.trim());
        } else {
            url.searchParams.delete('search');
        }

        window.history.replaceState(
            window.history.state,
            '',
            `${url.pathname}${url.search}${url.hash}`,
        );
    }

    async function searchCustomers(search: string): Promise<void> {
        await loadCustomers(1, search);
    }

    async function clearSearch(): Promise<void> {
        searchTerm = '';
        await loadCustomers(1, '');
    }

    function openCreateForm(): void {
        editingCustomer = null;
        form = emptyForm();
        fieldErrors = {};
        formError = '';
        isFormOpen = true;
    }

    function openEditForm(customer: Customer): void {
        editingCustomer = customer;
        form = {
            name: customer.name,
            email: customer.email,
            phone_number: customer.phone_number,
            address: customer.address ?? '',
        };
        fieldErrors = {};
        formError = '';
        isFormOpen = true;
    }

    function closeForm(): void {
        isFormOpen = false;
    }

    async function saveCustomer(event: SubmitEvent): Promise<void> {
        event.preventDefault();
        isSaving = true;
        fieldErrors = {};
        formError = '';
        successMessage = '';

        const customerBeingEdited = editingCustomer;
        const isEditing = customerBeingEdited !== null;
        const url = customerBeingEdited
            ? `/api/customers/${customerBeingEdited.id}`
            : '/api/customers';

        try {
            const response = await apiRequest<{ message?: string }>(url, {
                method: isEditing ? 'PATCH' : 'POST',
                body: JSON.stringify({
                    ...form,
                    address: form.address.trim() || null,
                }),
            });

            isFormOpen = false;
            successMessage =
                response.message ??
                (isEditing
                    ? 'Data customer berhasil diperbarui.'
                    : 'Customer berhasil ditambahkan.');
            await loadCustomers(isEditing ? pagination.current_page : 1);
        } catch (error) {
            if (error instanceof Error) {
                formError = error.message;
                if (error instanceof ApiRequestError) {
                    fieldErrors = error.errors ?? {};
                }
            } else {
                formError = 'Customer gagal disimpan. Silakan coba lagi.';
            }
        } finally {
            isSaving = false;
        }
    }

    function confirmDelete(customer: Customer): void {
        customerToDelete = customer;
        isDeleteDialogOpen = true;
        errorMessage = '';
        deleteError = '';
    }

    function closeDeleteDialog(): void {
        isDeleteDialogOpen = false;
    }

    async function deleteCustomer(): Promise<void> {
        if (!customerToDelete) {
            return;
        }

        isDeleting = true;
        errorMessage = '';
        deleteError = '';
        successMessage = '';

        try {
            const response = await apiRequest<{ message?: string }>(
                `/api/customers/${customerToDelete.id}`,
                { method: 'DELETE' },
            );
            const page =
                customers.length === 1 && pagination.current_page > 1
                    ? pagination.current_page - 1
                    : pagination.current_page;

            isDeleteDialogOpen = false;
            customerToDelete = null;
            successMessage = response.message ?? 'Customer berhasil dihapus.';
            await loadCustomers(page);
        } catch (error) {
            deleteError =
                error instanceof Error
                    ? error.message
                    : 'Customer gagal dihapus. Silakan coba lagi.';
        } finally {
            isDeleting = false;
        }
    }

    onMount(() => {
        const params = new URLSearchParams(window.location.search);
        searchTerm = params.get('search') ?? '';
        const requestedPage = Number(params.get('page'));
        const page =
            Number.isInteger(requestedPage) && requestedPage > 0
                ? requestedPage
                : 1;

        void loadCustomers(page, searchTerm);
    });
</script>

<AppHead title="Customer" />

<div class="min-h-screen bg-slate-50 text-slate-900">
    <main class="mx-auto max-w-7xl px-5 py-9 sm:px-8 sm:py-12">
        <div
            class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between"
        >
            <div>
                <p class="mb-2 text-sm font-semibold text-indigo-600">
                    DATA PELANGGAN
                </p>
                <h1
                    class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl"
                >
                    Customer
                </h1>
            </div>
            <button
                type="button"
                onclick={openCreateForm}
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-100 focus:outline-none"
            >
                <svg
                    aria-hidden="true"
                    class="size-4"
                    viewBox="0 0 20 20"
                    fill="none"
                >
                    <path
                        d="M10 4v12M4 10h12"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    />
                </svg>
                Tambah Customer
            </button>
        </div>

        <CustomerSearch
            bind:searchTerm
            {isLoading}
            onSearch={searchCustomers}
            onClear={clearSearch}
        />

        {#if successMessage}
            <div
                class="mb-5 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
                role="status"
            >
                <svg
                    aria-hidden="true"
                    class="size-4 shrink-0"
                    viewBox="0 0 20 20"
                    fill="none"
                >
                    <path
                        d="m5 10 3.2 3.2L15.5 6"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
                {successMessage}
            </div>
        {/if}

        {#if errorMessage}
            <div
                class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"
                role="alert"
            >
                {errorMessage}
                <button
                    type="button"
                    onclick={() =>
                        loadCustomers(pagination.current_page, searchTerm)}
                    class="ml-2 font-semibold underline underline-offset-2"
                >
                    Coba lagi
                </button>
            </div>
        {/if}

        <CustomerTable
            {customers}
            {pagination}
            {isLoading}
            onCreate={openCreateForm}
            onEdit={openEditForm}
            onDelete={confirmDelete}
        />
        <CustomerPagination
            {pagination}
            {isLoading}
            onPageChange={(page) => loadCustomers(page)}
        />
    </main>
</div>

<CustomerFormDialog
    isOpen={isFormOpen}
    editingCustomer={editingCustomer}
    bind:form
    {fieldErrors}
    {formError}
    {isSaving}
    onClose={closeForm}
    onSubmit={saveCustomer}
/>
<CustomerDeleteDialog
    isOpen={isDeleteDialogOpen}
    customer={customerToDelete}
    isDeleting={isDeleting}
    error={deleteError}
    onClose={closeDeleteDialog}
    onConfirm={deleteCustomer}
/>
