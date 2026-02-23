<!DOCTYPE html>
<html lang="en">

@include("admin.head")

<body>

  <!-- ======= Header ======= -->
 @include("admin.header")
 <!-- End Header -->
 

  <!-- ======= Sidebar ======= -->
  @include("admin.sidebar")  <!-- End Sidebar-->
 <main id="main" class="main">

    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->


<div class="col-md-4 mb-6">
  <div class="card text-black" style="background-color: #FFD700;">
    <div class="card-body d-flex align-items-center justify-content-between">
      <div>
        <h6 class="card-title mb-1">Faculties</h6>
        <h5 class="mb-0">{{ $facultyCount }}</h5>
      </div>
      <div class="icon bg-black text-warning rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
        <i class="bi bi-house-fill"></i>
      </div>
    </div>
  </div>
</div>

<div class="col-md-4 mb-6">
  <div class="card text-black" style="background-color: #b61626;">
    <div class="card-body d-flex align-items-center justify-content-between">
      <div>
        <h6 class="card-title mb-1">Total Departments</h6>
        <h5 class="mb-0"><b>{{ $departmentCount }}</b></h5>
      </div>
      <div class="icon bg-black text-warning rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
        <i class="bi bi-house-fill"></i>
      </div>
    </div>
  </div>
</div>


  


  </main>
 <!-- End #main -->

  <!-- ======= Footer ======= -->
 

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="admin/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="admin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="admin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="admin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="admin/assets/vendor/quill/quill.min.js"></script>
  <script src="admin/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="admin/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="admin/assets/vendor/php-email-form/validate.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


  <!-- Template Main JS File -->
  <script src="admin/assets/js/main.js"></script>

</body>

</html>