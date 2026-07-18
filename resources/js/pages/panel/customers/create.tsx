import { Form, Head } from '@inertiajs/react';
import { Save } from 'lucide-react';

import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { FieldGroup } from '@/components/ui/field';
import { dashboard } from '@/routes/panel';
import {
    create as customerCreate,
    index as customerIndex,
    store as customerStore,
} from '@/routes/panel/customers';
import { CustomerFormFields } from '../../../components/customer-form-fields';

export default function CustomerCreate() {
    return (
        <>
            <Head title="Yeni Müşteri" />

            <div className="flex flex-col gap-6 p-4">
                <Heading
                    variant="small"
                    title="Yeni Müşteri"
                    description="Yeni müşteri kaydı oluşturun."
                />

                <Form
                    {...customerStore.form()}
                    className="flex max-w-2xl flex-col gap-5"
                >
                    {({ processing, errors }) => (
                        <>
                            <FieldGroup>
                                <CustomerFormFields errors={errors} />
                            </FieldGroup>
                            <div className="flex justify-end">
                                <Button type="submit" disabled={processing}>
                                    <Save data-icon="inline-start" />
                                    Kaydet
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

CustomerCreate.layout = {
    breadcrumbs: [
        { title: 'Panel', href: dashboard() },
        { title: 'Müşteriler', href: customerIndex() },
        { title: 'Yeni Müşteri', href: customerCreate() },
    ],
};
