<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:5px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h2>Invoice #{{ $invoice->invoice_number }}</h2>

<p>
    <strong>Client:</strong> {{ $invoice->client->name }} <br>
    <strong>Date:</strong> {{ $invoice->invoice_date }} <br>
    <strong>Due:</strong> {{ $invoice->due_date }}
</p>

<table>
    <thead>
        <tr>
            <th>Description</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->items as $item)
        <tr>
            <td>{{ $item->description }}</td>
            <td>{{ $item->qty }}</td>
            <td>{{ $item->price }}</td>
            <td>{{ $item->total }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3>Total: {{ $invoice->total }}</h3>

</body>
</html>
