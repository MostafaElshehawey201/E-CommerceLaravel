@include('Master.MasterHeader')


<!-- product section -->
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="text-center col-lg-8 offset-lg-2">
                <div class="section-title">
                    <h3><span class="orange-text">Our</span> Products</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet
                        beatae optio.</p>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($OrdersCart as $Order)
                <div class="text-center col-lg-4 col-md-6">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="single-product.html"><img src="assets/img/products/product-img-1.jpg" alt=""></a>
                        </div>
                        <p class="product-price">Product : {{$Order->name}}</p>
                        <h3> قسم : {{$Order->department->name}}</h3>
                        <h3> الكمية : {{$Order->quantity}}</h3>
                        <h3> السعر  : {{$Order->product->price}}</h3>
                        <h3>  السعر الكي: {{$Order->price}}</h3>

                        <a href="Orders-{{$Order->id}}" class="cart-btn"><i class="fas fa-shopping-cart"></i>فاتورة</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- end product section -->


@include('Master.MasterFooter')
