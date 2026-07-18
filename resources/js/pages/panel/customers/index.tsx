import { Form, Head, Link } from '@inertiajs/react';
import { ContactRound, Eye, Plus, RotateCcw, Search } from 'lucide-react';

import { DataPagination } from '@/components/data-pagination';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Empty,
    EmptyDescription,
    EmptyHeader,
    EmptyMedia,
    EmptyTitle,
} from '@/components/ui/empty';
import { Input } from '@/components/ui/input';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { dashboard } from '@/routes/panel';
import {
    create as customerCreate,
    index as customerIndex,
    show as customerShow,
} from '@/routes/panel/customers';
import type { Paginated } from '@/types';
import type { Customer } from '../../../types/customer';

type Props = {
    customers: Paginated<Customer>;
    filters: { q?: string };
};

export default function CustomersIndex({ customers, filters }: Props) {
    return (
        <>
            <Head title="Müşteriler" />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <Heading
                        variant="small"
                        title="Müşteriler"
                        description="Müşterileri arayın ve yönetin."
                    />

                    <div className="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <Form
                            {...customerIndex.form()}
                            className="flex w-full flex-col gap-2 sm:max-w-md sm:flex-row"
                        >
                            <div className="relative min-w-0 flex-1">
                                <Search className="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    name="q"
                                    defaultValue={filters.q ?? ''}
                                    placeholder="Ad, telefon veya e-posta ara"
                                    className="pl-10"
                                />
                            </div>
                            <div className="flex gap-2">
                                <Button type="submit">
                                    <Search data-icon="inline-start" />
                                    Ara
                                </Button>
                                {(filters.q ?? '') !== '' && (
                                    <Button asChild variant="outline">
                                        <Link href={customerIndex()}>
                                            <RotateCcw data-icon="inline-start" />
                                            Sıfırla
                                        </Link>
                                    </Button>
                                )}
                            </div>
                        </Form>
                        <Button asChild>
                            <Link href={customerCreate()}>
                                <Plus data-icon="inline-start" />
                                Yeni Müşteri
                            </Link>
                        </Button>
                    </div>
                </div>

                {customers.data.length === 0 ? (
                    <Empty>
                        <EmptyHeader>
                            <EmptyMedia variant="icon">
                                <ContactRound />
                            </EmptyMedia>
                            <EmptyTitle>Müşteri bulunamadı</EmptyTitle>
                            <EmptyDescription>
                                Aramanıza uygun müşteri kaydı yok.
                            </EmptyDescription>
                        </EmptyHeader>
                    </Empty>
                ) : (
                    <div className="flex flex-col gap-4">
                        <div className="overflow-hidden rounded-lg border">
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead>Ad / Firma</TableHead>
                                        <TableHead>Tip</TableHead>
                                        <TableHead>Telefon</TableHead>
                                        <TableHead>E-posta</TableHead>
                                        <TableHead>Uygulama</TableHead>
                                        <TableHead className="text-right">
                                            İşlem
                                        </TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    {customers.data.map((customer) => (
                                        <TableRow key={customer.id}>
                                            <TableCell className="font-medium">
                                                {customer.name}
                                            </TableCell>
                                            <TableCell>
                                                <Badge variant="outline">
                                                    {customer.type_label}
                                                </Badge>
                                            </TableCell>
                                            <TableCell>
                                                {customer.phone ?? '-'}
                                            </TableCell>
                                            <TableCell>
                                                {customer.email ?? '-'}
                                            </TableCell>
                                            <TableCell>
                                                {customer.has_app_access ? (
                                                    <Badge>Açık</Badge>
                                                ) : (
                                                    <Badge variant="secondary">
                                                        Kapalı
                                                    </Badge>
                                                )}
                                            </TableCell>
                                            <TableCell className="text-right">
                                                <Button
                                                    asChild
                                                    variant="ghost"
                                                    size="icon-sm"
                                                    aria-label="Müşteri detayı"
                                                >
                                                    <Link
                                                        href={customerShow(
                                                            customer.id,
                                                        )}
                                                    >
                                                        <Eye />
                                                    </Link>
                                                </Button>
                                            </TableCell>
                                        </TableRow>
                                    ))}
                                </TableBody>
                            </Table>
                        </div>

                        <DataPagination
                            paginator={customers}
                            showRange={false}
                        />
                    </div>
                )}
            </div>
        </>
    );
}

CustomersIndex.layout = {
    breadcrumbs: [
        { title: 'Panel', href: dashboard() },
        { title: 'Müşteriler', href: customerIndex() },
    ],
};
