@include("Master.MasterHeader")
<div>
    ...
</div>

<div>
    @foreach ($ShowOneProduct as $ShowProduct)
    <!-- advertisement section -->
	<div class="abt-section mb-150">
        <div class="container">
			<div class="row">
                <div class="col-lg-6 col-md-12">
					<div>
                        <img src="{{asset('uploads/imageProducts/'.$ShowProduct->image)}}" style="width:400; height:430px;">
                    </div>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="abt-text">
						<h2><span class="orange-text">{{$ShowProduct->name}}</span></h2>
						<p class="top-sub">{{$ShowProduct->description}}</p>
						<h2>Price <span class="orange-text">{{$ShowProduct->price}}</span></h2>
						<h2>Quantity <span class="orange-text">{{$ShowProduct->quantity}}</span></h2>
                        <p class="top-sub">{{$ShowProduct->department->name}}</p>
						<a href="about.html" class="mt-4 boxed-btn">know more</a>
					</div>
				</div>
			</div>
		</div>
	</div>
    @endforeach
	<!-- end advertisement section -->
</div>

@include("Master.MasterFooter")