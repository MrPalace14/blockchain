<!DOCTYPE html>
<html lang="en">

@include('admin.head')

<body>

    <!-- ======= Header ======= -->
    @include('admin.header')
    <!-- End Header -->

    <!-- ======= Sidebar ======= -->
    @include('admin.sidebar')
    <!-- End Sidebar -->

    <main id="main" class="main">

        {{-- Success / Error Messages --}}
        @include('messages')

        <!-- Add Department Button -->
        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#verticalycentered">
            Add Department
        </button>
        <div class="d-flex gap-2 mb-3">
    <!-- Add Department Button -->


    <!-- Search Faculty Dropdown -->
    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" id="facultyDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            Search Faculty
        </button>
        <ul class="dropdown-menu" aria-labelledby="facultyDropdown">
            @foreach($faculties as $faculty)
                <li>
                    <a class="dropdown-item" href="{{ route('faculty.departments', $faculty->id) }}">
                        {{ $faculty->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>


        <!-- Add Department Modal -->
        <div class="modal fade" id="verticalycentered" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">


                    <div class="modal-header">
                        <h5 class="modal-title">Add Department</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    

                    <!-- FORM START -->
                    <form action="{{ route('adddepartment') }}" method="POST" class="needs-validation" novalidate>
                        @csrf

                        <div class="modal-body">

                            <!-- Department Name -->
                            <div class="mb-3">
                                <label class="form-label">Department Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                <div class="invalid-feedback">
                                    Department name is required.
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                <div class="invalid-feedback">
                                    Please enter a valid email address (must contain @).
                                </div>
                            </div>

                            <!-- Faculty -->
                            <div class="mb-3">
                                <label class="form-label">Faculty</label>
                                <select name="faculty_id" class="form-control @error('faculty_id') is-invalid @enderror" required>
                                    <option value="" disabled selected>-- Select Faculty --</option>
                                    @foreach ($faculties as $faculty)
                                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    Please select a faculty.
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="reset" class="btn btn-secondary">Reset</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>

                    </form>
                    <!-- FORM END -->

                </div>
            </div>
        </div>

        <!-- Departments Table -->
        <table class="table datatable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Faculty</th>
                    <th>Faculty Email</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($deps as $dep)
                    <tr>
                        <td>{{ $dep->name }}</td>
                        <td>{{ $dep->email }}</td>
                        <td>{{ $dep->faculty->name ?? '-' }}</td>
                        <td>{{ $dep->faculty->email ?? '-' }}</td>
                        <td>{{ $dep->created_at->format('Y/m/d') }}</td>
                        <td>
                            <div class="d-flex gap-2">
      <a href="{{ route('departments.options', $dep->id) }}" class="btn btn-sm btn-success">
    View
      </a>

                                <button class="btn btn-sm btn-warning">Edit</button>
                                <button class="btn btn-sm btn-danger">Delete</button>
                               
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </main>
    <!-- End #main -->

    <!-- Back to top -->
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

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

    <!-- Bootstrap Validation Script -->
    <script>
        (() => {
            'use strict'

            const forms = document.querySelectorAll('.needs-validation')

            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>

</body>
</html>
