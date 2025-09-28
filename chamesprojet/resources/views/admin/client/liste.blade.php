@include('admin.admin-header')
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Liste de clients</h1>

                    </div>

                    <!-- Content Row -->
                    <table class="table caption-top">
 
  <thead>
    <tr>
      <th scope="col"></th>
      
      <th scope="col">Photo</th>
      <th scope="col">Nom</th>
      <th scope="col">Email</th>
      <th scope="col">Telephone</th>
      <th scope="col">Adress</th>
      <th scope="col">Action</th>

    </tr>
  </thead>
  <tbody>
    
  @if(count($client)>0)
      @foreach($client as $user )
      @if($user->role==='user')
    <tr>
    <td scope="row">{{$user->id}}</td>
     <td><img src="{{asset('uploads')}}/{{$user->photo}}" alt="" width="60"></td>
     <td>{{$user->name}}</td>
     <td>{{$user->email}}</td>
     <td>{{$user->phone}}</td>
     <td>{{$user->adress}}</td>
     
      <td><a href="#" class="btn btn-warning" ><i class="fa fa-pen"></i>Edit</a>
      <a onclick="return confirm('voulez vous supprimer cette categorie')" href="/delete/{{$user->id}}" class="btn btn-danger"><i class="fa fa-trash"></i>   Delete</a>
    </td>

    </tr>
  
    @endif
    @endforeach
    @else
    <tr>
        <th>No data </th>
    </tr>
    @endif
    </tr>
  </tbody>
</table>

  

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2025</span>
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
        <form action="" method="post">
        @csrf
        <h5 class="modal-title" id="exampleModalLongTitle">Ajouter Categorie</h5>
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