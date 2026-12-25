@php
    $subtotalRaw = Cart::instance('pos_shopping')->subtotal();
    $subtotal    = (float) preg_replace('/[^\d.]/', '', (string) $subtotalRaw);
    $shipping    = (float) (Session::get('pos_shipping') ?? 0);
    $prodDisc    = (float) (Session::get('product_discount') ?? 0);
    $extraDisc   = (float) (Session::get('pos_discount') ?? 0);
    $total_discount = $prodDisc + $extraDisc;
    $total       = max(0, ($subtotal + $shipping) - $total_discount);

    $paidAmount  = isset($order) && $order ? (float) \App\Models\Payment::where('order_id', $order->id)->sum('amount') : 0;
    $advancePaid = ($paidAmount > 0 && $paidAmount < $total) ? $paidAmount : 0;
    $dueAmount   = max(0, $total - $advancePaid);
@endphp

<tr>
    <td>Sub Total</td>
    <td>{{ number_format($subtotal, 2) }}</td>
</tr>
<tr>
    <td>Shipping Fee</td>
    <td>{{ number_format($shipping, 2) }}</td>
</tr>
<tr>
    <td>Product Discount</td>
    <td>{{ number_format($prodDisc, 2) }}</td>
</tr>
<tr>
    <td>Extra / Order Discount</td>
    <td>
        <input type="number" step="any" min="0" name="order_discount" id="order_discount_input" class="form-control form-control-sm" value="{{ $extraDisc }}" style="max-width:130px;">
    </td>
</tr>
<tr>
    <td><strong>Total</strong></td>
    <td><strong>{{ number_format($total, 2) }}</strong></td>
</tr>

@if($advancePaid > 0)
    <tr>
        <td><strong>Advance Paid</strong></td>
        <td><strong>{{ number_format($advancePaid, 2) }}</strong></td>
    </tr>
    <tr>
        <td><strong>Due Amount</strong></td>
        <td><strong>{{ number_format($dueAmount, 2) }}</strong></td>
    </tr>
@endif
