@include("Master.MasterHeader")
@foreach ($Departments as $Department )
    
@endforeach


<!-- contact form -->
	<div class="contact-from-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="mb-5 col-lg-8 mb-lg-0">
					<div class="form-title">
						<h2>Edit Department : {{$Department->name}}</h2>
					</div>
				 	<div id="form_status"></div>
					<div class="contact-form">
						<div class="text-green-500">
							{{-- @if(session("success"))
                                {{$message('success')}}
						    @endif
						</div>
						<div class="text-red-600">
							@if(session("error"))
                                {{$message('error')}}
						    @endif
						</div> --}}
						<form method="POST" action="UpdateDepartment-{{$Department->id}}"  enctype="multipart/form-data">
							@csrf
							<p>
								<input type="text" placeholder="اسم القسم" name="name" id="name" value="{{$Department->name}}">
								<div class="text-red-950">
									@error("name")
									{{$message}}
									@enderror
								</div> 
							</p>
							<p>
								<input type="file"  name="image">
                                @if ($Department->image)
                                    <div >
                                        <img src="{{asset('uploads/image/'. $Department->image)}}" style="width: 300px ; height: 200px;">
                                    </div>
                                @else
                                   "لاتوجد صورة"
                                @endif
							</p>
							<p><textarea name="description" id="description" cols="30" rows="10" placeholder="وصف عن القسم">{{$Department->description}}</textarea></p>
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
			</div>
		</div>
	</div>
	<!-- end contact form -->


@include("Master.MasterFooter")