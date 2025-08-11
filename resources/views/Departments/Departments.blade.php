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
                @foreach ($Departments as $Department)
				<div class="text-center col-lg-4 col-md-6">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="Products-{{$Department->id}}"><img src="{{asset('uploads/image/' . $Department->image)}}" style ="width:200px; height:200px" alt=""></a>                            
						</div>
						<h3>{{$Department->name}}</h3>
						<p class="product-price"><span>{{$Department->description}}</span></p>
						<a href="EditDepartment-{{$Department->id}}" class="cart-btn">تعديل بيانات القسم </a>
					</div>
				</div>
                @endforeach
			</div>
		</div>
	</div>
	<!-- end product section -->


@include("Master.MasterFooter")