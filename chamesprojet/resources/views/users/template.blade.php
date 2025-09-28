<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>NEOGAZ</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" type="text/css" href="{{asset('client/css/bootstrap.min.css')}}">
      <!-- style css -->
      <link rel="stylesheet" type="text/css" href="{{asset('client/css/style.css')}}">
      <!-- Responsive-->
      <link rel="stylesheet" href="{{asset('client/css/responsive.css')}}">
      <!-- fevicon -->
      <link rel="icon" href="{{asset('client/images/fevicon.png')}}" type="image/gif" />
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="{{asset('client/css/jquery.mCustomScrollbar.min.css')}}">
      <!-- Tweaks for older IEs-->
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
      <!-- fonts -->
      <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
      <!-- font awesome -->
      <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
      <!--  -->
      <!-- owl stylesheets -->
      <link href="https://fonts.googleapis.com/css?family=Great+Vibes|Poppins:400,700&display=swap&subset=latin-ext" rel="stylesheet">
      <link rel="stylesheet" href="{{asset('client/css/owl.carousel.min.css')}}">
      <link rel="stylesoeet" href="{{asset('client/css/owl.theme.default.min.css')}}">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
   </head>
   <body>
      <!-- banner bg main start -->
      <div class="banner_bg_main">
         <!-- header top section start -->
         <div class="container">
            <div class="header_section_top">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="custom_menu">
                        <ul>
                        <li><a href="/">home</a></li>
                           <li><a href="/a-propos">A propos Neo Gaz</a></li>
                           <li><a href="/prod">Nos Produit</a></li>
                           <li><a href="/service">Nos Service</a></li>
                           <li><a href="/contact">Contactez-Nous</a></li>
                           
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
   
         <!-- header top section start -->
         <!-- logo section start -->
         <div class="logo_section">
            <div class="container">
               <div class="row">
                  <div class="col-sm-12">
                  <div class="logo"><a href="/"><img src="{{asset('client/images/logo-removebg-preview.png')}}"
                     style="background-repeat:no-repeat;
                                 background-position:50% 50%;
                                 background-size:cover;
                                 width:200px;
                                 height:100px;"></a></div>
                  </div>
               </div>
            </div>
         </div>
         <!-- logo section end -->
         <!-- header section start -->
         <div class="header_section">
            <div class="container">
               <div class="containt_main">
                  <div id="mySidenav" class="sidenav">
                     <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                     <ul><li>
                        @if (Route::has('login'))
                           @auth
                           <span class="padding_10">{{Auth::user()->name}}</span>
                           </li></ul>
                     <a href="/profile"><i class="fa fa-user fa-sm fa-fw mr-2 text-gray-400"></i>   Profile</a>
                     <a href="/profile"><i class="fa fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>   Settings</a>
                  
                     <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"> 
                                 {{ __('  Log Out') }} 
                            </x-dropdown-link></form></li>
                            @else
                            <a href="/profile"><i class="fa fa-user fa-sm fa-fw mr-2 text-gray-400"></i>   Profile</a>
                           <a href="/profile"><i class="fa fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>   Settings</a>
                        @endauth
                        @endif
                  </div>
                  <span class="toggle_icon" onclick="openNav()"><img src="{{asset('client/images/toggle-icon.png')}}"></span>
            <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">All Category 
            </button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        @foreach($categorys as $cat)
                        <a class="dropdown-item" href="/products/{{$cat->id}}">{{$cat->name}}</a>
                        @endforeach
                     </div>
                  </div>
                  <div class="main">
                  <form action="{{route('filter')}}" method="post">
                     <div class="input-group">
                        @csrf
                        <input type="text" class="form-control" placeholder="Search this blog"id="productName"name="name">
                        <div class="input-group-append">
                           <button class="btn btn-secondary" type="submit" style="background-color: #f26522; border-color:#f26522 ">
                           <i class="fa fa-search"></i>
                           </button>
                        </div>
                        </form>
                     </div>
                  </div>
                  <div class="header_box">
                     <div class="lang_box ">
                       
                       
                        <div class="dropdown-menu ">
                           
                          
                        </div>
                     </div>
                     <div class="login_menu">
                        <ul>
                           <li><a href="/panier">
                              <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                              
                              <span class="padding_10">Pannier</span></a>
                           </li>
                           @if (Route::has('login'))
                           @auth
                           <li><a href="#">
                              <i class="fa fa-user" aria-hidden="true"></i><span class="padding_10">{{Auth::user()->name}}</span> </a>
                           @else 
                           <li><i class="fa fa-sign-in"></i>    <a href="{{ route('login') }}">login</a></li>
                           
                           <li> <i class="fa fa-user-plus"></i>    <a href="{{ route('register') }}">register</a></li>
                           @endauth
                           @endif
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>                        
</li>
         <!-- header section end -->
         <!-- banner section start -->
         <div class="banner_section layout_padding">
            <div class="container">
               <div id="my_slider" class="carousel slide" data-ride="carousel">
                  <div class="carousel-inner">
                     <div class="carousel-item active">
                        <div class="row">
                           <div class="col-sm-12">
                              <h1 class="banner_taital"style="color:blue;">NEOGAZ ENERGY <br>OUR WORLD can't wait</h1>
                              <div class="buynow_bt"><a href="#">Buy Now</a></div>
                           </div>
                        </div>
                     </div>
                     <div class="carousel-item">
                        <div class="row">
                           <div class="col-sm-12">
                              <h1 class="banner_taital"style="color:blue;">معانا <br>...تعمل  اكبر افار</h1>
                              <div class="buynow_bt"><a href="#">Buy Now</a></div>
                           </div>
                        </div>
                     </div>
                     <div class="carousel-item">
                        <div class="row">
                           <div class="col-sm-12">
                              <h1 class="banner_taital"style="color:blue;">Get Start <br>Your project</h1>
                              <div class="buynow_bt"><a href="#">Buy Now</a></div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <a class="carousel-control-prev" href="#my_slider" role="button" data-slide="prev">
                  <i class="fa fa-angle-left"></i>
                  </a>
                  <a class="carousel-control-next" href="#my_slider" role="button" data-slide="next">
                  <i class="fa fa-angle-right"></i>
                  </a>
               </div>
            </div>
         </div>
         <!-- banner section end -->
      </div>
      <!-- banner bg main end -->

      <!-- electronic section start -->
      <div class="fashion_section ">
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
      <!-- justarrivad -->
      <div class="fashion_section">
         <div id="electronic_main_slider" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">

               <div class="carousel-item active">
                  <div class="container">
                     <div class="text-center mb-4" >
                     <h2 class="banner_taital"style="color:blue;">just Arrived</h2></div>
                     <div class="fashion_section_2">
                        <div class="row">

                        

                            @foreach($justArrivedProducts as $prod)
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
            
    
            <a class="carousel-control-prev" href="#electronic_main_slider" role="button" data-slide="prev">
            <i class="fa fa-angle-left"></i>
            </a>
            <a class="carousel-control-next" href="#electronic_main_slider" role="button" data-slide="next">
            <i class="fa fa-angle-right"></i>
            </a>
         </div>
      </div>





  @include('users.footer')
      <!-- Javascript files-->
      <script src="{{asset('client/js/jquery.min.js')}}"></script>
      <script src="{{asset('client/js/popper.min.js')}}"></script>
      <script src="{{asset('client/js/bootstrap.bundle.min.js')}}"></script>
      <script src="{{asset('client/js/jquery-3.0.0.min.js')}}"></script>
      <script src="{{asset('client/js/plugin.js')}}"></script>
      <!-- sidebar -->
      <script src="{{asset('js/jquery.mCustomScrollbar.concat.min.js')}}"></script>
      <script src="{{asset('client/js/custom.js')}}"></script>
      <script>
         function openNav() {
           document.getElementById("mySidenav").style.width = "250px";
         }
         
         function closeNav() {
           document.getElementById("mySidenav").style.width = "0";
         }
      </script>
   </body>
</html>