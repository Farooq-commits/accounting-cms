@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

  <!-- Body start  -->

      <!-- header -->
      <div class="page-header">
        <h3 class="page-title">  </h3>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb"> 
            <button type="button" class="btn btn-info btn-icon-text" 
            onclick="window.location.href='{{ URL::TO('liens/create') }}';" >
                      <i class="mdi mdi-plus-circle-outline"></i>
                      Add New Lien </button>
          </ol>
        </nav>
      </div>
      <!-- header end -->

<!-- form start -->
<div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Liens List</h4>
                    <p class="card-description">  <code></code>
                    </p>
                    <div class="table-responsive">
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                          <th><h6>Item No.</h6></th>
                          <th><h6>Lien Account</h6></th>
                          <th><h6>Lien Holder Address</h6></th>
                          <th><h6>City</h6></th>
                          <th><h6>State</h6></th>
                          <th><h6>Zip</h6></th>
                          <th><h6>Lien Contact Name</h6></th>
                          <th><h6>Lien Holder Phone</h6></th>
                          <th><h6>Lien Holder Email</h6></th>
                          <th><h6>Customer Id</h6></th>
                          <th><h6>Action</h6></th>
                          </tr>

                        </thead>
                        <tbody>

                          @foreach($liens as $lienInfo)
                          <tr>
                          <td>{{ $lienInfo->item_no }}</td>
                          <td>{{ $lienInfo->account }}</td>
                          <td>{{ $lienInfo->address }}</td>
                          <td>{{ $lienInfo->city }}</td>
                          <td>{{ $lienInfo->state }}</td>
                          <td>{{ $lienInfo->zip }}</td>
                          <td>{{ $lienInfo->contact_name }}</td>
                          <td>{{ $lienInfo->phone_no }}</td>
                          <td>{{ $lienInfo->email }}</td>
                          <td>{{ $lienInfo->customer_id }}</td>
                            <!-- added -->
                            <td>
                              {{-- <a href="{{ url('payment/'.$lienInfo->id.'/edit') }}">
                                <i class="mdi mdi-table-edit" style="color: yellow" title="Edit"></i>
                               </a> --}}
                          <!-- Button trigger modal -->
                          @php
                          $url = 'liens/'.$lienInfo->id;
                        @endphp

                        <a href="{{ route('customerLien.edit',$lienInfo->id) }}" class="btn btn-sm btn-info px-2">Edit</a>
                          <i  class="btn btn-sm btn-danger px-2"  onclick="showForm('<?php echo $url; ?>')" > Delete</i>  
                         
 
                          
                          {{-- <a href="{{ url('lienInfo/'.$lien->id) }}">
                          <i class="mdi mdi-eye" style="color:green" title="View"></i></td> </a> --}}
<!-- ended -->
                          </tr>
                          @endforeach

                          

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Modal -->
              <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5 " id="exampleModalLabel">Delete Payment Details</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" >
                      @method('delete')
                      @csrf
                    <div class="modal-body">
                      Are you sure you want to delete
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary">Delete</button>
                    </div>
                  </form>
                  </div>
                </div>
              </div>
              
<script>
  function showForm(url){
  
  $("#exampleModal form").attr('action', url);
  $("#exampleModal").modal("show");
  }
  
  </script>
@endsection
