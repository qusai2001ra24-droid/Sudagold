<h1>Daily Sales Report</h1>
<table width="100%" border="1" cellspacing="0" cellpadding="6">
<thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Date</th></tr></thead>
<tbody>
@foreach($orders as $order)
<tr><td>{{ $order->order_number }}</td><td>{{ $order->customer->full_name }}</td><td>{{ $order->total_amount }}</td><td>{{ $order->ordered_at }}</td></tr>
@endforeach
</tbody>
</table>
