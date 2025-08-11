@include("Master.MasterHeader")


<!-- contact form -->
	<div class="contact-from-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="mb-5 col-lg-8 mb-lg-0">
					<div class="form-title">
						<h2>Have you any question?</h2>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur, ratione! Laboriosam est, assumenda. Perferendis, quo alias quaerat aliquid. Corporis ipsum minus voluptate? Dolore, esse natus!</p>
					</div>
				 	<div id="form_status"></div>
					<div class="contact-form">
						<div class="text-green-500">
							@if(session("success"))
                                {{$message('success')}}
						    @endif
						</div>
						<div class="text-red-600">
							@if(session("error"))
                                {{$message('error')}}
						    @endif
						</div>
						<form method="POST" action="CreateNewDepartments"  enctype="multipart/form-data">
							@csrf
							<p>
								<input type="text" placeholder="اسم القسم" name="name" id="name" value="{{old('name')}}">
								<div class="text-red-950">
									@error("name")
									{{$message}}
									@enderror
								</div> 
							</p>
							<p>
								<input type="file"  name="image">
							</p>
							<p><textarea name="description" id="description" cols="30" rows="10" placeholder="وصف عن القسم">{{old('description')}}</textarea></p>
								<div class="text-red-950">
									@error("description")
									{{$message}}
									@enderror
								</div> 
							<input type="hidden" name="token" value="FsWga4&@f6aw" />
							<p><input type="submit" value="Submit"></p>
						</form>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="contact-form-wrap">
						<div class="contact-form-box">
							<h4><i class="fas fa-map"></i> Shop Address</h4>
							<p>34/8, East Hukupara <br> Gifirtok, Sadan. <br> Country Name</p>
						</div>
						<div class="contact-form-box">
							<h4><i class="far fa-clock"></i> Shop Hours</h4>
							<p>MON - FRIDAY: 8 to 9 PM <br> SAT - SUN: 10 to 8 PM </p>
						</div>
						<div class="contact-form-box">
							<h4><i class="fas fa-address-book"></i> Contact</h4>
							<p>Phone: +00 111 222 3333 <br> Email: support@fruitkha.com</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end contact form -->


@include("Master.MasterFooter")