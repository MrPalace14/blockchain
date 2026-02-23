<!DOCTYPE html>
<html lang="en">
    

@include("admin.head")
  <link href="{{ asset('admin/assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('admin/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('admin/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('admin/assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/css/style.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->

<body>

  <!-- ======= Header ======= -->
 @include("admin.header")
 <!-- End Header -->

  <!-- ======= Sidebar ======= -->
  @include("admin.sidebar")  <!-- End Sidebar-->
 <main id="main" class="main">

    @include('messages')

    <div class="pagetitle">
      <h1>Options under {{ $department->name }}</h1>
 <nav>
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('viewfaculties') }}">Departments</a></li>
    <li class="breadcrumb-item active">{{ $department->name }}</li>
  </ol>
</nav>

    </div><!-- End Page Title -->

    <!-- Back Button -->
    {{-- <a href="" class="btn btn-secondary mb-3">Back to All Departments</a> --}}
  <div class="mb-3 d-flex gap-2">
    <!-- Back Button -->
    <a href="{{ url()->previous() }}" class="btn btn-secondary">
        Back to All Departments
    </a>

    <!-- Add Option Button -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOptionModal">
        Add Option
    </button>
</div>


    <!-- Departments Table -->
    <table class="table datatable">
      <thead>
        <tr>
          <th>Option Name</th>
          <th>Description</th>
          <th>Created At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
     
       @forelse($department->options as $option)
            <tr>
                <td>{{ $option->name }}</td>
                <td>{{ $option->description ?? '-' }}</td>
                <td>{{ $option->created_at->format('Y/m/d') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-warning">Edit</button>
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">No options found for this department.</td>
            </tr>
        @endforelse
            {{-- <div class="d-flex gap-2">
              <button class="btn btn-sm btn-warning">Edit</button>
              <button class="btn btn-sm btn-danger">Delete</button>
            </div> --}}
          </td>
        </tr>
      </tbody>
    </table><!-- End Page Title -->

    <!-- Add Option Modal -->
<div class="modal fade" id="addOptionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Option to {{ $department->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

          <form action="{{ route('options.store', $department->id) }}" method="POST" class="needs-validation" novalidate>
    @csrf
                <div class="modal-body">

                    <!-- Option Name -->
                    <div class="mb-3">
                        <label class="form-label">Option Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required>
                        <div class="invalid-feedback">
                            Option name is required.
                        </div>
                    </div>

                    <!-- Option Code (Optional) -->
                    <div class="mb-3">
                        <label class="form-label">Option description</label>
                        <input type="text" name="description" class="form-control">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" class="btn btn-primary">Add Option</button>
                </div>
            </form>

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