<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ translate('INVOICE') }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta charset="UTF-8">
    <style media="all">
        @page {
            margin: 0;
            padding:0;
        }
        body{
            font-size: 10px;
            font-family: "monospace", "DejaVu Sans Mono", monospace;
            font-weight: normal;
            direction: <?php echo  $pdf_style_data['direction'] ?>;
            text-align: <?php echo  $pdf_style_data['text_align'] ?>;
            padding:0;
            margin:0;
            line-height: 1.2;
        }
        .currency-icons{
            font-family: '<?php echo  $font_family ?>';
         }
        .container {
            margin: 0 auto;
            padding: 3mm;
        }
        .text-center {
            text-align: center !important;
        }
        .text-right {
            text-align: right !important;
        }
        .text-left {
            text-align: left !important;
        }
        .bold {
            font-weight: bold;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }
        .double-divider {
            border-top: 2px solid #000;
            margin: 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .section {
            margin: 6px 0;
        }
        .product-item {
            border-bottom: 1px dotted #ccc;
            padding: 4px 0;
        }
        .gst-section {
            background: #f8f9fa;
            padding: 4px;
            margin: 4px 0;
            border-left: 3px solid #666;
        }
        .gst-table {
            width: 100%;
            background: transparent;
        }
        .gst-table td {
            padding: 1px 0;
            border: none;
        }
        .sku {
            font-size: 8px;
            color: #666;
            font-style: italic;
        }
        .grand-total {
            font-size: 12px;
            font-weight: bold;
            background: #000;
            color: white;
            padding: 4px;
            margin: 6px 0;
            text-align: center;
        }
        .summary-table {
            width: 100%;
            margin: 4px 0;
        }
        .summary-table td {
            padding: 2px 0;
            border: none;
        }
        .info-table {
            width: 100%;
        }
        .info-table td {
            padding: 1px 0;
            vertical-align: top;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <table class="text-center section">
            <tr>
                <td class="bold" style="font-size: 11px;">{{ get_setting('site_name') }}</td>
            </tr>
            <tr>
                <td style="font-size: 9px;">{{ get_setting('contact_address') }}</td>
            </tr>
            <tr>
                <td style="font-size: 9px;">
                    {{ translate('Ph') }}: {{ get_setting('contact_phone') }}<br>
                    {{ translate('Email') }}: {{ get_setting('contact_email') }} <br>
                    {{ get_setting('contact_address',null,App::getLocale()) }}
                </td>
            </tr>
        </table>
        
        <div class="double-divider"></div>
        
        <!-- Invoice Header -->
        <div class="section">
            <table class="text-center">
                <tr>
                    <td class="bold" style="font-size: 12px;">{{ translate('RETAIL INVOICE') }}</td>
                </tr>
            </table>
            
            <table class="info-table">
                <tr>
                    <td width="60%">
                        <span class="bold">{{ translate('Invoice No') }}:</span><br>
                        <span>{{ $order->code }}</span>
                    </td>
                    <td width="40%" class="text-right">
                        <span class="bold">{{ translate('Date') }}:</span><br>
                        <span>{{ date('d/m/Y h:i A', $order->date) }}</span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <span class="bold">{{ translate('Payment') }}:</span> {{ strtoupper(str_replace('_', ' ', $order->payment_type)) }}
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="divider"></div>
        
        <!-- Sold BY -->
        <div class="section">
            <table>
                <tr>
                    <td class="bold">{{ translate('SOLD BY') }}</td>
                </tr>
                <tr>
                    <td>{{ $order->shop->name ?? get_setting('site_name') }}</td>
                </tr>
                <tr>
                    <td style="font-size: 9px;">
                        {{ get_seller_address($order) }}
                    </td>
                </tr>
                @php 
                    $gstin = get_seller_gstin($order);
                @endphp
                @if($gstin != null)
                <tr>
                    <td style="font-size: 9px;">
                        {{ translate('GSTIN') }}: {{ $gstin }}
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 9px;">
                        {{ translate('Operator') }}: {{ $order->operatorUser ? $order->operatorUser->name : translate('N/A') }}
                    </td>
                </tr>
                @endif
						
            </table>
        </div>

        <div class="divider"></div>
        
        <!-- Bill To Section -->
        {{-- <div class="section">
            <table>
                <tr>
                    <td class="bold">{{ translate('BILL TO') }}</td>
                </tr>
                @php
                    $shipping_address = json_decode($order->shipping_address);
                @endphp
                <tr>
                    <td>{{ $shipping_address->name }}</td>
                </tr>
                <tr>
                   <td style="font-size: 9px;">
                        {{ $shipping_address->address ? $shipping_address->address.',' : '' }}
                        {{ $shipping_address->city }}
                        <br>
                        {{ !empty($shipping_address->state) ? $shipping_address->state.' - ' : '' }}
                        {{ $shipping_address->postal_code ? $shipping_address->postal_code.',' : '' }}
                        {{ $shipping_address->country }}
                    </td>

                </tr>
                <tr>
                    <td style="font-size: 9px;">
                        @if($shipping_address->phone)
                        {{ translate('Phone') }}: {{ $shipping_address->phone }}<br>
                        @endif
                        @if($shipping_address->email)
                        {{ translate('Email') }}: {{ $shipping_address->email }}
                        @endif
                    </td>
                </tr>
            </table>
        </div>--}}

        <!-- Ship to Section -->
        {{--<div class="section">
            <table>
                <tr>
                    <td class="bold">{{ translate('SHIP TO') }}</td>
                </tr>
                @php
                    $shipping_address = json_decode($order->shipping_address);
                @endphp
                <tr>
                    <td>{{ $shipping_address->name }}</td>
                </tr>
                <tr>
                     <td style="font-size: 9px;">
                            {{ $shipping_address->address ? $shipping_address->address.',' : '' }}
                            {{ $shipping_address->city }}
                            <br>
                            {{ !empty($shipping_address->state) ? $shipping_address->state.' - ' : '' }}
                            {{ $shipping_address->postal_code ? $shipping_address->postal_code.',' : '' }}
                            {{ $shipping_address->country }}
                      </td>
                </tr>
                <tr>
                    <td style="font-size: 9px;">
                        @if($shipping_address->phone)
                        {{ translate('Phone') }}: {{ $shipping_address->phone }}<br>
                        @endif
                        @if($shipping_address->email)
                        {{ translate('Email') }}: {{ $shipping_address->email }}
                        @endif
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="divider"></div>--}}
        
        <!-- Products Section -->
        <div class="section">
            <table>
                <tr>
                    <td class="bold">{{ translate('PRODUCTS') }}</td>
                </tr>
            </table>
            
            @foreach ($order->orderDetails as $key => $orderDetail)
                @if ($orderDetail->product != null)
                    <div class="product-item">
                        <table>
                            <!-- Product Name -->
                            <tr>
                                <td class="bold" style="font-size: 9px;">
                                    {{ $orderDetail->product->name }}
                                    @if($orderDetail->variation != null)
                                        <br><span style="font-size: 8px;">({{ $orderDetail->variation }})</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- SKU -->
                            @php
                                $product_stock = json_decode($orderDetail->product->stocks->first(), true);
                            @endphp
                            <tr>
                                <td class="sku">
                                    {{ translate('SKU') }}: {{ $product_stock['sku'] }}
                                </td>
                            </tr>
                            
                            <!-- Basic Info -->
                            <tr>
                                <td>
                                    <table>
                                        <tr>
                                            <td width="40%">{{ translate('Qty') }}: {{ $orderDetail->quantity }}</td>
                                            <td width="60%" class="text-right currency-icons">
                                                {{ translate('Price') }}: {{ single_price($orderDetail->price) }}
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            
                            @php
                                $first_order = $order->orderDetails->first();
                            @endphp
                            
                            @if(is_numeric($first_order->gst_amount))
                                <!-- GST Details -->
                                <tr>
                                    <td>
                                        <div class="gst-section">
                                            <table class="gst-table">
                                                <tr>
                                                    <td width="60%">{{ translate('Gross Amt') }}:</td>
                                                    <td width="40%" class="text-right currency-icons">{{ single_price($orderDetail->price) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ translate('Discount') }}:</td>
                                                    <td class="text-right currency-icons">{{ single_price($orderDetail->coupon_discount) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ translate('Taxable Value') }}:</td>
                                                    <td class="text-right currency-icons">{{ single_price($orderDetail->price - $orderDetail->coupon_discount) }}</td>
                                                </tr>
                                                
                                                @php 
                                                    $gst_amount = get_gst_by_price_and_rate($orderDetail->price - $orderDetail->coupon_discount , $orderDetail->gst_rate);
                                                    $shipping_gst = get_gst_by_price_and_rate($orderDetail->shipping_cost, $orderDetail->gst_rate);
                                                @endphp
                                                
                                                @if(same_state_shipping($order))
                                                    <tr>
                                                        <td>{{ translate('CGST') }} ({{ $orderDetail->gst_rate/2 }}%):</td>
                                                        <td class="text-right currency-icons">{{ single_price($gst_amount/2) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ translate('SGST') }} ({{ $orderDetail->gst_rate/2 }}%):</td>
                                                        <td class="text-right currency-icons">{{ single_price($gst_amount/2) }}</td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td>{{ translate('IGST') }} ({{ $orderDetail->gst_rate }}%):</td>
                                                        <td class="text-right currency-icons">{{ single_price($gst_amount) }}</td>
                                                    </tr>
                                                @endif
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Shipping with GST -->
                                <tr>
                                    <td>
                                        <div class="gst-section" style="background: #e9ecef;">
                                            <table class="gst-table">
                                                <tr>
                                                    <td colspan="2" class="bold">{{ translate('Shipping Details') }}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ translate('Cost') }}:</td>
                                                    <td class="text-right currency-icons">{{ single_price($orderDetail->shipping_cost) }}</td>
                                                </tr>

                                                 @if(same_state_shipping($order))
                                                    <tr>
                                                        <td>{{ translate('CGST') }}:</td>
                                                        <td class="text-right currency-icons">{{ single_price($shipping_gst/2) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ translate('SGST') }}:</td>
                                                        <td class="text-right currency-icons">{{ single_price($shipping_gst/2) }}</td>
                                                    </tr>
                                                    @else
                                                    <tr>
                                                        <td>{{ translate('IGST') }}:</td>
                                                        <td class="text-right currency-icons">{{ single_price($shipping_gst) }}</td>
                                                    </tr>
                                                    @endif
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Item Total -->
                                <tr>
                                    <td>
                                        <table>
                                            <tr>
                                                <td width="60%" class="bold">{{ translate('Item Total') }}:</td>
                                                <td width="40%" class="text-right currency-icons">
                                                    {{ single_price($orderDetail->price - $orderDetail->coupon_discount + $gst_amount + $orderDetail->shipping_cost + $shipping_gst) }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                
                            @else
                                <!-- Non-GST Item Total -->
                                <tr>
                                    <td>
                                        <table>
                                            <tr>
                                                <td width="60%">{{ translate('Tax') }}:</td>
                                                <td width="40%" class="text-right currency-icons">{{ single_price($orderDetail->tax) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table>
                                            <tr>
                                                <td width="60%" class="bold">{{ translate('Item Total') }}:</td>
                                                <td width="40%" class="text-right currency-icons">
                                                    {{ single_price($orderDetail->price + $orderDetail->tax) }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            @endif
                        </table>
                    </div>
                @endif
            @endforeach
        </div>
        
        <div class="double-divider"></div>
        
        <!-- Summary Section -->
        <div class="section">
            <table>
                <tr>
                    <td class="bold">{{ translate('ORDER SUMMARY') }}</td>
                </tr>
            </table>
            
            <table class="summary-table">
                @if(is_numeric($first_order->gst_amount))
                    <tr>
                        <td width="70%">{{ translate('Sub Total (Taxable)') }}:</td>
                        <td width="30%" class="text-right currency-icons">{{ single_price($order->orderDetails->sum('price') + $order->orderDetails->sum('shipping_cost') - $order->orderDetails->sum('coupon_discount')) }}</td>
                    </tr>
                    <tr>
                        <td>{{ translate('Total GST') }}:</td>
                        <td class="text-right currency-icons">{{ single_price($order->orderDetails->sum('gst_amount')) }}</td>
                    </tr>
                @else
                    <tr>
                        <td width="70%">{{ translate('Sub Total') }}:</td>
                        <td width="30%" class="text-right currency-icons">{{ single_price($order->orderDetails->sum('price')) }}</td>
                    </tr>
                    <tr>
                        <td>{{ translate('Shipping') }}:</td>
                        <td class="text-right currency-icons">{{ single_price($order->orderDetails->sum('shipping_cost')) }}</td>
                    </tr>
                    <tr>
                        <td>{{ translate('Tax') }}:</td>
                        <td class="text-right currency-icons">{{ single_price($order->orderDetails->sum('tax')) }}</td>
                    </tr>
                    @if($order->coupon_discount > 0)
                        <tr>
                            <td>{{ translate('Coupon Discount') }}:</td>
                            <td class="text-right currency-icons">-{{ single_price($order->coupon_discount) }}</td>
                        </tr>
                    @endif
                @endif
            </table>
            
            <div class="double-divider"></div>
            
            <table>
                <tr>
                    <td width="70%" class="bold">{{ translate('GRAND TOTAL') }}</td>
                    <td width="30%" class="text-right currency-icons">{{ single_price($order->grand_total) }}</td>
                </tr>
            </table>
            
        </div>
        
        <!-- Footer -->
        <table class="text-center" style="margin-top: 10px;">
            <tr>
                <td style="font-size: 8px; color: #666;">{{ translate('Thank you for your purchase!') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>