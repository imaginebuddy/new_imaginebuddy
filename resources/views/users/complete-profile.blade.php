@extends('layouts.app')

@section('title') Complete Your Profile - @endsection

@section('content')
<section class="section section-sm">
  <div class="container pt-5 pb-5">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">

        <div class="card shadow-sm border-0 rounded-4">
          <div class="card-body p-4 p-md-5">

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
              <div>
                <h1 class="h4 fw-bold mb-1">Personalize Your Experience</h1>
                <p class="text-muted small mb-0">
                  Help us tailor commercial photography prompts and AI workflows to your business. All fields are optional.
                </p>
              </div>
              <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                {{ $completionPercentage }}% Complete
              </span>
            </div>

            <div class="progress mb-4" style="height: 6px;">
              <div class="progress-bar" role="progressbar" style="width: {{ $completionPercentage }}%;" aria-valuenow="{{ $completionPercentage }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            @include('errors.errors-forms')

            <form action="{{ route('profile.complete.store') }}" method="POST">
              @csrf

              <h6 class="fw-semibold text-uppercase text-muted small mb-3">About You</h6>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="cpFullName" name="full_name" value="{{ old('full_name', $user->name) }}" placeholder="Full Name" maxlength="100">
                    <label for="cpFullName">Full Name</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input type="tel" class="form-control" id="cpPhone" name="phone" value="{{ old('phone', $profile?->phone) }}" placeholder="Phone Number (Optional)" maxlength="30">
                    <label for="cpPhone">Phone Number (Optional)</label>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4">
                  <div class="form-floating mb-3">
                    <select name="countries_id" id="cpCountry" class="form-select">
                      <option value="">Select Country</option>
                      @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(old('countries_id', $user->countries_id) == $country->id)>
                          {{ $country->country_name }}
                        </option>
                      @endforeach
                    </select>
                    <label for="cpCountry">Country</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="cpState" name="state" value="{{ old('state', $user->state) }}" placeholder="State / Region" maxlength="100">
                    <label for="cpState">State / Region</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="cpCity" name="city" value="{{ old('city', $user->city) }}" placeholder="City (Optional)" maxlength="100">
                    <label for="cpCity">City (Optional)</label>
                  </div>
                </div>
              </div>

              <hr class="my-4">
              <h6 class="fw-semibold text-uppercase text-muted small mb-3">Your Business &amp; Goals</h6>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <select name="job_role" id="cpJobRole" class="form-select">
                      <option value="">Select Profession / Role</option>
                      @foreach ($jobRoles as $role)
                        <option value="{{ $role }}" @selected(old('job_role', $profile?->job_role) === $role)>{{ $role }}</option>
                      @endforeach
                    </select>
                    <label for="cpJobRole">Profession / Job Role</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <select name="industry" id="cpIndustry" class="form-select">
                      <option value="">Select Industry / Category</option>
                      @foreach ($industries as $industry)
                        <option value="{{ $industry }}" @selected(old('industry', $profile?->industry) === $industry)>{{ $industry }}</option>
                      @endforeach
                    </select>
                    <label for="cpIndustry">Industry / Business Category</label>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-8">
                  <div class="form-floating mb-3">
                    <select name="primary_purpose" id="cpPurpose" class="form-select">
                      <option value="">Select Primary Purpose</option>
                      @foreach ($primaryPurposes as $purpose)
                        <option value="{{ $purpose }}" @selected(old('primary_purpose', $profile?->primary_purpose) === $purpose)>{{ $purpose }}</option>
                      @endforeach
                    </select>
                    <label for="cpPurpose">Primary Purpose of Using the Platform</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating mb-3">
                    <select name="team_size" id="cpTeamSize" class="form-select">
                      <option value="">Select Team Size (Optional)</option>
                      @foreach ($teamSizes as $size)
                        <option value="{{ $size }}" @selected(old('team_size', $profile?->team_size) === $size)>{{ $size }}</option>
                      @endforeach
                    </select>
                    <label for="cpTeamSize">Team Size (Optional)</label>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="cpCompany" name="company" value="{{ old('company', $user->company) }}" placeholder="Company / Brand Name (Optional)" maxlength="150">
                    <label for="cpCompany">Company / Brand Name (Optional)</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <input type="url" class="form-control" id="cpWebsite" name="website" value="{{ old('website', $user->website) }}" placeholder="Website or Store URL (Optional)" maxlength="255">
                    <label for="cpWebsite">Website or Store URL (Optional)</label>
                  </div>
                </div>
              </div>

              <div class="form-check mb-4">
                <input type="hidden" name="marketing_opt_in" value="0">
                <input class="form-check-input" type="checkbox" name="marketing_opt_in" value="1" id="cpMarketingOptIn" @checked(old('marketing_opt_in', $user->marketing_opt_in))>
                <label class="form-check-label small text-muted" for="cpMarketingOptIn">
                  Send me curated photoshoot prompts, product updates, and tips tailored to my industry. (You can unsubscribe anytime.)
                </label>
              </div>

              <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <a href="{{ url('/') }}" class="btn btn-outline-secondary">Skip for now</a>
                <button type="submit" class="btn btn-custom px-4">Save Profile Details</button>
              </div>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>
@endsection
