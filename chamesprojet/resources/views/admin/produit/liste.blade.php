@include('admin.admin-header')
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Liste de Produits</h1>
                        <!-- Button trigger modal -->
<i><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter">
  Ajouter
</button></i> 
                    </div>

                    <!-- Content Row -->
                    <table class="table caption-top">
 
  <thead>
    <tr>
      <th scope="col"></th>
      <th scope="col">images</th>
      <th scope="col">Nom</th>
      <th scope="col">prix</th>
      <th scope="col">qte</th>
      <th scope="col">Action</th>

      



    </tr>
  </thead>
  <tbody>

  @if(count($produits)>0)
      @foreach($produits as $prod )
    <tr>
      <td scope="row">{{$prod->id}}</td>
      <td><img src="{{asset('uploads')}}/{{$prod->photo}}" alt="" width="60"></td>
      <td>{{$prod->name}}</td>
      <td>{{$prod->price}}</td>
      <td>{{$prod->qte}}</td>
      <td><a href="/updateproduit/{{$prod->id}}" class="btn btn-warning"> <i class="fa fa-pen"></i>  Edit</a>
      <a onclick="return confirm('voulez vous supprimer cette categorie')" href="/delete/produit/{{$prod->id}}" class="btn btn-danger"><i class="fa fa-trash"></i>  Delete</a>
    </td>
    @endforeach
    @else
    <tr>
        <th>No data </th>
    </tr>
    @endif
    </tr>
  </tbody>
</table>
<div class="d-flex justify-content-center">
    {!! $produits->withQueryString()->links('pagination::bootstrap-5') !!}
</div>

  

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Neo Gaz 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                          &nbsp<span aria-hidden="true">×</span>
                    </button> 
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>
    <!--ajouter categorie-->
    


<!-- Modal -->

<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <form action="{{route('addproduit')}}" method="post" enctype="multipart/form-data">
        @csrf
        <h5 class="modal-title" id="exampleModalLongTitle">Ajouter produit</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            
          <span aria-hidden="true">&times;</span>
        </button>
        
      </div>
      <div class="form-group">
      <div class="modal-body">
        <label for="nom"class="col-form-label"><i class="fa fa-font"></i>   nom : </label>
        <input type="text" class="form-control"name="name">

        <label for="description"class="col-form-label"><i class="fa fa-font"></i>    description : </label>
        <textarea name="description" class="form-control"></textarea>

        <label for="qte"class="col-form-label"><i class="fa fa-layer-group"></i>     Qte: </label>
        <input type="number" class="form-control"name="qte">

        <label for="prix"class="col-form-label"><i class="fa fa-money-bill"></i>   Prix :</label>
        <input type="number" class="form-control"name="price">

        <label for="image"class="col-form-label"><i class="fa fa-image"></i>   Image: </label>
        <input type="file" class="form-control"name="photo">

        <label for="categorie"class="col-form-label"><i class="fa fa-book"></i>    categorie: </label>
    <select name="category_id" class="form-control">
        @foreach($categorys as $category)
        <option value="{{$category->id}}">{{$category->name}}</option>
        @endforeach
    </select>

      </div>
      
</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
        <button type="submit" class="btn btn-primary">Ajouter</button>
      </div>
</form>
    </div>
  </div>
</div>
    <!-- Bootstrap core JavaScript-->
    <script src="{{asset('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{asset('vendor/jquery-easing/jquery.easing.min.js')}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{asset('js/sb-admin-2.min.js')}}"></script>

    <!-- Page level plugins -->
    <script src="{{asset('vendor/chart.js/Chart.min.js')}}"></script>

    <!-- Page level custom scripts -->
    <script src="{{asset('js/demo/chart-area-demo.js')}}"></script>
    <script src="{{asset('js/demo/chart-pie-demo.js')}}"></script>

</body>

</html>