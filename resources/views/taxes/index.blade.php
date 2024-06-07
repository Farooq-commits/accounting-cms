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
          onclick="window.location.href='{{ URL::TO('taxes/create') }}';" >
                    <i class="mdi mdi-plus-circle-outline"></i>
                    Add Tax </button>
        </ol>
      </nav>
    </div>
    <!-- header end -->


<!-- new  -->

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Taxes List</h4>
        <p class="card-description">  <code></code>
        </p>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
                <tr>
                    <th><h6>Name</h6></th>
                    <th><h6>Amount</h6></th>
                    <th><h6>Action</h6></th>
                </tr>
            </thead>
            <tbody>
                @if ($data)
                  @foreach ($data as $tax)
                    <tr>
                        <td>{{ $tax->name }}</td>
                        <td>{{ $tax->amount }}</td>
                        <td>
                          {{-- <a href="{{ route('taxes.edit',$tax->id) }}" class="btn btn-sm btn-info px-2">Edit</a> --}}
                          @php
                          $url = 'taxes/'.$tax->id;
                        @endphp

                          <i class=" btn btn-sm btn-danger px-2"   onclick="showForm('<?php echo $url; ?>')" > Delete</i>   
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="13">No tax available.</td>
                    </tr>
                @endif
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
                      <h1 class="modal-title fs-5 " id="exampleModalLabel">Delete Tax</h1>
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
