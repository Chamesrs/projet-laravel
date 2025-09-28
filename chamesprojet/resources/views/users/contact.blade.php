@include('users.header')

  <!-- Breadcrumb Block -->


  <main>
    <div class="container py-5">
      <div class="row g-5">
        <!-- Contact Information Block -->
        <div class="col-xl-6">
          <div class="row row-cols-md-2 g-4">
            <div class="aos-item" data-aos="fade-up" data-aos-delay="200">
              <div class="aos-item__inner">
                <div class="bg-light hvr-shutter-out-horizontal d-block p-3" style="margin-left:18px;">
                 <div class="d-flex justify-content-start">
                   
                    <span class="h5"> <i class="fa  fa-envelope "></i>  Email</span>
                  </div>
                  <span>TarekNeoGaz@gmail.com</span>
                </div>
              </div>
            </div>
            <div class="aos-item" data-aos="fade-up" data-aos-delay="400">
              <div class="aos-item__inner">
                <div class="bg-light hvr-shutter-out-horizontal d-block p-3">
                  <div class="d-flex justify-content-start">
                    
                    <span class="h5"><i class="fa fa-phone "></i>  Phone</span>
                  </div>
                  <span>+216 70215251</span>
                </div>
              </div>
            </div>
          </div>
          <div class="aos-item mt-4" data-aos="fade-up" data-aos-delay="600">
            <div class="aos-item__inner">
              <div class="bg-light hvr-shutter-out-horizontal d-block p-3">
                <div class="d-flex justify-content-start">
                
                  <span class="h5"><i class="fa fa-location-dot"></i>Office location</span>
                </div>
                <span>Route MC 27 Pres dela STEG Menzel Tmime</span><br>
                <span>Parque:07 Cité Sidi Ahmed , Manzel tmime</span>
              </div>
            </div>
          </div>
          <div class="aos-item" data-aos="fade-up" data-aos-delay="800">
            <div class="mt-4 w-100 aos-item__inner">
              <iframe class="hvr-shadow" width="100%" height="345" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1598.003600813349!2d10.978113538720162!3d36.77039469306397!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1302b55f5827e60f%3A0xbf9d9eb3f818b0ce!2sSteg%20Menzel%20Temime!5e0!3m2!1sfr!2stn!4v1737625454819!5m2!1sfr!2stn" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe><a href="https://www.maps.ie/distance-area-calculator.html">measure acres/hectares on map</a></iframe>
            </div>
          </div>
        </div>

        <!-- Contact Form Block -->
        @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
        @endif
        <div class="col-xl-6">

          <h2 class="pb-4" style="color:blue;">Leave a message</h2>
          <div class="row g-4">
            <div class="col-6 mb-3">
            <form action="{{route('addcontact')}}" method="post">
        @csrf
              <label for="exampleFormControlInput1" class="form-label">Fname : </label>
              <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="chames">
            </div>
            <div class="col-6 mb-3">
              <label for="exampleFormControlInput1" class="form-label">Lname : </label>
              <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="rayes">
            </div>
          </div>
          <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Email</label>
            <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
          </div>
          <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Phone</label>
            <input type="tel" class="form-control" id="exampleFormControlInput1" placeholder="+1234567890">
          </div>
          <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">REf STEG</label>
            <input type="REf STEG" class="form-control" id="exampleFormControlInput1" placeholder="8888">
          </div>
          <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">City</label>
            <input type="City" class="form-control" id="exampleFormControlInput1" placeholder="Manzel tmim">
          </div>
          <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Message</label>
            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"name="message_c"></textarea>
          </div>
          <button type="submit"   class="btn btn-dark">Send Message</button>
       

              </form>

        </div>
      </div>
    </div>
  </main>

  <!-- Footer Block -->

  @include('users.footer')
