@include('users.header')


<!-- About 8 - Bootstrap Brain Component -->
<section class="py-3 py-md-5 py-xl-8">
  <div class="container">
    <div class="row justify-content-md-center">
      <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6">
        <h2 class="mb-4 display-5 text-center">Our Best Services</h2>
        <p class="text-secondary mb-5 text-center lead fs-4">AEP s'occupe de votre installation photovoltaïque de A à Z.</p>
        <hr class="w-50 mx-auto mb-5 mb-xl-9 border-dark-subtle">
      </div>
    </div>
  </div>

  <div class="container">
    <div class="row gy-4 gy-lg-0 align-items-lg-center">
      <div class="col-12 col-lg-6">
        <img class="img-fluid rounded border border-dark" loading="lazy" 
      src="{{asset('client/images/service1.jpg')}}" alt="About Us">
      </div>
      <div class="col-12 col-lg-6 col-xxl-6">
        <div class="row justify-content-lg-end justify-content-xxl-around">
          <div class="col-12 col-lg-11 col-xxl-10">
            <div class="card border-0 mb-4">
            @foreach($service as $serv)
              <div class="card-body p-0">
                <h4 class="card-title mb-3">{{$serv->name}}</h4>
                <ul class="list-unstyled m-0 p-0 d-sm-flex flex-sm-wrap">
                 
                    
                  <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                   
                    <span>{{$serv->description}}</span>
                  </li>
                </ul>
              </div>
            </div>
@endforeach
            <div class="card border-0 mb-4 mb-xxl-5">
              <div class="card-body p-0">
                <h4 class="card-title mb-3">Accessory Installation</h4>
                <ul class="list-unstyled m-0 p-0 d-sm-flex flex-sm-wrap">
                  <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                    
                    <span>Handlebar Tape Installation</span>
                  </li>
                  <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                    
                    <span>Pedal Installation</span>
                  </li>
                  <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                   
                   
                    <span>Fender Installation</span>
                  </li>
                  <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                    
                    <span>Rack and Pannier Installation</span>
                  </li>
                </ul>
              </div>
            </div>

            <a href="/contact" class="btn btn-primary bsb-btn-2xl">
              Explore
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-right-short" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8" />
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="container">

        <img class="img-fluid rounded border border-dark" loading="lazy" src="{{asset('client/images/service2.jpg')}}" alt="About Us"
        style="background-repeat:no-repeat;
                                 background-position:50% 50%;
                                 background-size:cover;
                                 width:300px;
                                 height:300px;">
      </div>
     
   

</section>




@include('users.footer')