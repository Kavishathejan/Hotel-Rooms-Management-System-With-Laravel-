<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
  </head>
  <body>
    @include('admin.header')
        @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
        <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

            <center>
                <h1 style="font-size:40px; font-weight:bolder; color:white;">Gallery</h1>
            <div class="row">
            @foreach($gallary as $gallary)
              <div class="col-md-4">
              <img style="height:200px;width:300px;padding:20px;" src="/gallary/{{$gallary->image}}" alt="">
              <a  class="btn btn-dark" href="{{url('delete_gallary',$gallary->id)}}">Delete Image</a>
              </div>
            @endforeach
           </div>


            <form action="{{url('upload_gallary')}}" method="Post" enctype="multipart/form-data">
              @csrf
            <div style="padding:30px">
                <label style="color:white; font-weight:bold;padding-right:20px" for="">Upload Image</label>
                <input type="file" name="image" required>
            </div>
            <div>
              <input class="btn btn-primary" type="submit" value="Add Image">
            </div>
          </form>
            </center>
            

         </div>
        </div>
    </div>        @include('admin.footer')
      </div>
    </div>
    <!-- JavaScript files-->
    <script src="admin/vendor/jquery/jquery.min.js"></script>
    <script src="admin/vendor/popper.js/umd/popper.min.js"> </script>
    <script src="admin/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="admin/vendor/jquery.cookie/jquery.cookie.js"> </script>
    <script src="admin/vendor/chart.js/Chart.min.js"></script>
    <script src="admin/vendor/jquery-validation/jquery.validate.min.js"></script>
    <script src="admin/js/charts-home.js"></script>
    <script src="admin/js/front.js"></script>
  </body>
</html>