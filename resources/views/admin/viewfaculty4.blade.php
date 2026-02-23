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
        @include('messages')

  <!-- End Page Title -->

  {{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#verticalycentered">
                Vertically centered 9
              </button> --}}
   <div class="d-flex justify-content-end mb-3 gap-2">
  <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#verticalycentered">
    <i class="ri-user-add-fill"></i> Add Faculty
  </button>
</div>

</div>
              
            </div>
              <div class="modal fade" id="verticalycentered" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Creating Faculty</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
      {{-- <form class="row g-3">
                <div class="col-12">
                  <label for="inputNanme4" class="form-label">Faculty Name</label>
                  <input type="text" class="form-control" id="inputNanme4">
                </div>
                <div class="col-12">
                  <label for="inputEmail4" class="form-label"> Email</label>
                  <input type="email" class="form-control" id="inputEmail4">
                </div> --}}
               
                {{-- <div class="text-center">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div> --}}
              {{-- </form> --}}
      {{-- <form class="row g-3" action="{{ route('addfaculty') }}" method="POST"> --}}
        <form class="row g-3" id="facultyForm" action="{{ route('addfaculty') }}" method="POST">

  @csrf
  <div class="col-12">
    <label for="faculty name" class="form-label">Faculty Name</label>
    <div class="input-group">
      
      <span class="input-group-text"><i class="ri-user-fill"></i></span>
      <input type="text" class="form-control" id="facultyname" name="name" placeholder="Enter faculty name" required>
      <div class="invalid-feedback">
        Please enter a faculty name.
      </div>
    </div>
  </div>
  

  <div class="col-12">
    <label for="facultyemail" class="form-label">Faculty Email</label>
    <div class="input-group">
      <span class="input-group-text"><i class="ri-mail-fill"></i></span>
      <input type="email" class="form-control" id="facultyemail" name="email" placeholder="Enter faculty email" required>
      <div class="invalid-feedback">
        Email should include <strong>@</strong>
      </div>
    </div>
  </div>
   {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                       <button type="submit" class="btn btn-success">Save changes</button> --}}

  <div class="text-center">
       <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
    <button type="submit" class="btn btn-primary btn-sm">Create new faculty</button>
 
  </div>
</form>

<script>
  // Enable Bootstrap validation
  (function() {
    'use strict'
    const form = document.getElementById('facultyForm');

    form.addEventListener('submit', function(event) {
      const emailInput = document.getElementById('inputEmail4');

      // Reset validation state
      emailInput.classList.remove('is-invalid');
      
      // Check email contains '@'
      if (!emailInput.value.includes('@')) {
        emailInput.classList.add('is-invalid');
        event.preventDefault();
        event.stopPropagation();
      }

      form.classList.add('was-validated');
    }, false);
  })();
</script>

                    </div>
                  
                  </div>
                </div>
              </div>
<table class="table datatable">
      <thead>
        <tr>
       <th>
  <div class="d-flex align-items-center gap-2">
    <i class="ri-home-2-fill"></i>
    <span><b>Faculty</b> Name</span>
  </div>
</th>

          <th>
            <div class="d-flex align-items-center gap-2">
              <i class="ri-mail-fill"></i>
              <span>Creation Date</span>
            </div>
          </th>
          <th>Number of departmments</th>
          <th data-type="date" data-format="YYYY/DD/MM">Start Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($faculties as $faculty)
        <tr>
          <td>{{ $faculty->name }}</td>
          <td>{{ $faculty->email}}</td>
              <td></td>
          <td>{{ $faculty->created_at->format('Y/m/d') }}</td>
         <td>
  <div class="d-flex gap-2">
    <button type="button" class="btn btn-sm btn-warning">Edit</button>
    <button type="button" class="btn btn-sm btn-danger">Delete</button>
  </div>
</td>

        </tr>
        @endforeach
      </tbody>
    </table>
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