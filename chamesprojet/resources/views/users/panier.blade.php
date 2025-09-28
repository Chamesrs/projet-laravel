@include('users.header')
<section class="h-100 h-custom" style="background-color: #d2c9ff;">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12">
        <div class="card card-registration card-registration-2" style="border-radius: 15px;">
          <div class="card-body p-0">
            <div class="row g-0">
              <div class="col-lg-8">
                <div class="p-5">
                  <div class="d-flex justify-content-between align-items-center mb-5">
                    <h1 class="fw-bold mb-0">Shopping Cart</h1>
                    <h6 class="mb-0 text-muted">{{$orderCount}}</h6>
                  </div>
                  <div class="row mb-4 d-flex justify-content-between align-items-center">
                    <div class="col-md-2 col-lg-2 col-xl-2">
                      <h6 class="mb-0">Image </h6>
                    </div>
                    <div class="col-md-3 col-lg-3 col-xl-3">
                      <h6 class="mb-0">Nom</h6>
                      
                    </div>
                    <div class="col-md-3 col-lg-3 col-xl-2 d-flex"><h6 class="mb-0">Qte</h6>
                    </div>
                    <div class="col-md-3 col-lg-2 col-xl-2 offset-lg-1">
                      <h6 class="mb-0">Prix</h6>
                    </div>
                    
                  </div>
                  @if(session('success'))
                  <div class="alert alert-success">
                    {{session('success')}}
                  </div>
                  @endif
                  <hr class="my-4">
                  @if($commande)
                  @if($commande->L_commande->isEmpty())
                  <div class="alert alert-info">
                      votre pannier est vide.
                  </div>
              @else    @foreach($commande->L_commande as $c)
                  <div class="row mb-4 d-flex justify-content-between align-items-center">
                    <div class="col-md-2 col-lg-2 col-xl-2">
                      <img
                        src="{{asset('uploads')}}/{{$c->product->photo}}"
                        class="img-fluid rounded-3" alt="Cotton T-shirt">
                    </div>
                    <div class="col-md-3 col-lg-3 col-xl-3">
                      <h6 class="text-muted">{{$c->product->name}}</h6>
                      
                    </div>
                    <div class="col-md-3 col-lg-3 col-xl-2 d-flex">
                      <button data-mdb-button-init data-mdb-ripple-init class="btn btn-link px-2"
                        onclick="this.parentNode.querySelector('input[type=number]').stepDown()">
                        <i class="fas fa-minus"></i>
                      </button>

                      <input id="form1" min="0" name="quantity" value="{{$c->qte}}" type="number"
                        class="form-control form-control-sm" />

                      <button data-mdb-button-init data-mdb-ripple-init class="btn btn-link px-2"
                        onclick="this.parentNode.querySelector('input[type=number]').stepUp()">
                        <i class="fas fa-plus"></i>
                      </button>
                    </div>
                    <div class="col-md-3 col-lg-2 col-xl-2 offset-lg-1">
                      <h6 class="mb-0">{{$c->product->price * $c->qte}}</h6>
                    
                    <form action="{{route('prod.destroy',$c->id)}}" method="post">
                      @csrf
                      @method('DELETE')
                      <div class="col-md-1 col-lg-1 col-xl-1 text-end">
                      <button type="submit"class="text-muted"><i class="fas fa-times"></i></button>
                      </div>
                      </div>
                    </form>
                  </div>
                  @endforeach
                  @endif
                  @else
                  <div class="alert alert-info">
                      Passer votre premier commande
                  </div>
                  @endif

                

                  

                  <hr class="my-4">

                  

                 

                  <div class="pt-5">
                    <h6 class="mb-0"><a href="/" class="text-body"><i
                          class="fas fa-long-arrow-alt-left me-2"></i>Back to shop</a></h6>
                  </div>
                 
                </div>
              </div>
              <div class="col-lg-4 bg-body-tertiary">
                <div class="p-5">
                  <h3 class="fw-bold mb-5 mt-2 pt-1">Total</h3>
                  <hr class="my-4">



                  <div class="d-flex justify-content-between mb-5">
                    <h5 class="text-uppercase">Total price</h5>
                    <h5>{{$total}} : DT</h5>
                  </div>
                  <a href="/commandes" class="btn btn-dark btn-block btn-lg">Register</a>
                 
                    <p></p>
                    <form action="{{route('clear')}}" method="post">
                  @csrf
                      @method('DELETE')
                  <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-danger btn-block btn-lg"
                    data-mdb-ripple-color="dark">clear</button>
                    </form>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@include('users.footer')