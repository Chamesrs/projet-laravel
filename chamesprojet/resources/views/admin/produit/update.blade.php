
@include('admin.admin-header')
               

    <div class="content">

      <div class="header">
        <form action="{{ route('produit.update', $produits->id) }}" method="post" >
        @csrf
      
        
      </div>
      <div class="form-group">
      <div class="body">
        <label for="nom"class="col-form-label"><i class="fa fa-font"></i>  nom : </label>
        <input type="text" class="form-control"name="name"value="{{$produits->name}}">

        <label for="description"class="col-form-label"><i class="fa fa-font"></i>  description : </label>
        <textarea name="description" class="form-control{{$description->name}}"></textarea>

        <label for="qte"class="col-form-label"><i class="fa fa-layer-group"></i>Qte: </label>
        <input type="number" class="form-control"name="qte">

        <label for="prix"class="col-form-label"> <i class="fa fa-money-bill"></i>  Prix : </label>
        <input type="number" class="form-control"name="price">

        <label for="image"class="col-form-label"><i class="fa fa-image"></i>  Image: </label>
        <input type="file" class="form-control"name="photo">

        <label for="categorie"class="col-form-label"><i class="fa fa-book"></i>  categorie: </label>
      </div>
      
</div>
      <div class="footer">
    
        <button type="submit" class="btn btn-primary">Ajouter</button>
      </div>
</form>
    </div>
  </div>





















    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

 
    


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