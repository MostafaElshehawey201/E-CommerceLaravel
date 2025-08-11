@include('Master.MasterHeader')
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
                            <img src="{{ asset('uploads/imageProducts/' . $ShowProduct->image) }}"
                                style="width:400; height:430px;">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="abt-text">
                            <h2><span class="orange-text">{{ $ShowProduct->name }}</span></h2>
                            <p class="top-sub">{{ $ShowProduct->description }}</p>
                            <h2>Price One Pace <span class="orange-text">{{ $ShowProduct->price }}</span></h2>
                            <p class="top-sub">{{ $ShowProduct->department->name }}</p>
                            <h2>available quantity <span class="orange-text">{{ $ShowProduct->quantity }}</span></h2>

                            <div class="contact-form">
                                <form method="POST" action="CartPost-{{ $ShowProduct->id }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <p>
                                        <input type="text" placeholder="Quantity" name="quantity" id="quantity">
                                    </p>
                                    <input type="hidden" name="token" value="FsWga4&@f6aw" />
                                    <p><input type="submit" value="اضفه المنتج الي السلة"></p>
                                </form>
                                <p>
                                <form method="get" action="PDFCartProduct-{{ $ShowProduct->id }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="token" value="FsWga4&@f6aw" />
                                    <p><input type="submit" value="طباعة فاتورة"></p>
                                </form>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    <!-- end advertisement section -->
</div>

@include('Master.MasterFooter')
