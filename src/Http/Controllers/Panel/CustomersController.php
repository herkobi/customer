<?php

declare(strict_types=1);

namespace Herkobi\Customer\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaginatedResource;
use Herkobi\Customer\Http\Requests\Panel\SaveCustomerRequest;
use Herkobi\Customer\Http\Resources\Panel\CustomerResource;
use Herkobi\Customer\Models\Customer;
use Herkobi\Customer\Services\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomersController extends Controller
{
    public function index(Request $request, CustomerService $service): Response
    {
        $customers = $service->paginate(['q' => (string) $request->query('q', '')]);

        return Inertia::render('panel/customers/index', [
            'customers' => PaginatedResource::make($customers, CustomerResource::class, $request),
            'filters' => ['q' => (string) $request->query('q', '')],
        ]);
    }

    /**
     * Başka ekranlardan (ör. seçim kutuları) müşteri aramak için hafif arama ucu.
     */
    public function search(Request $request): JsonResponse
    {
        $term = (string) $request->query('q', '');

        $customers = Customer::query()
            ->when($term !== '', fn ($query) => $query->search($term))
            ->orderBy('name')
            ->limit(10)
            ->get();

        return response()->json([
            'customers' => $customers->map(fn (Customer $customer) => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
            ])->all(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('panel/customers/create');
    }

    public function store(SaveCustomerRequest $request, CustomerService $service): RedirectResponse
    {
        $customer = $service->create($request->validated(), $request->user());

        return redirect()
            ->route('panel.customers.show', $customer)
            ->with('toast', ['type' => 'success', 'message' => __("{$customer->name} müşterisi oluşturuldu.")]);
    }

    public function show(Request $request, Customer $customer): Response
    {
        return Inertia::render('panel/customers/show', [
            'customer' => CustomerResource::make($customer)->resolve($request),
        ]);
    }

    public function update(SaveCustomerRequest $request, Customer $customer, CustomerService $service): RedirectResponse
    {
        $service->update($customer, $request->validated(), $request->user());

        return back()
            ->with('toast', ['type' => 'success', 'message' => __("{$customer->name} müşterisi güncellendi.")]);
    }

    public function destroy(Request $request, Customer $customer, CustomerService $service): RedirectResponse
    {
        $name = $customer->name;

        $service->delete($customer, $request->user());

        return redirect()
            ->route('panel.customers.index')
            ->with('toast', ['type' => 'success', 'message' => __("{$name} müşterisi silindi.")]);
    }

    public function grantAppAccess(Request $request, Customer $customer, CustomerService $service): RedirectResponse
    {
        $service->grantAppAccess($customer, $request->user());

        return back()
            ->with('toast', ['type' => 'success', 'message' => __("{$customer->name} için uygulama erişimi açıldı; davet e-postası gönderildi.")]);
    }
}
