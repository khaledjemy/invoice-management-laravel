 <table class="table table-bordered" id="invoicesTable">
    <thead>
        <tr>
            <th>#</th>
            <th>Client</th>
            <th>Total</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        
        @foreach($invoices as $invoice)
        <tr id="invoice-{{ $invoice->id }}">
            <td>{{ $invoice->invoice_number }}</td>
            <td>{{ $invoice->client->name }}</td>
            <td>{{ $invoice->total }}</td>
            <td>{{ $invoice->invoice_date }}</td>
            <td>
                <button class="btn btn-primary btn-sm edit-invoice" data-id="{{ $invoice->id }}">Edit</button>
                <button class="btn btn-danger btn-sm delete-invoice" data-id="{{ $invoice->id }}">Delete</button>
                    <a href="{{ route('invoices.download', $invoice->id) }}"
                        class="btn btn-sm btn-secondary">
                            PDF
                    </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="mt-2" id="linkpagination">
    {{ $invoices->links() }}
</div>