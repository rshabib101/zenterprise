@php $product_discount = 0; @endphp
@foreach($cartinfo as $key=>$value)
@php
    $itemDiscount = (float) ($value->options->product_discount ?? 0);
    $itemPrice    = (float) $value->price;
    $itemQty      = (float) $value->qty;
    $rowSubTotal  = max(0, ($itemPrice - $itemDiscount) * $itemQty);
    $product_discount += $itemDiscount * $itemQty;
@endphp
<tr>
    <td><img height="30" src="{{asset($value->options->image)}}"></td>
    <td>{{$value->name}}</td>
    <td>{{ $value->options->product_color_name ?? 'N/A' }}</td>
    <td>{{ $value->options->product_size_name ?? 'N/A' }}</td>
    <td>
        <div class="qty-cart vcart-qty">
            <div class="quantity">
                <button type="button" class="minus cart_decrement" value="{{$value->qty}}" data-id="{{$value->rowId}}">-</button>
                <input type="text" value="{{$value->qty}}" readonly />
                <button type="button" class="plus cart_increment" value="{{$value->qty}}" data-id="{{$value->rowId}}">+</button>
            </div>
        </div>
    </td>
    <td>
        <input type="number" step="any" min="0" class="form-control form-control-sm cart_price" value="{{$itemPrice}}" data-id="{{$value->rowId}}" style="min-width:85px;">
    </td>
    <td>
        <input type="number" step="any" min="0" class="form-control form-control-sm product_discount" value="{{$itemDiscount}}" data-id="{{$value->rowId}}" style="min-width:80px;">
    </td>
    <td>{{ number_format($rowSubTotal, 2) }}</td>
    <td>
        <button type="button" class="btn btn-danger btn-xs cart_remove" data-id="{{$value->rowId}}"><i class="fa fa-times"></i></button>
    </td>
</tr>
@endforeach
@php Session::put('product_discount', $product_discount); @endphp
