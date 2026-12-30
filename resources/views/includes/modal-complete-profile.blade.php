@php
  $profileService = app(\App\Services\UserProfileService::class);
  $shouldShowProfileModal = !request()->is('account*')
      && !request()->is('login')
      && !request()->is('register')
      && !request()->is('password/*')
      && $profileService->shouldShowPostAuthModal(auth()->user());
@endphp

@if ($shouldShowProfileModal)
  @php
    $cpUser = auth()->user();
    $cpProfile = $cpUser->profile;
    $cpCountries = \App\Models\Countries::orderBy('country_name')->get(['id', 'country_name']);
  @endphp

  <div class="modal fade" id="completeProfileModal" tabindex="-1" aria-labelledby="completeProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 rounded-4 shadow">
        <div class="modal-header border-0 pb-0 pt-4 px-4">
          <div>
            <h5 class="modal-title fw-bold mb-1" id="completeProfileModalLabel">
              <i class="bi bi-stars text-warning me-1"></i> Personalize Your Experience
            </h5>
            <p class="text-muted small mb-0">Tell us a bit about your work so we can recommend better prompts. Takes 30 seconds.</p>
          </div>
          <button type="button" class="btn-close js-dismiss-profile-modal" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form id="completeProfileModalForm" action="{{ route('profile.complete.store') }}" method="POST">
          @csrf
          <div class="modal-body px-4 pt-3 pb-2">
            <div id="completeProfileModalErrors" class="alert alert-danger small d-none" role="alert"></div>

            <div class="row g-2">
              <div class="col-md-6">
                <div class="form-floating mb-2">
                  <input type="text" class="form-control" id="modalCpName" name="full_name" value="{{ $cpUser->name }}" placeholder="Full Name" maxlength="100">
                  <label for="modalCpName">Full Name</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating mb-2">
                  <input type="tel" class="form-control" id="modalCpPhone" name="phone" value="{{ $cpProfile?->phone }}" placeholder="Phone Number (Optional)" maxlength="30">
                  <label for="modalCpPhone">Phone Number (Optional)</label>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-floating mb-2">
                  <select name="countries_id" id="modalCpCountry" class="form-select">
                    <option value="">Select Country</option>
                    @foreach ($cpCountries as $country)
                      <option value="{{ $country->id }}" @selected($cpUser->countries_id == $country->id)>{{ $country->country_name }}</option>
                    @endforeach
                  </select>
                  <label for="modalCpCountry">Country</label>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-floating mb-2">
                  <input type="text" class="form-control" id="modalCpState" name="state" value="{{ $cpUser->state }}" placeholder="State / Region" maxlength="100">
                  <label for="modalCpState">State / Region</label>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-floating mb-2">
                  <input type="text" class="form-control" id="modalCpCity" name="city" value="{{ $cpUser->city }}" placeholder="City (Optional)" maxlength="100">
                  <label for="modalCpCity">City (Optional)</label>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-floating mb-2">
                  <select name="job_role" id="modalCpJobRole" class="form-select">
                    <option value="">Select Profession / Role</option>
                    @foreach (\App\Services\UserProfileService::getJobRoles() as $role)
                      <option value="{{ $role }}" @selected($cpProfile?->job_role === $role)>{{ $role }}</option>
                    @endforeach
                  </select>
                  <label for="modalCpJobRole">Profession / Job Role</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating mb-2">
                  <select name="industry" id="modalCpIndustry" class="form-select">
                    <option value="">Select Industry</option>
                    @foreach (\App\Services\UserProfileService::getIndustries() as $industry)
                      <option value="{{ $industry }}" @selected($cpProfile?->industry === $industry)>{{ $industry }}</option>
                    @endforeach
                  </select>
                  <label for="modalCpIndustry">Industry / Business Category</label>
                </div>
              </div>

              <div class="col-md-12">
                <div class="form-floating mb-2">
                  <select name="primary_purpose" id="modalCpPurpose" class="form-select">
                    <option value="">Select Primary Purpose</option>
                    @foreach (\App\Services\UserProfileService::getPrimaryPurposes() as $purpose)
                      <option value="{{ $purpose }}" @selected($cpProfile?->primary_purpose === $purpose)>{{ $purpose }}</option>
                    @endforeach
                  </select>
                  <label for="modalCpPurpose">Primary Purpose of Using the Platform</label>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-floating mb-2">
                  <input type="text" class="form-control" id="modalCpCompany" name="company" value="{{ $cpUser->company }}" placeholder="Company / Brand (Optional)" maxlength="150">
                  <label for="modalCpCompany">Company / Brand (Optional)</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating mb-2">
                  <input type="url" class="form-control" id="modalCpWebsite" name="website" value="{{ $cpUser->website }}" placeholder="Website URL (Optional)" maxlength="255">
                  <label for="modalCpWebsite">Website / Store URL (Optional)</label>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-1">
              <a href="{{ route('profile.complete.show') }}" class="small text-muted text-decoration-underline">Open full profile page</a>
            </div>
          </div>

          <div class="modal-footer border-0 px-4 pb-4 pt-2 d-flex justify-content-between">
            <button type="button" class="btn btn-link text-muted text-decoration-none js-dismiss-profile-modal" data-bs-dismiss="modal">
              Skip for now
            </button>
            <button type="submit" id="completeProfileModalSubmit" class="btn btn-custom px-4">
              Save &amp; Continue
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var modalEl = document.getElementById('completeProfileModal');
      if (!modalEl || typeof bootstrap === 'undefined') return;

      var modal = new bootstrap.Modal(modalEl);
      var dismissedByAction = false;

      setTimeout(function () {
        modal.show();
      }, 600);

      function sendDismiss() {
        if (dismissedByAction) return;
        dismissedByAction = true;
        fetch(@json(route('profile.complete.dismiss')), {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': @json(csrf_token()),
            'Accept': 'application/json'
          }
        }).catch(function () {});
      }

      modalEl.querySelectorAll('.js-dismiss-profile-modal').forEach(function (btn) {
        btn.addEventListener('click', sendDismiss);
      });

      var form = document.getElementById('completeProfileModalForm');
      var errBox = document.getElementById('completeProfileModalErrors');
      var submitBtn = document.getElementById('completeProfileModalSubmit');

      if (form) {
        form.addEventListener('submit', function (e) {
          e.preventDefault();
          errBox.classList.add('d-none');
          errBox.innerHTML = '';
          submitBtn.disabled = true;

          fetch(form.action, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': @json(csrf_token()),
              'Accept': 'application/json'
            },
            body: new FormData(form)
          })
          .then(function (res) {
            return res.json().then(function (data) {
              return { status: res.status, data: data };
            });
          })
          .then(function (res) {
            submitBtn.disabled = false;
            if (res.status >= 200 && res.status < 300 && res.data.success) {
              dismissedByAction = true;
              modal.hide();
            } else if (res.data && res.data.errors) {
              var msgs = Object.values(res.data.errors).flat();
              errBox.innerHTML = msgs.join('<br>');
              errBox.classList.remove('d-none');
            } else {
              errBox.textContent = (res.data && res.data.message) ? res.data.message : 'Unable to save profile details.';
              errBox.classList.remove('d-none');
            }
          })
          .catch(function () {
            submitBtn.disabled = false;
            errBox.textContent = 'Network error. Please try again.';
            errBox.classList.remove('d-none');
          });
        });
      }
    });
  </script>
@endif
