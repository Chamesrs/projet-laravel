@include('users.header')

         <!-- banner section end -->
      </div>
      <!-- banner bg main end -->

      <!-- electronic section start -->
      <div class="fashion_section">
         <div id="electronic_main_slider" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">

               <div class="carousel-item active">
                  <div class="container">
                     
                     <div class="fashion_section_2">
                        <div class="row">
                        <form action="{{route('pricefilter')}}" method="GET">
                              <div>
                                 <h4>chercher selon Prix : </h4>
                              <input type="number" class="form-control" placeholder="Min Price" id="min_price" name="min_price" value="{{request('min_price')}}"><br>
                        <input type="number" class="form-control" placeholder="Max price" id="min_price" name="max_price" value="{{request('max_price')}}"><br>
                        <button class="btn btn-secondary" type="submit" style="background-color: #f26522; border-color:#f26522 " >
                           <i class="fa fa-search"></i> rechercher
                           </button>
                              </div>
                           </form>
                            @foreach($produits as $prod)
                           <div class="col-lg-4 col-sm-4">
                          
                              <div class="box_main">
                                 <h4 class="shirt_text">{{$prod->name}}</h4>
                                 <p class="price_text">Start Price  <span style="color: #262626;">{{$prod->price}} DT</span></p>
                                 <div class="electronic_img"><img height="100" style="background-repeat:no-repeat;
                                 background-position:50% 50%;
                                 background-size:cover;
                                 width:300px;
                                 height:300px;"
                                 
                                 src="{{asset('uploads')}}/{{$prod->photo}}"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt"><a href="#">Buy Now</a></div>
                                    <input type="hidden" name="id_produit"value="{{$prod->id}}">
                                    <div class="seemore_bt"><a href="/detailsProduct/{{$prod->id}}">See More</a></div>
                                 </div>
                              </div>
                           </div>
                           @endforeach
                           
                           
                        </div>
                     </div>
                  </div>
               </div>
              
            </div>
            
    
            <a class="carousel-control-prev" href="#main_slider" role="button" data-slide="prev">
            <i class="fa fa-angle-left"></i>
            </a>
            <a class="carousel-control-next" href="#main_slider" role="button" data-slide="next">
            <i class="fa fa-angle-right"></i>
            </a>
         </div>
      </div>
@include('users.footer')