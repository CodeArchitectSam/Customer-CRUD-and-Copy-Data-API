<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers.index');
    }

    public function data(Request $request)
    {
        $columns = ['id', 'name', 'address', 'city', 'phone', 'postbox', 'region', 'company', 'contact_email'];

        $query = Customer::query();

        $search = $request->input('search.value');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('postbox', 'like', "%{$search}%")
                  ->orWhere('region', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('contact_email', 'like', "%{$search}%");
            });
        }

        $orderColumnIndex = $request->input('order.0.column', 1);
        $orderDirection = $request->input('order.0.dir', 'asc');
        $orderColumn = $columns[$orderColumnIndex] ?? 'name';
        $query->orderBy($orderColumn, $orderDirection);

        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);

        $total = Customer::count();
        $filteredTotal = $query->count();

        $customers = $query->skip($start)->take($length)->get();

        $data = $customers->map(fn ($customer) => [
            'radio' => '<input type="radio" name="selected_id" value="' . $customer->id . '" class="row-radio">',
            'name'      => e($customer->name),
            'address'   => e($customer->address ?? ''),
            'city'      => e($customer->city ?? ''),
            'phone'     => e($customer->phone ?? ''),
            'postbox'   => e($customer->postbox ?? ''),
            'region'    => e($customer->region ?? ''),
            'company'   => e($customer->company ?? ''),
            'contact_email' => e($customer->contact_email ?? ''),
        ]);

        return response()->json([
            'draw'            => (int) $request->input('draw'),
            'recordsTotal'    => $total,
            'recordsFiltered' => $filteredTotal,
            'data'            => $data,
        ]);
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'address'       => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:255',
            'phone'         => 'nullable|string|max:255',
            'postbox'       => 'nullable|string|max:255',
            'region'        => 'nullable|string|max:255',
            'company'       => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        Customer::create($data);

        return redirect('/customers')->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'address'       => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:255',
            'phone'         => 'nullable|string|max:255',
            'postbox'       => 'nullable|string|max:255',
            'region'        => 'nullable|string|max:255',
            'company'       => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        $customer->update($data);

        return redirect('/customers?saved=1')->with('success', 'Customer updated successfully.');
    }
}
