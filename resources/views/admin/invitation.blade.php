<!DOCTYPE html>
<html lang="en">

@include("admin.head")

<body>

  <!-- Header -->
  @include("admin.header")

  <!-- Sidebar -->
  @include("admin.sidebar")

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Send Student Invitation</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Send Invitation</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-8">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Invite a Student</h5>

              <!-- Success Message -->
              @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="bi bi-check-circle me-1"></i>
                  {{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              @endif

              <!-- Error Message -->
              @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <i class="bi bi-exclamation-octagon me-1"></i>
                  {{ session('error') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              @endif

              <!-- Form -->
          <form action="{{ route('sendInvite') }}" method="POST" class="row g-3">
                @csrf

                <!-- Matriculation Number -->
                <div class="col-md-6">
                  <label for="matriculation_number" class="form-label">Matriculation Number</label>
                  <input type="text" 
                         class="form-control @error('matriculation_number') is-invalid @enderror" 
                         id="matriculation_number" 
                         name="matriculation_number" 
                         value="{{ old('matriculation_number') }}" 
                         placeholder="e.g., UB/2024/0001"
                         required>
                  
                  @error('matriculation_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Email -->
                <div class="col-md-6">
                  <label for="email" class="form-label">Student Email</label>
                  <input type="email" 
                         class="form-control @error('email') is-invalid @enderror" 
                         id="email" 
                         name="email" 
                         value="{{ old('email') }}" 
                         placeholder="student@ubuea.cm"
                         required>
                  
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Info Box -->
                <div class="col-12">
                  <div class="alert alert-primary" role="alert">
                    <h4 class="alert-heading">ℹ️ How it works:</h4>
                    <ul class="mb-0">
                      <li>Enter the student's matriculation number and email address</li>
                      <li>An invitation email will be sent with a unique registration link</li>
                      <li>The link expires in 7 days</li>
                      <li>Student registers themselves using the link</li>
                      <li>You review and approve before blockchain wallet is created</li>
                    </ul>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                  <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send"></i> Send Invitation
                  </button>
                  <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                  </button>
                </div>
              </form>

            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Recent Invitations Table -->
    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Recent Invitations</h5>

              @if($invitations->count() > 0)
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th scope="col">Matriculation</th>
                      <th scope="col">Email</th>
                      <th scope="col">Status</th>
                      <th scope="col">Sent At</th>
                      <th scope="col">Expires At</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($invitations as $invitation)
                      <tr>
                        <td>{{ $invitation->matriculation_number }}</td>
                        <td>{{ $invitation->email }}</td>
                        <td>
                          @if($invitation->token_used)
                            <span class="badge bg-success">Used</span>
                          @elseif($invitation->isExpired())
                            <span class="badge bg-danger">Expired</span>
                          @else
                            <span class="badge bg-warning text-dark">Pending</span>
                          @endif
                        </td>
                        <td>{{ $invitation->created_at->format('M d, Y g:i A') }}</td>
                        <td>{{ $invitation->token_expires_at->format('M d, Y g:i A') }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                  {{ $invitations->links() }}
                </div>
              @else
                <p class="text-center text-muted py-4">No invitations sent yet.</p>
              @endif

            </div>
          </div>

        </div>
      </div>
    </section>

  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('admin/assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('admin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('admin/assets/vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('admin/assets/vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('admin/assets/vendor/quill/quill.min.js') }}"></script>
  <script src="{{ asset('admin/assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('admin/assets/vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('admin/assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('admin/assets/js/main.js') }}"></script>

</body>

</html>