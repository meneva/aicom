@extends('backend.layouts.app')
@section('content')

<div class="row gutters-5 ">
    <div class="col-md">
        <div class="custom-plc-size" style="z-index: 9999">
            <!-- up -->
            <div class="row gutters-5 mb-3 px-2">
                <div class="col-xl-6 col-lg-12 col-md-12 mb-2 mb-xl-0">
                    <div class="form-group mb-0">
                        <input class="form-control form-control-sm" type="text" name="keyword"
                            placeholder="{{ translate('Search by Product Name/Barcode') }}"
                            onkeyup="filterProducts()">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-5 col-md-5 col-5">
                    <select name="poscategory" class="form-control form-control-sm aiz-selectpicker"
                        data-live-search="true" onchange="filterProducts()">
                        <option value="">{{ translate('All Categories') }}</option>
                        @foreach (\App\Models\Category::all() as $key => $category)
                            <option value="category-{{ $category->id }}">{{ $category->getTranslation('name') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-2 col-lg-5 col-md-5 col-5">
                    <select name="brand" class="form-control form-control-sm aiz-selectpicker"
                        data-live-search="true" onchange="filterProducts()">
                        <option value="">{{ translate('All Brands') }}</option>
                        @foreach (\App\Models\Brand::all() as $key => $brand)
                            <option value="{{ $brand->id }}">{{ $brand->getTranslation('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-2 col-lg-2 col-md-2 col-2">
                     <a href="javascript:void(0);" onclick="openRightcanvas()" class="d-none d-xl-flex align-items-center justify-content-center w-100 h-100  btn btn-sm btn-primary btn-block has-transition">
                        <span class="pr-2 text-nowrap fs-12">
                            {{ translate('Import Products') }}
                        </span>
                        <span class="flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12">
                            <path id="Path_45216" data-name="Path 45216"
                                d="M141.874-812.13a.706.706,0,0,1-.515-.21.7.7,0,0,1-.212-.514V-817.4h-4.553a.7.7,0,0,1-.514-.209.694.694,0,0,1-.21-.511.706.706,0,0,1,.21-.515.7.7,0,0,1,.514-.212h4.549v-4.557a.7.7,0,0,1,.209-.514.694.694,0,0,1,.511-.21.706.706,0,0,1,.515.21.7.7,0,0,1,.212.514v4.553h4.557a.7.7,0,0,1,.514.208.694.694,0,0,1,.21.511.706.706,0,0,1-.21.515.7.7,0,0,1-.514.212h-4.553v4.553a.7.7,0,0,1-.209.514A.694.694,0,0,1,141.874-812.13Z"
                                transform="translate(-135.87 824.13)" fill="#fff" />
                        </svg>
                        </span>
                    </a>
                     <a href="javascript:void(0);" onclick="openRightcanvas()" class="d-flex d-xl-none align-items-center justify-content-center w-100 h-100  py-2 border border-blue bg-blue text-white fs-14 rounded-1 hov-opacity-70 has-transition">
                        <span class="flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12">
                            <path id="Path_45216" data-name="Path 45216"
                                d="M141.874-812.13a.706.706,0,0,1-.515-.21.7.7,0,0,1-.212-.514V-817.4h-4.553a.7.7,0,0,1-.514-.209.694.694,0,0,1-.21-.511.706.706,0,0,1,.21-.515.7.7,0,0,1,.514-.212h4.549v-4.557a.7.7,0,0,1,.209-.514.694.694,0,0,1,.511-.21.706.706,0,0,1,.515.21.7.7,0,0,1,.212.514v4.553h4.557a.7.7,0,0,1,.514.208.694.694,0,0,1,.21.511.706.706,0,0,1-.21.515.7.7,0,0,1-.514.212h-4.553v4.553a.7.7,0,0,1-.209.514A.694.694,0,0,1,141.874-812.13Z"
                                transform="translate(-135.87 824.13)" fill="#fff" />
                        </svg>
                        </span>
                    </a>

                </div>
            </div>
            <!-- down -->
            <div class="aiz-pos-product-list c-scrollbar-light ">
                <div class="row gutters-5 px-2" id="product-list">
                    <!-- Products will be loaded here -->
                </div>
                <div id="load-more" class="bottom-0 position-absolute d-flex justify-content-center w-100 mb-3">
                    <div class="fs-14 d-inline-block fw-600 btn btn-soft-primary c-pointer"
                        onclick="loadMoreProduct()">
                        {{ translate('Loading..') }}
                    </div>
                </div>
            </div>                           
        </div>
    </div>
    <div class="col-md-auto w-md-210px w-lg-360px w-xl-450px cl-md-w ">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-column">
                    <div class="flex-grow-1">
                        @php
                            $userID = Session::has('pos.user_id') ? Session::get('pos.user_id') : null;
                        @endphp
                        <div class="mt-1">
                            <!-- walk in, facebook, whatsapp Buttons -->
                            <div class="btn-group btn-group-toggle d-flex mb-1 custom-height-group"
                                data-toggle="buttons">
                                <div class="row gutters-5 w-100">
                                    <div class="col-6">
                                        <label
                                            class="btn btn-outline-yellow customer-toggle fs-12 text-nowrap w-100 fs-14"
                                            data-customer="walkin">
                                            <input type="radio" name="customer_type" class="d-none" autocomplete="off">
                                            <i class="las la-user"></i> {{translate('Walk-in')}}
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <label
                                            class="btn btn-outline-primary border customer-toggle fs-12 text-nowrap w-100 fs-14"
                                            data-customer=""> 
                                            <input type="radio" name="customer_type" class="d-none" autocomplete="off">
                                            <i class="las la-registered"></i> {{translate('Registered')}}
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <label class="btn btn-outline-facebook customer-toggle fs-12 w-100 fs-14"
                                            data-customer="facebook">
                                            <input type="radio" name="customer_type" class="d-none" autocomplete="off">
                                            <i class="lab la-facebook"></i> {{translate('Facebook')}}
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <label class="btn btn-outline-whatsapp customer-toggle fs-12 w-100 fs-14"
                                            data-customer="whatsapp">
                                            <input type="radio" name="customer_type" class="d-none" autocomplete="off">
                                            <i class="lab la-whatsapp"></i> {{translate('WhatsApp')}}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="d-flex justify-content-center mb-2">
                                <button type="button" class="d-flex align-items-center justify-content-center rounded-1 bg-white border-0 hov-bg-light has-transition w-30px h-30px">
                                    <img src="{{static_asset('assets/img/chevron_down.svg')}}" alt="Chevron Down">
                                </button>
                            </div> --}}


                            <div class="d-none" id="registered_customer">

                                <div class="flex-row d-flex pos-filter-section" id="pos_exist_customers">
                                    <select name="user_id" class="form-control aiz-selectpicker pos-customer" data-live-search="true" data-selected="{{ $userID }}" title="{{ translate('Registered customer') }}" onchange="getShippingAddressUpdateCartData()">
                                        @foreach ($customers as $key => $customer)
                                            <option value="{{ $customer->id }}" data-contact="{{ $customer->email }}">
                                                {{ $customer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="border-0  btn-light ml-2 mr-0 h-40px w-40px flex-shrink-0 rounded-1 truck-icon-btn"
                                        data-target="#new-customer" data-toggle="modal">
                                        <i class="las la-truck"></i>
                                    </button>
                                </div>

                            </div>
                            
                            <!-- expand in walk in, facebook, whatsapp Buttons -->
                            <div class="customer-form collapse pos-filter-section mt-3 position-absolute z-1 left-0 right-0 px-25px" id="dynamic-customer-form">
                                <form class="form-horizontal" method="POST" enctype="multipart/form-data" id="customer-form" onsubmit="handleSubmit(event)">
                                    @csrf
                                    <input type="hidden" name="order_source" id="order_source" value="">
                                    <input type="hidden" name="customer_id" id="customer_id" value="">

                                    <div class="form-group">
                                        <div class="row">
                                            <label class="col-sm-2 control-label text-nowrap margin-top fs-13" for="phone">{{translate('Phone')}}</label>
                                            <div class="col-sm-10 position-relative">
                                                <input type="number" placeholder="Phone" name="phone" id="phone" class="form-control ml-auto" style="max-width: 95%;" autocomplete="off">
                                                <!-- Suggestion dropdown will appear here -->
                                                <div id="phone-suggestions" class="position-absolute w-100 bg-white border shadow-sm" style="max-height:220px; overflow-y:auto; z-index:1000; display:none; top:100%;"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <label class="col-sm-2 control-label text-nowrap margin-top fs-13" for="email">{{translate('Email')}}</label>
                                            <div class="col-sm-10 position-relative">
                                                <input type="email" placeholder="Email" name="email" id="email" class="form-control ml-auto" style="max-width: 95%;" autocomplete="off">
                                                <div id="email-suggestions" class="position-absolute w-100 bg-white border shadow-sm" style="max-height:220px; overflow-y:auto; z-index:1000; display:none; top:100%;"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <label class="col-sm-2 control-label text-nowrap margin-top fs-13" for="name">{{translate('Name')}}</label>
                                            <div class="col-sm-10">
                                                <input type="text" placeholder="{{translate('Name')}}" name="name" class="form-control ml-auto" style="max-width: 95%;" >
                                            </div>
                                        </div>
                                    </div>

                                    @if(addon_is_activated('gst_system'))
                                        <input type="hidden" name="country_id" value="{{get_active_countries()[0]->id }}">
                                        <input type="hidden" name="state_id" value="{{ get_seller_state() }}">
                                    @endif
                                    
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="col-sm-2 control-label text-nowrap margin-top fs-13" for="address">{{ translate('Address') }} </label>
                                            <div class="col-sm-10">
                                                <textarea placeholder="{{ translate('Type Address') }}" name="address" class="form-control ml-auto" style="max-width: 95%;"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="text-right">
                                        <button type="submit" class="btn btn-primary btn-styled btn-base-1">{{ translate('Save') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="" id="cart-details">
                    <div class="aiz-pos-cart-list mb-3 mt-1 c-scrollbar-light">
                        @php
                            $subtotal = 0;
                            $tax = 0;
                            $carts = get_pos_user_cart();
                            $gst= 0;
                        @endphp
                        @if (count($carts) > 0)
                            <ul class="list-group list-group-flush">
                                @forelse ($carts as $key => $cartItem)
                                    @php
                                        $product = $cartItem->product;
                                        $stock = $cartItem->product->stocks->where('variant', $cartItem['variation'])->first();
                                        $subtotal += cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];
                                        $tax += cart_product_tax($cartItem, $product, false) * $cartItem['quantity'];
                                        if (addon_is_activated('gst_system')) {
                                            $cartCount = count($carts);
                                            $session_discount = Session::get('pos.discount', 0);
                                            $session_shipping = Session::get('pos.shipping', 0);
                                            $gst += pos_cart_product_gst($cartItem, $product, $session_discount/$cartCount, $session_shipping/$cartCount , false);
                                        }
                                        $cartID = $cartItem['id'];
                                    @endphp
                                    <li class="list-group-item pos-list py-0 pl-2">
                                        <div class="row gutters-0 align-items-center">
                                            <div class="col-auto w-60px">
                                                <div class="row no-gutters align-items-center flex-column aiz-plus-minus">
                                                    <button class="btn col-auto btn-icon btn-sm fs-14 hov-bg-light" type="button" data-type="plus" data-field="qty-{{ $cartID }}" @if ($product->digital == 1) disabled @endif>
                                                        <i class="las la-plus"></i>
                                                    </button>
                                                    <input type="text" name="qty-{{ $cartID }}" id="qty-{{ $cartID }}" class="col border-0 text-center flex-grow-1 fs-14 input-number" placeholder="1" value="{{ $cartItem['quantity'] }}" min="{{ $product->min_qty }}" max="{{ $stock->qty }}" onchange="updateQuantity({{ $cartID }})">
                                                    <button class="btn col-auto btn-icon btn-sm fs-14 hov-bg-light" type="button" data-type="minus" data-field="qty-{{ $cartID }}" @if ($product->digital == 1) disabled @endif>
                                                        <i class="las la-minus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col ml-n3">
                                                <div class="text-truncate-2">{{ $product->name }}</div>
                                                <span class="span badge badge-inline fs-12 badge-soft-secondary">{{ $cartItem['variant'] }}</span>
                                            </div>
                                            <div class="col-auto">
                                                <div class="fs-12 opacity-60">{{ single_price($cartItem['price']) }} x {{ $cartItem['quantity'] }}</div>
                                                <div class="fs-15 fw-600">{{ single_price($cartItem['price']*$cartItem['quantity']) }}</div>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button" class="btn btn-circle btn-icon btn-sm btn-soft-danger ml-2 mr-0" onclick="removeFromCart({{ $cartItem->id }})">
                                                    <i class="las la-trash-alt"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li class="list-group-item">
                                        <div class="text-center">
                                            <i class="las la-frown la-3x opacity-50"></i>
                                            <p>{{ translate('No Product Added') }}</p>
                                        </div>
                                    </li>
                                @endforelse
                            </ul>
                        @else
                            <div class="text-center">
                                <i class="las la-frown la-3x opacity-50"></i>
                                <p>{{ translate('No Product Added') }}</p>
                            </div>
                        @endif
                    </div>
                    <div>
                        <div class="d-flex justify-content-between fw-600 mb-2 opacity-70">
                            <span>{{translate('Sub Total')}}</span>
                            <span>{{ single_price($subtotal) }}</span>
                        </div>
                        @if(!addon_is_activated('gst_system'))
                        <div class="d-flex justify-content-between fw-600 mb-2 opacity-70">
                            <span>{{translate('Tax')}}</span>
                            <span>{{ single_price($tax) }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between fw-600 mb-2 opacity-70">
                            <span>{{translate('Shipping')}}</span>
                            <span>{{ single_price(Session::get('pos.shipping', 0)) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-600 mb-2 opacity-70">
                            <span>{{translate('Discount')}}</span>
                            <span>{{ single_price(Session::get('pos.discount', 0)) }}</span>
                        </div>
                        @if(addon_is_activated('gst_system'))
                        <div class="d-flex justify-content-between fw-600 mb-2 opacity-70">
                            
                            <span>{{translate('GST')}}</span>
                            <span>{{ single_price($gst) }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between fw-600 fs-18 border-top pt-2">
                            <span>{{ translate('Total') }}</span>
                            <span>{{ single_price($subtotal+$tax+$gst+Session::get('pos.shipping', 0) - Session::get('pos.discount', 0)) }}</span>
                        </div>
                    </div>
                </div>

                <div class="pos-footer mar-btm mt-2">
                    <div class="d-flex flex-column flex-md-row justify-content-between">
                        <div class="d-flex w-100 mr-3">
                            <div class="dropdown mr-3 ml-0 dropup w-100">
                                <button class="btn btn-outline-dark btn-styled dropdown-toggle w-100 d-flex align-items-center justify-content-between" type="button" data-toggle="dropdown">
                                    {{translate('Shipping')}}
                                </button>
                                <div class="dropdown-menu p-3 dropdown-menu-lg">
                                    <div class="input-group">
                                        <input type="number" min="0" placeholder="Amount" name="shipping" class="form-control" value="{{ Session::get('pos.shipping', 0) }}" required onchange="setShipping()">
                                        <div class="input-group-append">
                                            <span class="input-group-text">{{ translate('Flat') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown dropup w-100">
                                <button class="btn btn-outline-dark btn-styled dropdown-toggle w-100 d-flex align-items-center justify-content-between" type="button" data-toggle="dropdown">
                                    {{translate('Discount')}}
                                </button>
                                <div class="dropdown-menu p-3 dropdown-menu-lg">
                                    <div class="input-group">
                                        <input type="number" min="0" placeholder="Amount" name="discount" class="form-control" value="{{ Session::get('pos.discount', 0) }}" required onchange="setDiscount()">
                                        <div class="input-group-append">
                                            <span class="input-group-text">{{ translate('Flat') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="my-2 my-md-0 w-100">
                            <button type="button" class="btn btn-primary btn-block" onclick="orderConfirmation()">{{ translate('Place Order') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('modal')
    <!-- Address Modal -->
    <div id="new-customer" class="modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom" role="document">
            <div class="modal-content">
                <div class="modal-header bord-btm">
                    <h4 class="modal-title h6">{{translate('Shipping Address')}}</h4>
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                </div>
                <form id="shipping_form">
                    <div class="modal-body" id="shipping_address">


                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-styled btn-base-3" data-dismiss="modal" id="close-button">{{translate('Close')}}</button>
                    <button type="button" class="btn btn-primary btn-styled btn-base-1" id="confirm-address" data-dismiss="modal">{{translate('Confirm')}}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Change Customer Confirmation Modal--}}
    <div id="change-customer" class="modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom" role="document">
            <div class="modal-content">
                <div class="modal-header bord-btm">
                    <h4 class="modal-title h6">{{translate('Change Customer Confirmation')}}</h4>
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                </div>
                <form id="shipping_form">
                    <div class="modal-body">
                        <p class="mt-1 fs-14">{{translate('If you have cart data and change customers, cart data for the previous customer will be removed.')}}</p>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-styled btn-base-3" data-dismiss="modal" id="close-button">{{ translate('Close')}}</button>
                    <button type="button" class="btn btn-primary btn-styled btn-base-1" onclick="updateSessionUserCartData()" data-dismiss="modal">{{translate('Confirm')}}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- new address modal -->
    <div id="new-address-modal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom" role="document">
            <div class="modal-content">
                <div class="modal-header bord-btm">
                    <h4 class="modal-title h6">{{translate('Shipping Address')}}</h4>
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                </div>
                <form class="form-horizontal" action="{{ route('addresses.store') }}" method="POST" enctype="multipart/form-data">
                	@csrf
                    <div class="modal-body">
                        <input type="hidden" name="customer_id" id="set_customer_id" value="">
                        <div class="form-group">
                            <div class=" row">
                                <label class="col-sm-2 control-label" for="address">{{translate('Address')}}</label>
                                <div class="col-sm-10">
                                    <textarea placeholder="{{translate('Address')}}" id="address" name="address" class="form-control" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class=" row">
                                <label class="col-sm-2 control-label">{{translate('Country')}}</label>
                                <div class="col-sm-10">
                                    <select class="form-control aiz-selectpicker" data-live-search="true" data-placeholder="{{ translate('Select your country') }}" name="country_id" required>
                                        <option value="">{{ translate('Select your country') }}</option>
                                        @foreach (\App\Models\Country::where('status', 1)->get() as $key => $country)
                                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-sm-2 control-label">
                                    <label>{{ translate('State')}}</label>
                                </div>
                                <div class="col-sm-10">
                                    <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="state_id" required>
                        
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-sm-2">
                                    <label>{{ translate('City')}}</label>
                                </div>
                                <div class="col-sm-10">
                                    <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="city_id" required>
                        
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class=" row">
                                <label class="col-sm-2 control-label" for="postal_code">{{translate('Postal code')}}</label>
                                <div class="col-sm-10">
                                    <input type="number" min="0" placeholder="{{translate('Postal code')}}" id="postal_code" name="postal_code" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class=" row">
                                <label class="col-sm-2 control-label" for="phone">{{translate('Phone')}}</label>
                                <div class="col-sm-10">
                                    <input type="number" min="0" placeholder="{{translate('Phone')}}" id="phone" name="phone" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-styled btn-base-3" data-dismiss="modal">{{translate('Close')}}</button>
                        <button type="submit" class="btn btn-primary btn-styled btn-base-1">{{translate('Save')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="order-confirm" class="modal fade">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom modal-xl">
            <div class="modal-content" id="variants">
                <div class="modal-header bord-btm">
                    <h4 class="modal-title h6">{{translate('Order Summary')}}</h4>
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body" id="order-confirmation">
                    <div class="p-4 text-center">
                        <i class="las la-spinner la-spin la-3x"></i>
                    </div>
                </div>
                <div class="modal-footer pr-0">
                    <div class="col-xl-6 justify-content-end pl-xl-4">
                        <div class="row gutters-5 w-100">
                            <div class="col-md-3 col-3">
                                <button type="button" class="btn btn-outline-dark btn-styled w-100" data-dismiss="modal">{{ translate('Close') }}</button>
                            </div>
                            @if (addon_is_activated('offline_payment'))
                            <div class="col-md-3 col-3">
                                <button type="button" onclick="oflinePayment()" class="btn btn-outline-dark btn-styled w-100">{{ translate('Offline') }}</button>
                            </div>
                             @endif
                            <div class="col-md-3 col-3">
                                <button type="button" onclick="submitOrder('cash_on_delivery')" class="btn btn-outline-dark btn-styled w-100">{{ translate('COD') }}</button>
                            </div>
                            <div class="col-md-3 col-3">
                                <button type="button" id="confirm-btn" onclick="submitOrder('cash')" class="btn btn-base-1 btn-success w-100">{{ translate('Cash') }}</button>
                            </div>
                            {{-- <div class="col-md-3 col-3">
                                <button type="button" class="btn btn-primary d-none w-100" id="offline-btn" onclick="openOfflineReceiptModal()">
                                    {{ translate('Confirm with Receipt') }}
                                </button>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Offline Payment Modal --}}
    <div id="offlin_payment" class="modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom" role="document">
            <div class="modal-content">
                <div class="modal-header bord-btm">
                    <h4 class="modal-title h6">{{translate('Offline Payment Info')}}</h4>
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class=" row">
                            <label class="col-sm-3 control-label" for="offline_payment_method">{{translate('Payment Method')}}</label>
                            <div class="col-sm-9">
                                <input placeholder="{{translate('Name')}}" id="offline_payment_method" name="offline_payment_method" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class=" row">
                            <label class="col-sm-3 control-label" for="offline_payment_amount">{{ translate('Amount') }}</label>
                            <div class="col-sm-9">
                                <input placeholder="{{translate('Amount')}}" id="offline_payment_amount_1" name="offline_payment_amount" class="form-control" readonly required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <label class="col-sm-3 control-label" for="trx_id">{{translate('Transaction ID')}}</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control mb-3" id="trx_id" name="trx_id" placeholder="{{ translate('Transaction ID') }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Payment Proof') }}</label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose image') }}</div>
                                <input type="hidden" name="payment_proof_1" class="selected-files">
                            </div>
                            <div class="file-preview box sm">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-base-3" data-dismiss="modal">{{translate('Close')}}</button>
                    <button type="button" onclick="submitOrder('offline_payment')" class="btn btn-styled btn-base-1 btn-success">{{translate('Confirm')}}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Offline Payment Modal (Fresh Version, Bootstrap 4) -->
    <div id="offline_payment_modal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom" role="document">
            <div class="modal-content">
                <div class="modal-header bord-btm">
                    <h4 class="modal-title h6">{{ translate('Offline Payment Info') }}</h4>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <!-- Payment Method -->
                    <div class="form-group row">
                        <label class="col-sm-3 control-label" for="offline_payment_method">
                            {{ translate('Payment Method') }}
                        </label>
                        <div class="col-sm-9">
                            <input type="text" placeholder="{{ translate('Name') }}" id="offline_payment_method"
                                name="offline_payment_method" class="form-control" required>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div class="form-group row">
                        <label class="col-sm-3 control-label" for="offline_payment_amount">
                            {{ translate('Amount') }}
                        </label>
                        <div class="col-sm-9">
                            <input placeholder="{{ translate('Amount') }}" id="offline_payment_amount_2"
                                name="offline_payment_amount" class="form-control" readonly required>
                        </div>
                    </div>

                    <!-- Payment Proof -->
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">{{ translate('Payment Proof') }}</label>
                        <div class="col-sm-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">
                                        {{ translate('Browse') }}
                                    </div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose image') }}</div>
                                <input type="hidden" name="payment_proof_2" class="selected-files">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-base-3" data-dismiss="modal">
                        {{ translate('Close') }}
                    </button>
                    <button type="button" onclick="submitOrder('offline_payment')"
                        class="btn btn-styled btn-base-1 btn-success">
                        {{ translate('Confirm') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Offcanvas -->
    <div id="rightOffcanvas" class="right-offcanvas-lg position-fixed top-0 fullscreen bg-white  py-20px z-1045">
        
        <!-- content will here -->
         @include('offcanvas.products_select_right_canvas')

    </div>
    <!-- Overlay -->
    <div id="rightOffcanvasOverlay" class="position-fixed top-0 left-0 h-100 w-100"></div>

    @include('modals.loading_modal')
@endsection



@section('script')
    <script type="text/javascript">
        var products = null;

        $(document).ready(function(){
            $('body').addClass('side-menu-closed');
            $('#product-list').on('click','.add-plus:not(.c-not-allowed)',function(){
                var stock_id = $(this).data('stock-id');
                var userId = $('select[name=user_id]').val();
                $.post('{{ route('pos.addToCart') }}',{_token:AIZ.data.csrf, stock_id:stock_id}, function(data){
                    if(data.success == 1){
                        updateCart(data.view);
                    }else{
                        AIZ.plugins.notify('danger', data.message);
                    }
                });
            });
            filterProducts();
            getShippingAddress();
        });

        $("#confirm-address").click(function (){
            var data = new FormData($('#shipping_form')[0]);
            $.ajax({
                headers: { 'X-CSRF-TOKEN': AIZ.data.csrf },
                method: "POST",
                url: "{{route('pos.set-shipping-address')}}",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (data) { }
            });
        });

        function updateCart(data){
            $('#cart-details').html(data);
            AIZ.extra.plusMinus();
        }

        function filterProducts(){
            var keyword = $('input[name=keyword]').val();
            var category = $('select[name=poscategory]').val();
            var brand = $('select[name=brand]').val();
            $.get('{{ route('pos.search_product') }}',{keyword:keyword, category:category, brand:brand}, function(data){
                products = data;
                $('#product-list').html(null);
                setProductList(data);
            });
        }

        function loadMoreProduct(){
            if (!products || !products.links || !products.links.next) return;
            window.isLoadingMore = true;
            $('#load-more').find('.btn').html('{{ translate('Loading..') }}');
            var keyword = $('input[name=keyword]').val();
            var category = $('select[name=poscategory]').val();
            var brand = $('select[name=brand]').val();
            $.get(products.links.next, {keyword, category, brand})
                .done(function(data){
                    products = data;
                    setProductList(data);
                    if (!products.links.next) $('#load-more').hide();
                })
                .fail(function(err){ console.error('loadMoreProduct failed', err); })
                .always(function(){
                    window.isLoadingMore = false;
                    $('#load-more').find('.btn').html('{{ translate('Load More') }}');
                });
        }

        function setProductList(data){
            for (var i = 0; i < data.data.length; i++) {
                $('#product-list').append(
                    `<div class="col-xxl-2 col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 mb-0">
                        <div class="card bg-white c-pointer product-card hov-container">
                            <div class="position-relative d-flex justify-content-center  h-100px h-md-130px h-lg-150px">
                                ${data.data[i].digital == 0 
                                    ? `<span class="absolute-top-left mt-2 ml-2 mr-0">
                                        ${data.data[i].qty > 0
                                            ? `<span class="badge badge-inline badge-success fs-13">{{ translate('In stock') }}`
                                            : `<span class="badge badge-inline badge-danger fs-13">{{ translate('Out of stock') }}` }
                                        : ${data.data[i].qty}</span>
                                      </span>`
                                    : ''
                                }
                                ${data.data[i].variant != null && data.data[i].variant !== ''
                                    ? `
                                        <div class="badge badge-inline badge-warning absolute-bottom-left mb-2 w-100">
                                            <span class="d-block fs-13 text-truncate">
                                                ${data.data[i].variant}
                                            </span>
                                        </div>
                                    `
                                    : ''
                                }
                                <img src="${data.data[i].thumbnail_image}" class="card-img-top img-fit w-100 h-100">
                            </div>
                            <div class="card-body p-2 p-xl-3">
                                <div class="text-truncate fs-13 mb-1">${data.data[i].name}</div>
                                <div class="fw-600 mb-0">
                                    ${data.data[i].price != data.data[i].base_price
                                        ? `<del class="mr-2 ml-0 ">${data.data[i].base_price}</del><span>${data.data[i].price}</span>`
                                        : `<span>${data.data[i].base_price}</span>`
                                    }
                                </div>
                            </div>
                            <div class="add-plus absolute-full rounded overflow-hidden hov-box ${(data.data[i].digital == 0 && data.data[i].qty <= 0) ? 'c-not-allowed' : '' }" data-stock-id="${data.data[i].stock_id}">
                                <div class="absolute-full bg-dark opacity-50"></div>
                                <i class="las la-plus absolute-center la-6x text-white"></i>
                            </div>
                        </div>
                    </div>`
                );
            }
            if (data.links.next != null) {
                $('#load-more').find('.btn').html('{{ translate('Load More') }}');
            } else {
                $('#load-more').find('.btn').html('{{ translate('Nothing more found') }}');
            }
        }

        function removeFromCart(id){
            $.post('{{ route('pos.removeFromCart') }}', {_token:AIZ.data.csrf, id:id}, function(data){
                updateCart(data);
            });
        }

        function updateQuantity(cartId){
            $.post('{{ route('pos.updateQuantity') }}',{_token:AIZ.data.csrf, cartId:cartId, quantity: $('#qty-'+cartId).val()}, function(data){
                if(data.success == 1){
                    updateCart(data.view);
                }else{
                    AIZ.plugins.notify('danger', data.message);
                }
            });
        }

        function setDiscount(){
            var discount = $('input[name=discount]').val();
            $.post('{{ route('pos.setDiscount') }}',{_token:AIZ.data.csrf, discount:discount}, function(data){
                updateCart(data);
            });
        }

        function setShipping(){
            var shipping = $('input[name=shipping]').val();
            $.post('{{ route('pos.setShipping') }}',{_token:AIZ.data.csrf, shipping:shipping}, function(data){
                updateCart(data);
            });
        }

        function getShippingAddressUpdateCartData(){
            getShippingAddress();
            var $userID = '{{ $userID }}';
            if(!$userID){
                updateSessionUserCartData();
            } else {
                $('#change-customer').modal('show');
            }
        }

        function getShippingAddress(){
            $.post('{{ route('pos.getShippingAddress') }}',{_token:AIZ.data.csrf, id:$('select[name=user_id]').val()}, function(data){
                $('#shipping_address').html(data);
            });
        }

        function updateSessionUserCartData(){
            $.post('{{ route('pos.updateSessionUserCartData') }}',{_token:AIZ.data.csrf, userId:$('select[name=user_id]').val()}, function(data){
                updateCart(data);
            });
        }

        function add_new_address(){
            var customer_id = $('#customer_id').val();
            $('#set_customer_id').val(customer_id);
            $('#new-address-modal').modal('show');
            $("#close-button").click();
        }

        function orderConfirmation(){
            const btn = $('.pos-footer button[onclick="orderConfirmation()"]');
            if (btn.prop('disabled')) return;
            btn.prop('disabled', true);
            $('#order-confirmation').html(`<div class="p-4 text-center"><i class="las la-spinner la-spin la-3x"></i></div>`);
            $('#order-confirm').modal('show');
            $.post('{{ route('pos.getOrderSummary') }}',{_token:AIZ.data.csrf})
                .done(function(data){ $('#order-confirmation').html(data); })
                .fail(function(){ AIZ.plugins.notify('danger', '{{ translate("Failed to load summary") }}'); })
                .always(function(){ btn.prop('disabled', false); });
        }

        function oflinePayment() {
            var totalPrice = $('#total_price').val();
            $('#offline_payment_amount_1').val(totalPrice);
            $('#offlin_payment').modal('show');
        }

        function submitOrder(payment_type){


            const $buttons = $('#order-confirm .modal-footer button, #offlin_payment .modal-footer button, #offline_payment_modal .modal-footer button');
            if ($buttons.filter(':disabled').length > 0) return;
            $buttons.prop('disabled', true);

            var user_id = $('select[name=user_id]').val();
            var shipping_address = $('input[name=address_id]:checked').val();
            var shipping = $('input[name=shipping]').val();
            var discount = $('input[name=discount]').val();
            var offline_payment_method = $('input[name=offline_payment_method]').val();
            var offline_payment_amount = $('input[name=offline_payment_amount]').val();
            var offline_trx_id = $('input[name=trx_id]').val();
            var offline_payment_proof = $('input[name=payment_proof_1]').val() || $('input[name=payment_proof_2]').val();
            $('#loading-modal').modal({
                backdrop: 'static',
                keyboard: false,
                show: false
            });

            $('#loading-modal').modal('show');

            $.post('{{ route('pos.order_place') }}',{
                _token: AIZ.data.csrf,
                user_id: user_id,
                shipping_address: shipping_address,
                payment_type: payment_type,
                shipping: shipping,
                discount: discount,
                offline_payment_method: offline_payment_method,
                offline_payment_amount: offline_payment_amount,
                offline_trx_id: offline_trx_id,
                offline_payment_proof: offline_payment_proof
            })
            .done(function(data) {
                $('#loading-modal').modal('hide');
                if(data.success == 1){
                    AIZ.plugins.notify('success', data.message);
                    location.reload();
                } else {
                    location.reload();
                    AIZ.plugins.notify('danger', data.message);
                }
            })
            .fail(function(){ AIZ.plugins.notify('danger', '{{ translate("Submission failed") }}'); })
            .always(function(){ $buttons.prop('disabled', false); });
        }

        // address
        $(document).on('change', '[name=country_id]', function() {
            get_states($(this).val());
        });
        $(document).on('change', '[name=state_id]', function() {
            get_city($(this).val());
        });

        function get_states(country_id) {
            $('[name="state_id"]').html("");
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{route('get-state')}}",
                type: 'POST',
                data: { country_id: country_id },
                success: function (response) {
                    var obj = JSON.parse(response);
                    if(obj != '') {
                        $('[name="state_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }

        function get_city(state_id) {
            $('[name="city_id"]').html("");
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{route('get-city')}}",
                type: 'POST',
                data: { state_id: state_id },
                success: function (response) {
                    var obj = JSON.parse(response);
                    if(obj != '') {
                        $('[name="city_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }

        // Customer type toggle (Walk-in / Facebook / WhatsApp)
       
        $(document).ready(function() {

            $('.customer-toggle[data-customer="walkin"]')
                .addClass('active')
                .find('input[type="radio"]')
                .prop('checked', true);

            $('#order_source').val('walkin');
            
            $('select[name="user_id"].pos-customer').val('').trigger('change');

            const customerButtons = $('.customer-toggle');
            const customerForms = $('.customer-form');
            const customerSelect = $('.pos-customer');

            let activeCustomer = null;
            let animating = false;
            customerForms.collapse('hide');

            customerSelect.on('change', function() {
                if (!this.value) {
                    customerButtons.removeClass('active');
                    customerForms.collapse('hide');
                    activeCustomer = null;
                }
            });

            customerButtons.on('click', function(e) {
                e.preventDefault();
                if (animating) return;

                const $this = $(this);
                const selected = $this.data('customer');
                const dynamicForm = $('#dynamic-customer-form');
                const orderSourceInput = $('#order_source');
                const radio = $this.find("input[type='radio']");

                if (activeCustomer === selected) {
                    $this.removeClass('active');
                    radio.prop('checked', false);
                    dynamicForm.collapse('hide');
                    activeCustomer = null;
                    //if (selected === 'walkin') offlineBtn.addClass('d-none');
                    return;
                }

                animating = true;
                orderSourceInput.val(selected);
                customerButtons.removeClass('active').find("input[type='radio']").prop('checked', false);
                $this.addClass('active');
                radio.prop('checked', true);
                if (dynamicForm.hasClass('show')) {
                    activeCustomer = selected;
                    // if (selected === 'walkin') offlineBtn.addClass('d-none');
                    // else offlineBtn.removeClass('d-none');
                    animating = false;
                } else if((selected === 'walkin' || selected === 'facebook' || selected === 'whatsapp') ) {
                    dynamicForm.collapse('show');
                    activeCustomer = selected;
                    dynamicForm.one('shown.bs.collapse', function() { animating = false; });
                    
                }else{
                    activeCustomer = selected;
                    animating = false;
                }

                if (selected === '') {
                     $('#registered_customer').removeClass('d-none');
                     customerForms.collapse('hide');
                }else{
                    $('#registered_customer').addClass('d-none');
                }
            });

            $('.customer-toggle.active').click();
        });

        // Infinite scroll for products
        document.documentElement.style.overflowY = 'scroll';
        window.isLoadingMore = false;

        $(function() {
            var $container = $('.aiz-pos-product-list');
            $container.on('scroll', function() {
                var el = $container[0];
                var nearBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 150;
                if (nearBottom && products && products.links && products.links.next && !window.isLoadingMore) {
                    loadMoreProduct();
                }
            });
        });

        
        //  FORM SUBMIT & REAL-TIME PHONE/EMAIL SEARCH WITH SUGGESTIONS
        

        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        const searchCustomers = debounce(function(field, value) {
            if (value.length < 3) {
                hideSuggestions(field);
                return;
            }

            $.ajax({
                url: '{{ route("pos.search-customers") }}',
                method: 'GET',
                data: { field: field, q: value.trim() },
                success: function(response) {
                    if (response.success && response.customers?.length > 0) {
                        showSuggestions(field, response.customers);
                    } else {
                        hideSuggestions(field);
                    }
                },
                error: function() {
                    hideSuggestions(field);
                }
            });
        }, 350);

        function showSuggestions(field, customers) {
            const container = document.getElementById(field + '-suggestions');
            if (!container) return;
            container.innerHTML = '';

            customers.forEach(c => {
                const div = document.createElement('div');
                div.className = 'p-2 border-bottom hover-bg-light c-pointer';
                div.style.cursor = 'pointer';
                div.innerHTML = `
                    <strong>${c.name || 'No name'}</strong><br>
                    <small class="text-muted">
                        ${c.phone ? 'Phone: ' + c.phone : ''} 
                        ${c.email ? ' | Email: ' + c.email : ''}
                    </small>
                `;
                div.onclick = () => {
                    selectCustomer(c);
                    hideSuggestions(field);
                };
                container.appendChild(div);
            });

            container.style.display = 'block';
        }

        function hideSuggestions(field) {
            const el = document.getElementById(field + '-suggestions');
            if (el) el.style.display = 'none';
        }

        function selectCustomer(customer) {
            //$('input[name="name"]').val(customer.name || '');
            $('input[name="phone"]').val(customer.phone || '');
            $('input[name="email"]').val(customer.email || '');
            $('#customer_id').val(customer.id || '');

            // Update the main registered customer SELECT
            const $select = $('select[name="user_id"].pos-customer');
            
            if ($select.find(`option[value="${customer.id}"]`).length === 0) {
                $select.append(
                    `<option value="${customer.id}" data-contact="${customer.email || ''}">
                        ${customer.name || 'Unnamed Customer'}
                    </option>`
                );
                if (typeof AIZ !== 'undefined' && AIZ.plugins && AIZ.plugins.bootstrapSelect) {
                    AIZ.plugins.bootstrapSelect('refresh');
                }
            }
            $('#registered_customer').removeClass('d-none');
            $select.val(customer.id).trigger('change');

            hideSuggestions('phone');
            hideSuggestions('email');
        }

        function handleSubmit(e) {
            e.preventDefault();
            const $form = $(e.target); 
            
            const phone = $form.find('input[name="phone"]').val().trim();
            const email = $form.find('input[name="email"]').val().trim();
            const order_source = $form.find('#order_source').val();
            const submitBtn = $form.find('button[type="submit"]');
            if (!phone && !email) {
                AIZ.plugins.notify('danger', '{{ translate("Please provide either a Phone number or an Email.") }}');
                
                $form.find('input[name="phone"], input[name="email"]').addClass('border-danger');
                return; 
            } else {
                $form.find('input[name="phone"], input[name="email"]').removeClass('border-danger');
            }

            if (submitBtn.prop('disabled') || !order_source) return;
            submitBtn.prop('disabled', true);

            const formData = new FormData(e.target);

            $.ajax({
                url: '{{ route("pos.set-shipping-address") }}',
                method: 'POST',
                data: formData,
                headers: { 'X-CSRF-TOKEN': AIZ.data.csrf },
                processData: false,
                contentType: false,
                success: function(response) {
                    AIZ.plugins.notify('success', '{{ translate("Customer & address saved.") }}');
                    $('#dynamic-customer-form').collapse('hide');
                    
                    var selected = $('select[name="user_id"].pos-customer').val();

                    if (selected) {
                        $('select[name="user_id"].pos-customer').val('').trigger('change');
                    }
                    //form.reset();
                },
                error: function(xhr) {
                    let errorMsg = '{{ translate("Something went wrong") }}';
                    if (xhr.responseJSON?.message) errorMsg = xhr.responseJSON.message;
                    AIZ.plugins.notify('danger', errorMsg);
                },
                complete: function() {
                    submitBtn.prop('disabled', false);
                }
            });
        }

        // ────────────────────────────────────────────────
        //  INPUT LISTENERS – PHONE & EMAIL (updated email logic)
        // ────────────────────────────────────────────────

        $(document).ready(function () {
            // Phone: clean digits, search after 9+
            $('#phone').on('input', function() {
                const val = $(this).val().trim().replace(/\D/g, '');
                if (val.length >= 9) {
                    searchCustomers('phone', val);
                } else {
                    hideSuggestions('phone');
                }
            });

            // Email: only search AFTER @ + at least 2 characters after @
            $('#email').on('input', function() {
                const val = $(this).val().trim();

                if (!val.includes('@')) {
                    hideSuggestions('email');
                    return;
                }

                const parts = val.split('@');
                if (parts.length !== 2 || parts[1].length < 2) {
                    hideSuggestions('email');
                    return;
                }

                searchCustomers('email', val);
            });

            // Hide when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#phone, #email, #phone-suggestions, #email-suggestions').length) {
                    hideSuggestions('phone');
                    hideSuggestions('email');
                }
            });
            @if(get_active_countries()->count() == 1)
                get_states({{ get_active_countries()->first()->id }});
            @endif
        });

        function filterProductByCategory() {
            var searchKey = $('input[name=search_product_keyword]').val();
            var selectedCategory = $('select[name=selected_Products_category]').val();
            $.post('{{ route('admin.pos.products.search') }}', { _token: AIZ.data.csrf, product_id: null, search_key:searchKey, category:selectedCategory, product_type:"physical",single_select: 0 }, function(data){
                $('#products-list').html(data);
                AIZ.plugins.sectionFooTable('#products-list');
            });
        }

        function updateProductInPOS(productId = null, type = null) {
        let selectedProductIds = [];
        $('.product-select:checked').each(function () {
            selectedProductIds.push($(this).val());
        });

        if (selectedProductIds.length === 0) {
            AIZ.plugins.notify('warning', 'Please select at least 1 product');
            return;
        }
        const addPosProductUrl = "{{ route('admin.pos.products.update', ':ids') }}";

        $.ajax({
            url: addPosProductUrl,
            method: 'POST',
            data: {
                _token: AIZ.data.csrf,
                ids: selectedProductIds,
                pos:1
            },
            success: function(response) {
                if (response.success) {
                    AIZ.plugins.notify('success', response.message);
                } else {
                    AIZ.plugins.notify('danger', response.message);
                    return;
                }
                filterProducts();
                closeRightcanvas();
                
            },
            error: function(xhr) {
                closeRightcanvas();
                AIZ.plugins.notify('danger', 'Something went wrong');
            }
        });

    }

    // Right Offcanvas JS Start
        const rightOffcanvas = document.getElementById('rightOffcanvas');
        const overlay = document.getElementById('rightOffcanvasOverlay');
        function openRightcanvas() {
            rightOffcanvas.classList.add('active');
            overlay.classList.add('active');
            document.body.classList.add('body-no-scroll');
                $('#rightOffcanvas .action-btn').text("{{ translate('Add') }}").attr('onclick', 'updateProductInPOS()');
        }
        // Close function
        function closeRightcanvas() {
            rightOffcanvas.classList.remove('active');
            overlay.classList.remove('active');
            document.body.classList.remove('body-no-scroll');
            $('#products-list').html('');
            $('select[name=selected_Products_category]').val('');
            $('.right-offcanvas-body .filter-option-inner-inner').text('{{ translate('Choose Category') }}');
        }
        function closeOffcanvas() {
            closeRightcanvas();
        }

        if (overlay) {
            overlay.addEventListener('click', closeRightcanvas);
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeRightcanvas();
        });
    </script>
@endsection