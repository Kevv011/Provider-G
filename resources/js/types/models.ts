// Formas de los API Resources (app/Http/Resources).

export type Option<T extends string | number = string> = {
    value: T;
    label: string;
};

export type OrganizationalUnit = {
    id: number;
    name: string;
    code: string | null;
    is_active: boolean;
    users_count?: number;
    purchase_plans_count?: number;
};

export type Product = {
    id: number;
    name: string;
    unit_of_measure: Option;
    reference_price: string | null;
    is_active: boolean;
    image_url?: string | null;
    thumb_url?: string | null;
};

export type PurchasePlanItem = {
    id: number;
    product_id: number;
    product?: Product;
    unit_price: string;
    quantity: number;
    total: string;
};

export type PurchasePlan = {
    id: number;
    fiscal_year: number;
    status: Option<'draft' | 'submitted' | 'delivered'>;
    submitted_at: string | null;
    delivered_at: string | null;
    created_at: string | null;
    organizational_unit?: OrganizationalUnit;
    creator?: { id: number; name: string; email: string };
    items?: PurchasePlanItem[];
    items_count?: number;
    total_amount?: string;
};

export type UserAccount = {
    id: number;
    name: string;
    email: string;
    organizational_unit_id?: number | null;
    organizational_unit?: OrganizationalUnit | null;
    roles?: Option[];
    created_at: string | null;
};

export type Role = {
    id: number;
    name: string;
    label: string;
    is_system: boolean;
    is_superadmin: boolean;
    users_count?: number;
    permissions_count?: number;
    permissions?: string[];
};

export type PermissionItem = {
    id: number;
    name: string;
    label: string;
    module: string;
    module_label: string;
    is_system: boolean;
    roles_count?: number;
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

// Colección paginada de Laravel serializada por un ResourceCollection.
export type Paginated<T> = {
    data: T[];
    links: {
        first: string | null;
        last: string | null;
        prev: string | null;
        next: string | null;
    };
    meta: {
        current_page: number;
        from: number | null;
        last_page: number;
        links: PaginationLink[];
        per_page: number;
        to: number | null;
        total: number;
    };
};
