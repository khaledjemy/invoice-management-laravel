<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Clients') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="d-flex justify-content-between mb-3">
                        <h3>Clients</h3>
                        <button class="btn btn-primary" id="addClientBtn">Add Client</button>
                    </div>

                   <div id="clientsTableContainer">
                        @include('clients_table', ['clients' => $clients])
                    </div>


                    <!-- Modal Add/Edit Client -->
                    <div class="modal fade" id="clientModal">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="modalTitle">Add Client</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <div id="errors" class="text-danger mb-2"></div>
                            <input type="hidden" id="clientId">
                            <input type="text" id="clientName" class="form-control mb-2" placeholder="Name">
                            <input type="email" id="clientEmail" class="form-control mb-2" placeholder="Email">
                            <input type="text" id="clientPhone" class="form-control mb-2" placeholder="Phone">
                          </div>
                          <div class="modal-footer">
                            <button class="btn btn-primary" id="saveClient">Save</button>
                          </div>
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
    fetchClients(page);
});

function fetchClients(page) {
    $.ajax({
        url: "/clients?page=" + page,
        type: "GET",
        success:function(data){
            $('#clientsTableContainer').html(data);
        }
    });
}

    $(document).ready(function(){
        
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        $('#addClientBtn').click(function(){
            $('#modalTitle').text('Add Client');
            $('#clientId').val('');
            $('#clientName').val('');
            $('#clientEmail').val('');
            $('#clientPhone').val('');
            $('#errors').html('');
            $('#clientModal').modal('show');
        });

        $('#saveClient').click(function(){
            let id = $('#clientId').val();
            let url = id ? `/clients/${id}` : '/clients';
            let method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: method,
                data: {
                    name: $('#clientName').val(),
                    phone: $('#clientPhone').val(),
                    email: $('#clientEmail').val()
                },
                success: function(res){
                    $('#clientModal').modal('hide');
                    $('#errors').html('');

                    if(id){
                        let row = $('#client-' + id);
                        row.find('.name').text(res.client.name);
                        row.find('.phone').text(res.client.phone);
                        row.find('.email').text(res.client.email);
                    } else {
                        $('#clientsTable tbody').append(`
                            <tr id="client-${res.client.id}">
                                <td ><a class="name" href="/invoices/${res.client.id}"> ${res.client.name}<a></td>
                                <td class="email">${res.client.email}</td>
                                <td class="phone">${res.client.phone}</td>
                                <td>
                                    <button class="btn btn-sm btn-info edit-client" data-id="${res.client.id}">Edit</button>
                                    <button class="btn btn-sm btn-danger delete-client" data-id="${res.client.id}">Delete</button>
                                </td>
                            </tr>
                        `);
                    }
                },
                error: function(err){
                    let errors = err.responseJSON?.errors || {};
                    let html = '';
                    for(let e in errors){
                        html += errors[e][0] + '<br>';
                    }
                    $('#errors').html(html);
                }
            });
        });


        $(document).on('click', '.edit-client', function(){
            let id = $(this).data('id');
            console.log(id);
            $.get(`/clients/${id}`, function(client){
                $('#modalTitle').text('Edit Client');
                $('#clientId').val(client.id);
                $('#clientName').val(client.name);
                $('#clientEmail').val(client.email);
                $('#clientPhone').val(client.phone);
                $('#errors').html('');
                $('#clientModal').modal('show');
            });
        });

        // حذف العميل
        $(document).on('click', '.delete-client', function(){
            if(!confirm('Are you sure?')) return;
            let id = $(this).data('id');

            $.ajax({
                url: `/clients/${id}`,
                type: 'DELETE',
                success: function(res){
                    if(res.status){
                        $('#client-' + id).remove();
                    }
                }
            });
        });

    });
    </script>
</x-app-layout>
