 <table class="table table-bordered" id="clientsTable">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($clients as $client)
        <tr id="client-{{ $client->id }}">
            <td ><a class="name" href="/invoices/{{ $client->id }}">{{ $client->name }}  </a>  </td>
            <td class="email">{{ $client->email }}</td>
            <td class="phone">{{ $client->phone }}</td>
            <td>
                <button class="btn btn-sm btn-info edit-client" data-id="{{ $client->id }}">Edit</button>
                <button class="btn btn-sm btn-danger delete-client" data-id="{{ $client->id }}">Delete</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="mt-2" id="linkpagination">
    {{ $clients->links() }}
</div>