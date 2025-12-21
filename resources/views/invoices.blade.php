<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Invoices') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="d-flex justify-content-between mb-3">
                        <h3>invoices</h3>
                        <button class="btn btn-primary" id="addinvoiceBtn">Add invoice</button>
                    </div>

                   <div id="invoicesTableContainer">
                    @include('invoices_table',['invoices' => $invoices])
                    </div>


                    <!-- Modal Add/Edit invoice -->
                <div class="modal fade" id="invoiceModal">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Invoice</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div id="errors" class="alert alert-danger d-none"></div>
                        <input type="hidden" id="invoice_id" />
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Client</label>
                                <select id="client_id" class="form-control">
                                    <option value="">Select Client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Invoice Date</label>
                                <input type="date" id="invoice_date" class="form-control">
                            </div>

                            <div class="col-md-3">
                                <label>Due Date</label>
                                <input type="date" id="due_date" class="form-control">
                            </div>
                        </div>

                        <hr>

                        <h5 class="d-flex justify-content-between">
                            Items
                            <button class="btn btn-success btn-sm" id="addItem">+ Add Item</button>
                        </h5>

                        <table class="table table-bordered mt-2">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th width="120">Qty</th>
                                    <th width="150">Price</th>
                                    <th width="150">Total</th>
                                    <th width="80"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsTable">
                                <tr>
                                    <td><input type="text" class="form-control desc"></td>
                                    <td><input type="number" class="form-control qty" value="1"></td>
                                    <td><input type="number" class="form-control price" value="0"></td>
                                    <td class="line-total">0</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>

                    </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" id="saveInvoice">Save Invoice</button>
                    
                </div>
                </div>
            </div>
            </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('click', '#linkpagination a', function(event){
           // console.log($(this).attr('href'));
    event.preventDefault();
    var page = $(this).attr('href').split('page=')[1];
    fetchinvoices(page);
});

function fetchinvoices(page) {
    $.ajax({
        url: "/invoices?page=" + page,
        type: "GET",
        success:function(data){
            $('#invoicesTableContainer').html(data);
        }
    });
}

    $(document).ready(function(){
        
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        $('#addinvoiceBtn').click(function(){
            $('#invoice_id').val('');
            $('#client_id').val('');
            $('#invoice_date').val('');
            $('#due_date').val('');
            $('#itemsTable').html(`
                <tr>
                    <td><input type="text" class="form-control desc"></td>
                    <td><input type="number" class="form-control qty" value="1"></td>
                    <td><input type="number" class="form-control price" value="0"></td>
                    <td class="line-total">0</td>
                    <td></td>
                </tr>
            `);

            $('#invoiceModal').modal('show');
        });


$('#addItem').click(function(){
    $('#itemsTable').append(`
        <tr>
            <td><input type="text" class="form-control desc"></td>
            <td><input type="number" class="form-control qty" value="1"></td>
            <td><input type="number" class="form-control price" value="0"></td>
            <td class="line-total">0</td>
            <td>
                <button class="btn btn-danger btn-sm removeItem">X</button>
            </td>
        </tr>
    `);
});
$(document).on('click', '.removeItem', function(){
    $(this).closest('tr').remove();
});
$(document).on('input', '.qty, .price', function(){
    let tr = $(this).closest('tr');
    let qty = tr.find('.qty').val();
    let price = tr.find('.price').val();
    tr.find('.line-total').text(qty * price);
});


        $('#saveInvoice').click(function(){
             let id = $('#invoice_id').val();
            let url = id ? `/invoices/${id}` : '/invoices';
            let method = id ? 'PUT' : 'POST';

           let items = [];
            $('#itemsTable tr').each(function(){
                let desc = $(this).find('.desc').val();
                let qty  = $(this).find('.qty').val();
                let price= $(this).find('.price').val();

                if(desc){
                    items.push({description: desc, qty: qty, price: price});
                }
            });


            $.ajax({
                url: url,
                type: method,
                data: {
                    client_id: $('#client_id').val(),
                    invoice_date: $('#invoice_date').val(),
                    due_date: $('#due_date').val(),
                    items: items
                },
                success: function(res){
               // console.log(res);
                let rowHtml = `
                <tr id="invoice-${res.invoice.id}">
                    <td>${res.invoice.invoice_number}</td>
                    <td>${res.invoice.client_name}</td>
                    <td>${res.invoice.total}</td>
                    <td>${res.invoice.invoice_date}</td>
                    <td>
                        <button class="btn btn-primary btn-sm edit-invoice"
                            data-id="${res.invoice.id}">Edit</button>
                        <button class="btn btn-danger btn-sm delete-invoice"
                            data-id="${res.invoice.id}">Delete</button>
                                    <a href="/invoices/${res.invoice.id}/download"
                                class="btn btn-sm btn-secondary">
                                    PDF
                                </a>
                    </td>
                </tr>
            `;

            if(id){
                $('#invoice-' + id).replaceWith(rowHtml);
            }else{
                $('#invoicesTable tbody').prepend(rowHtml);
            }

            $('#invoiceModal').modal('hide');

                   
                },
                error: function(err){
                    console.log(err);
                    let errors = err.responseJSON?.errors || {};
                    let html = '';
                    $.each(res.responseJSON.errors, function(k,v){
                        html += v[0] + '<br>';
                    });
                    $('#errors').removeClass('d-none').html(html);
                }
            });
        });


      $(document).on('click', '.edit-invoice', function(){
            let id = $(this).data('id');
            $.get('/invoices/' + id, function(res){
            $('#invoice_id').val(res.id);
            $('#client_id').val(res.client_id);
            $('#invoice_date').val(res.invoice_date);
            $('#due_date').val(res.due_date);
            let rows = '';
            res.items.forEach(item => {
                rows += `
                    <tr>
                        <td><input class="form-control desc" value="${item.description}"></td>
                        <td><input class="form-control qty" value="${item.qty}"></td>
                        <td><input class="form-control price" value="${item.price}"></td>
                        <td class="line-total">${item.qty * item.price}</td>
                        <td></td>
                    </tr>
                `;
            });
            $('#itemsTable').html(rows);
            $('#invoiceModal').modal('show');
            });
});

        $(document).on('click', '.delete-invoice', function(){
            if(!confirm('Are you sure?')) return;
            let id = $(this).data('id');

            $.ajax({
                url: `/invoices/${id}`,
                type: 'DELETE',
                success: function(res){
                    if(res.status){
                        $('#invoice-' + id).remove();
                    }
                }
            });
        });

    });
    </script>
</x-app-layout>
