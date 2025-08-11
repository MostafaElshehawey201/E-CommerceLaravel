@include("Master.MasterHeader")


<!-- product section -->
	<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="text-center col-lg-8 offset-lg-2">
					<div class="section-title">	
						<h3><span class="orange-text">Our</span> Products</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
					</div>
				</div>
			</div>

			<div class="row">
                @foreach ($products as $product)
				<div class="text-center col-lg-4 col-md-6">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="single-product.html"><img src="{{asset('uploads/imageProducts/' . $product->image)}}" style ="width:200px; height:200px" alt=""></a>                            

						</div>
						<h3>{{$product->name}}</h3>
						<p class="product-price"><span>{{$product->department->name}}</span></p>
					    <p>
						    <a href="EditDepartment-{{$product->id}}" class="cart-btn">حذف بيانات المنتج </a>
                            <a href="ShowOneProduct-{{$product->id}}" class="cart-btn">عرض بيانات المنتج </a>
						</p>
						<p>
							<a href="EditProduct-{{$product->id}}" class="cart-btn">تعديل بيانات المنتج </a>
						    <a href="Cart-{{$product->id}}" class="cart-btn">  اضفة منتج الي السلة </a>
						</p>
					</div>
				</div>
                @endforeach
			</div>
		</div>
	</div>
	<!-- end product section -->


@include("Master.MasterFooter")