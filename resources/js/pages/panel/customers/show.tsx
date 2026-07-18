import { Form, Head, router } from '@inertiajs/react';
import { Pencil, Save, Smartphone, Trash2 } from 'lucide-react';

import { ConfirmDelete } from '@/components/confirm-delete';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { FieldGroup } from '@/components/ui/field';
import { Separator } from '@/components/ui/separator';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { dashboard } from '@/routes/panel';
import {
    appAccess,
    destroy as customerDestroy,
    index as customerIndex,
    update as customerUpdate,
} from '@/routes/panel/customers';
import { CustomerFormFields } from '../../../components/customer-form-fields';
import type { Customer } from '../../../types/customer';

type Props = {
    customer: Customer;
};

export default function CustomerShow({ customer }: Props) {
    return (
        <>
            <Head title={customer.name} />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div className="flex flex-col gap-1">
                        <div className="flex flex-wrap items-center gap-2">
                            <Heading variant="small" title={customer.name} />
                            <Badge variant="outline">
                                {customer.type_label}
                            </Badge>
                            {customer.has_app_access && (
                                <Badge>Uygulama erişimi açık</Badge>
                            )}
                        </div>
                        <p className="text-sm text-muted-foreground">
                            {customer.phone ?? '-'} · {customer.email ?? '-'}
                        </p>
                        {customer.address && (
                            <p className="text-sm text-muted-foreground">
                                {customer.address}
                            </p>
                        )}
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        {!customer.has_app_access && (
                            <Button
                                variant="outline"
                                onClick={() =>
                                    router.post(
                                        appAccess(customer.id).url,
                                        {},
                                        { preserveScroll: true },
                                    )
                                }
                            >
                                <Smartphone data-icon="inline-start" />
                                Uygulama Erişimi Aç
                            </Button>
                        )}

                        <Sheet>
                            <SheetTrigger asChild>
                                <Button variant="outline">
                                    <Pencil data-icon="inline-start" />
                                    Düzenle
                                </Button>
                            </SheetTrigger>
                            <SheetContent className="sm:max-w-md">
                                <SheetHeader>
                                    <SheetTitle>Müşteriyi düzenle</SheetTitle>
                                    <SheetDescription>
                                        {customer.name} kaydını düzenleyin.
                                    </SheetDescription>
                                </SheetHeader>
                                <div className="flex min-h-0 flex-1 flex-col gap-6 overflow-y-auto px-4 pb-4">
                                    <Form
                                        {...customerUpdate.form(customer.id)}
                                        options={{ preserveScroll: true }}
                                        className="flex flex-col gap-5"
                                    >
                                        {({ processing, errors }) => (
                                            <>
                                                <FieldGroup>
                                                    <CustomerFormFields
                                                        customer={customer}
                                                        errors={errors}
                                                    />
                                                </FieldGroup>
                                                <div className="flex justify-end">
                                                    <Button
                                                        type="submit"
                                                        disabled={processing}
                                                    >
                                                        <Save data-icon="inline-start" />
                                                        Kaydet
                                                    </Button>
                                                </div>
                                            </>
                                        )}
                                    </Form>
                                    <Separator />
                                    <div className="flex justify-end">
                                        <ConfirmDelete
                                            action={customerDestroy(
                                                customer.id,
                                            )}
                                            title={`${customer.name} silinsin mi?`}
                                            description="Bu müşteri kaydı silinecek."
                                        >
                                            <Button variant="destructive">
                                                <Trash2 data-icon="inline-start" />
                                                Müşteriyi sil
                                            </Button>
                                        </ConfirmDelete>
                                    </div>
                                </div>
                            </SheetContent>
                        </Sheet>
                    </div>
                </div>
            </div>
        </>
    );
}

CustomerShow.layout = {
    breadcrumbs: [
        { title: 'Panel', href: dashboard() },
        { title: 'Müşteriler', href: customerIndex() },
    ],
};
