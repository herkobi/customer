import type { Status } from '@/types/status';

/**
 * Cari kart (müşteri) modülünün backend'i yansıtan tipleri — generic ve tek
 * başına; başka modüle (cihaz, servis vb.) bağımlı değildir.
 * PHP enum karşılığı: Herkobi\Customer\Enums\CustomerType.
 * `Status` çekirdeğe aittir; host'tan (`@/types/status`) alınır.
 */

export type CustomerType = 'individual' | 'corporate';

export const CUSTOMER_TYPE_LABEL: Record<CustomerType, string> = {
    individual: 'Bireysel',
    corporate: 'Kurumsal',
};

export const CUSTOMER_TYPE_OPTIONS = (
    Object.keys(CUSTOMER_TYPE_LABEL) as CustomerType[]
).map((value) => ({ value, label: CUSTOMER_TYPE_LABEL[value] }));

export type Customer = {
    id: string;
    name: string;
    type: CustomerType;
    type_label: string;
    phone: string | null;
    email: string | null;
    address: string | null;
    notes: string | null;
    status: Status;
    has_app_access: boolean;
    created_at: string;
};
