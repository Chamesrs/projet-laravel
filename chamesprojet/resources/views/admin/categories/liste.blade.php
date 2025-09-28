@include('admin.admin-header')
               

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Liste de  categorys</h1>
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
      <th scope="col">nom</th>
      <th scope="col">description</th>
      <th scope="col">action</th>
    </tr>
  </thead>
  <tbody>
    @if(count($category)>0)
      @foreach($category as $cat )
    <tr>
      <td scope="row">{{$cat->id}}</td>
      <td>{{$cat->name}}</td>
      <td>{{$cat->description}}</td>
      <td><a href="/update/{{$cat->id}}" class="btn btn-warning"><i class="fa fa-pen"></i>  Edit</a>
      <a onclick="return confirm('voulez vous supprimer cette categorie')" href="/delete/cat/{{$cat->id}}" class="btn btn-danger"><i class="fa fa-trash"></i>   Delete</a>
    </td>

    </tr>
    @endforeach
    @else
    <tr>
        <th>No data </th>
    </tr>
    @endif
  </tbody>
</table>
<!-- Pagination links -->
<div class="d-flex justify-content-center">
    {!! $category->withQueryString()->links('pagination::bootstrap-5') !!}
</div>

  

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2021</span>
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
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="/">Logout</a>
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
        <form action="{{route('addservice')}}" method="post">
        @csrf
        <h5 class="modal-title" id="exampleModalLongTitle">Ajouter Service</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            
          <span aria-hidden="true">&times;</span>
        </button>
        
      </div>
      <div class="form-group">
      <div class="modal-body">
        <label for="nom"class="col-form-label">nom : </label>
        <input type="text" class="form-control"name="name">

        <label for="description"class="col-form-label">description : </label>
        <textarea name="description" class="form-control"></textarea>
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
</body>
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