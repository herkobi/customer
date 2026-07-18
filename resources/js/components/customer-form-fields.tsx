import InputError from '@/components/input-error';
import { Field, FieldLabel } from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { CUSTOMER_TYPE_OPTIONS, type Customer } from '../types/customer';

/**
 * Müşteri oluştur/düzenle formunun ortak alanları. `prefix` verildiğinde
 * alan adları `customer[...]` biçiminde gönderilir (gömülü form senaryosu).
 */
export function CustomerFormFields({
    customer,
    errors,
    prefix,
}: {
    customer?: Customer | null;
    errors: Record<string, string>;
    prefix?: string;
}) {
    const name = (field: string) => (prefix ? `${prefix}[${field}]` : field);
    const error = (field: string) =>
        prefix ? errors[`${prefix}.${field}`] : errors[field];

    return (
        <>
            <Field data-invalid={Boolean(error('name'))}>
                <FieldLabel htmlFor={name('name')}>
                    Ad Soyad / Firma Adı
                </FieldLabel>
                <Input
                    id={name('name')}
                    name={name('name')}
                    defaultValue={customer?.name ?? ''}
                    required
                    aria-invalid={Boolean(error('name'))}
                />
                <InputError message={error('name')} />
            </Field>

            <Field data-invalid={Boolean(error('type'))}>
                <FieldLabel>Müşteri Tipi</FieldLabel>
                <Select
                    name={name('type')}
                    defaultValue={customer?.type ?? 'individual'}
                >
                    <SelectTrigger>
                        <SelectValue placeholder="Müşteri tipi" />
                    </SelectTrigger>
                    <SelectContent>
                        {CUSTOMER_TYPE_OPTIONS.map((option) => (
                            <SelectItem key={option.value} value={option.value}>
                                {option.label}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
                <InputError message={error('type')} />
            </Field>

            <Field data-invalid={Boolean(error('phone'))}>
                <FieldLabel htmlFor={name('phone')}>Telefon</FieldLabel>
                <Input
                    id={name('phone')}
                    name={name('phone')}
                    defaultValue={customer?.phone ?? ''}
                />
                <InputError message={error('phone')} />
            </Field>

            <Field data-invalid={Boolean(error('email'))}>
                <FieldLabel htmlFor={name('email')}>E-posta</FieldLabel>
                <Input
                    id={name('email')}
                    name={name('email')}
                    type="email"
                    defaultValue={customer?.email ?? ''}
                />
                <InputError message={error('email')} />
            </Field>

            <Field data-invalid={Boolean(error('address'))}>
                <FieldLabel htmlFor={name('address')}>Adres</FieldLabel>
                <Textarea
                    id={name('address')}
                    name={name('address')}
                    defaultValue={customer?.address ?? ''}
                    rows={2}
                />
                <InputError message={error('address')} />
            </Field>

            <Field data-invalid={Boolean(error('notes'))}>
                <FieldLabel htmlFor={name('notes')}>Notlar</FieldLabel>
                <Textarea
                    id={name('notes')}
                    name={name('notes')}
                    defaultValue={customer?.notes ?? ''}
                    rows={2}
                />
                <InputError message={error('notes')} />
            </Field>
        </>
    );
}
