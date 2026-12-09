export type Customer = {
    id: number;
    name: string;
    email: string;
    phone_number: string;
    address: string | null;
    created_at: string | null;
};

export type CustomerForm = {
    name: string;
    email: string;
    phone_number: string;
    address: string;
};

export type Pagination = {
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
};

export type ApiErrors = Record<string, string[]>;
