@include('admin.admin-header')

            <!-- Begin Page Content -->
            <div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Liste de Commande</h1>
    <!-- Button trigger modal -->
   
</div>
<table class="table caption-top">
  <thead>
    <tr>
      <th scope="col">Commande id</th>
      <th scope="col">Nom de produit</th>
      <th scope="col">Nom de client</th>
      <th scope="col">Qte</th>
      <th scope="col">Totale</th>
      <th scope="col">Etat</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody class="table-group-divider">
    @if (count($lignecommandes)>0)
    @foreach ($lignecommandes as $lcommande)
    <tr>
      <th>{{ $lcommande->commande->id}}</th>
      <th>{{$lcommande->product->name}}</th>
      <th>{{$lcommande->commande->user->name}}</th>
      <th>{{ $lcommande->qte}}</th>
      <th>{{$lcommande->product->price * $lcommande->qte}}</th>
      <td><span class="{{$lcommande->status ==='payee'?'badge badge-success' : 'badge badge-info'}}">{{ $lcommande->commande->etat}} </span> </td>
      <td>
      <a onclick="return confirm('voulez vous supprimer cette categorie')" href="/delete/serv/{{$lcommande->id}}" class="btn btn-danger"><i class="fa fa-trash"></i>   Delete</a>
    </td>
    </tr>
    @endforeach
    @else
    <tr><th>No Data</th></tr>
   @endif
  </tbody>
</table>