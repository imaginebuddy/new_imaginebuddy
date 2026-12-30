@extends('admin.layout')

@section('content')
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <h5 class="mb-0 fw-light">
      <a class="text-reset" href="{{ url('panel/admin') }}">{{ __('admin.dashboard') }}</a>
      <i class="bi-chevron-right mx-1 fs-6"></i>
      <span class="text-muted">{{ __('admin.members') }} ({{ number_format($data->total()) }})</span>
    </h5>

    <a href="{{ url('panel/admin/members/create') }}" class="btn btn-sm btn-dark px-3">
      <i class="bi-plus-lg me-1"></i> {{ __('misc.add_new') }}
    </a>
  </div>

<div class="content">
	<div class="row">

		<div class="col-lg-12">

      @if (session('info_message'))
      <div class="alert alert-warning alert-dismissible fade show" role="alert">
              <i class="bi-exclamation-triangle me-1"></i>	{{ session('info_message') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                  <i class="bi bi-x-lg"></i>
                </button>
                </div>
              @endif

			@if (session('success_message'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
              <i class="bi bi-check2 me-1"></i>	{{ session('success_message') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                  <i class="bi bi-x-lg"></i>
                </button>
                </div>
              @endif

			<div class="card shadow-custom border-0">
				<div class="card-body p-lg-4">

          @if (!empty($analyticsErrors) && $analyticsErrors->any())
            <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
              <i class="bi bi-exclamation-circle me-1"></i>
              {{ $analyticsErrors->first() }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @php
            $hasAdvancedFilters = ($filters['job_role'] ?? '') !== ''
                || ($filters['industry'] ?? '') !== ''
                || ($filters['primary_purpose'] ?? '') !== ''
                || ($filters['marketing'] ?? '') !== ''
                || ($filters['profile_status'] ?? '') !== ''
                || ($filters['date_from'] ?? '') !== ''
                || ($filters['date_to'] ?? '') !== '';
          @endphp

          <form role="search" autocomplete="off" action="{{ url('panel/admin/members') }}" method="get" id="membersFilterForm" class="mb-4">
            <!-- Primary Toolbar -->
            <div class="row g-2 align-items-end">
              <div class="col-12 col-md-5 col-lg-4">
                <label class="form-label small text-muted mb-1">Search Members</label>
                <div class="position-relative">
                  <i class="bi bi-search btn-search bar-search"></i>
                  <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm ps-5" placeholder="Name, @username, email, company, phone" maxlength="100">
                </div>
              </div>

              <div class="col-6 col-md-3 col-lg-2">
                <label class="form-label small text-muted mb-1">{{ trans('misc.country') }}</label>
                <select name="country" class="form-select form-select-sm">
                  <option value="">All Countries</option>
                  @foreach ($countries as $countryOption)
                    <option value="{{ $countryOption->id }}" @selected(($filters['country'] ?? null) == $countryOption->id)>{{ $countryOption->country_name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-6 col-md-2 col-lg-2">
                <label class="form-label small text-muted mb-1">{{ trans('admin.status') }}</label>
                <select name="status" class="form-select form-select-sm">
                  <option value="">All Statuses</option>
                  <option value="active" @selected(($filters['status'] ?? '') === 'active')>{{ trans('admin.active') }}</option>
                  <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>{{ trans('admin.pending') }}</option>
                  <option value="suspended" @selected(($filters['status'] ?? '') === 'suspended')>{{ trans('admin.suspended') }}</option>
                </select>
              </div>

              <div class="col-4 col-md-2 col-lg-1">
                <label class="form-label small text-muted mb-1">Show</label>
                <select name="per_page" class="form-select form-select-sm">
                  <option value="20" @selected(($filters['per_page'] ?? 20) == 20)>20</option>
                  <option value="50" @selected(($filters['per_page'] ?? 20) == 50)>50</option>
                  <option value="100" @selected(($filters['per_page'] ?? 20) == 100)>100</option>
                </select>
              </div>

              <div class="col-8 col-md-12 col-lg-3 d-flex flex-wrap gap-2 justify-content-lg-end">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#advancedMemberFilters" aria-expanded="{{ $hasAdvancedFilters ? 'true' : 'false' }}">
                  <i class="bi bi-sliders me-1"></i> Filters
                  @if ($hasAdvancedFilters)
                    <span class="badge bg-dark ms-1">Active</span>
                  @endif
                </button>
                <button type="submit" class="btn btn-dark btn-sm px-3">
                  <i class="bi bi-funnel me-1"></i> Apply
                </button>
                @if (!empty($hasActiveFilters))
                  <a href="{{ url('panel/admin/members') }}" class="btn btn-outline-danger btn-sm" title="Reset Filters">
                    <i class="bi-arrow-counterclockwise"></i>
                  </a>
                @endif
              </div>
            </div>

            <!-- Collapsible Advanced Profile & Date Filters -->
            <div class="collapse {{ $hasAdvancedFilters ? 'show' : '' }} mt-3" id="advancedMemberFilters">
              <div class="p-3 bg-light rounded-3 border">
                <div class="row g-2">
                  <div class="col-md-4 col-lg-2">
                    <label class="form-label small text-muted mb-1">Profession / Role</label>
                    <select name="job_role" class="form-select form-select-sm">
                      <option value="">All Roles</option>
                      @foreach ($jobRoles as $roleOption)
                        <option value="{{ $roleOption }}" @selected(($filters['job_role'] ?? '') === $roleOption)>{{ $roleOption }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-4 col-lg-2">
                    <label class="form-label small text-muted mb-1">Industry</label>
                    <select name="industry" class="form-select form-select-sm">
                      <option value="">All Industries</option>
                      @foreach ($industries as $industryOption)
                        <option value="{{ $industryOption }}" @selected(($filters['industry'] ?? '') === $industryOption)>{{ $industryOption }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-4 col-lg-2">
                    <label class="form-label small text-muted mb-1">Primary Purpose</label>
                    <select name="primary_purpose" class="form-select form-select-sm">
                      <option value="">All Purposes</option>
                      @foreach ($primaryPurposes as $purposeOption)
                        <option value="{{ $purposeOption }}" @selected(($filters['primary_purpose'] ?? '') === $purposeOption)>{{ $purposeOption }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label small text-muted mb-1">Marketing</label>
                    <select name="marketing" class="form-select form-select-sm">
                      <option value="">All</option>
                      <option value="opted_in" @selected(($filters['marketing'] ?? '') === 'opted_in')>Opted In</option>
                      <option value="not_opted_in" @selected(($filters['marketing'] ?? '') === 'not_opted_in')>Not Opted In</option>
                    </select>
                  </div>

                  <div class="col-6 col-md-3 col-lg-1">
                    <label class="form-label small text-muted mb-1">Profile</label>
                    <select name="profile_status" class="form-select form-select-sm">
                      <option value="">All</option>
                      <option value="completed" @selected(($filters['profile_status'] ?? '') === 'completed')>Completed</option>
                      <option value="incomplete" @selected(($filters['profile_status'] ?? '') === 'incomplete')>Incomplete</option>
                    </select>
                  </div>

                  <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label small text-muted mb-1">Joined From</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control form-control-sm">
                  </div>

                  <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label small text-muted mb-1">Joined To</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control form-control-sm">
                  </div>
                </div>
              </div>
            </div>

            <!-- Compact Download Analytics Bar -->
            <div class="d-flex flex-wrap align-items-center gap-3 mt-3 px-3 py-2 bg-light-subtle border rounded-3">
              <span class="small fw-semibold text-muted text-uppercase" style="letter-spacing: 0.04em;">
                <i class="bi bi-bar-chart-line me-1"></i> Download Analytics
              </span>

              <div class="d-flex flex-wrap align-items-center gap-2">
                <label for="promptPeriodSelect" class="small text-muted mb-0">
                  <i class="bi bi-images me-1"></i>Prompts:
                </label>
                <select name="prompt_period" id="promptPeriodSelect" class="form-select form-select-sm w-auto">
                  @foreach ($downloadPeriods as $periodKey => $periodLabel)
                    <option value="{{ $periodKey }}" @selected(($filters['prompt_period'] ?? 'this_month') === $periodKey)>{{ $periodLabel }}</option>
                  @endforeach
                </select>
                <input type="date" name="prompt_from" id="promptFromDate" value="{{ $filters['prompt_from'] ?? '' }}" max="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm w-auto js-prompt-custom-dates {{ ($filters['prompt_period'] ?? '') === 'custom' ? '' : 'd-none' }}" title="Prompt From">
                <input type="date" name="prompt_to" id="promptToDate" value="{{ $filters['prompt_to'] ?? '' }}" max="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm w-auto js-prompt-custom-dates {{ ($filters['prompt_period'] ?? '') === 'custom' ? '' : 'd-none' }}" title="Prompt To">
              </div>

              <div class="vr d-none d-md-block"></div>

              <div class="d-flex flex-wrap align-items-center gap-2">
                <label for="skillPeriodSelect" class="small text-muted mb-0">
                  <i class="bi bi-lightning-charge me-1"></i>Skills:
                </label>
                <select name="skill_period" id="skillPeriodSelect" class="form-select form-select-sm w-auto">
                  @foreach ($downloadPeriods as $periodKey => $periodLabel)
                    <option value="{{ $periodKey }}" @selected(($filters['skill_period'] ?? 'this_month') === $periodKey)>{{ $periodLabel }}</option>
                  @endforeach
                </select>
                <input type="date" name="skill_from" id="skillFromDate" value="{{ $filters['skill_from'] ?? '' }}" max="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm w-auto js-skill-custom-dates {{ ($filters['skill_period'] ?? '') === 'custom' ? '' : 'd-none' }}" title="Skill From">
                <input type="date" name="skill_to" id="skillToDate" value="{{ $filters['skill_to'] ?? '' }}" max="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm w-auto js-skill-custom-dates {{ ($filters['skill_period'] ?? '') === 'custom' ? '' : 'd-none' }}" title="Skill To">
              </div>
            </div>
          </form>

					<div class="table-responsive p-0">
						<table class="table table-hover align-middle mb-0">
						 <tbody>

               @if ($data->total() !=  0 && $data->count() != 0)
                  <tr>
                     <th class="active">ID</th>
                     <th class="active">{{ trans('admin.name') }} / {{ trans('auth.username') }}</th>
                     <th class="active">Contact &amp; Location</th>
                     <th class="active">Profile &amp; Intent</th>
                     <th class="active text-center">
                       Prompts
                       <small class="d-block fw-normal text-muted">{{ $promptRange['label'] ?? 'This Month' }}</small>
                     </th>
                     <th class="active text-center">
                       Skills
                       <small class="d-block fw-normal text-muted">{{ $skillRange['label'] ?? 'This Month' }}</small>
                     </th>
                     <th class="active text-nowrap">{{ trans('admin.date') }}</th>
                     <th class="active">{{ trans('admin.status') }}</th>
                     <th class="active text-end">{{ trans('admin.actions') }}</th>
                   </tr>

                 @foreach ($data as $user)
                     @php
                       $activeTestSub = $user->activeTestSubscription();
                       $activePaidSub = $user->activePaidSubscription();
                       $memberProfile = $user->profile;
                       $countryName = $user->countryRelation ? $user->countryRelation->country_name : null;
                       $promptDownloadsCount = $promptDownloadCounts[$user->id] ?? 0;
                       $skillDownloadsCount = $skillDownloadCounts[$user->id] ?? 0;
                       $hasSkillAccess = $user->canDownloadSkills();
                     @endphp
                   <tr>
                     <td>{{ $user->id }}</td>
                     <td>
                       <div class="d-flex align-items-center">
                         <a href="{{ url($user->username) }}" target="_blank">
                           <img src="{{ Storage::url(config('path.avatar').$user->avatar) }}" onerror="this.onerror=null;this.src='{{ Storage::url(config('path.avatar').'default.jpg') }}';" width="38" height="38" class="rounded-circle me-2 object-fit-cover border" />
                         </a>
                         <div>
                           <a href="{{ url($user->username) }}" target="_blank" class="text-reset text-decoration-none fw-medium d-block lh-sm">
                             {{ $user->name ?: $user->username }}
                           </a>
                           @if ($user->name && $user->name !== $user->username)
                             <small class="text-muted d-block">&#64;{{ $user->username }}</small>
                           @endif
                           @if ($user->company)
                             <small class="text-muted d-block"><i class="bi bi-building me-1"></i>{{ $user->company }}</small>
                           @endif

                           @if ($activeTestSub)
                             <span class="badge rounded-pill mt-1" style="background-color: #f3e8ff; color: #7e22ce; font-size: 0.72rem; border: 1px solid #d8b4fe;" title="Test Pro Plan active until {{ Helper::formatDate($activeTestSub->ends_at) }}">
                               <i class="bi bi-star-fill me-1"></i>Pro (Test) &bull; {{ $activeTestSub->days_remaining }}
                             </span>
                           @elseif ($activePaidSub)
                             <span class="badge bg-success rounded-pill mt-1" style="font-size: 0.72rem;" title="Paid Pro Plan active">
                               <i class="bi bi-check-circle-fill me-1"></i>Pro Paid
                             </span>
                           @endif
                         </div>
                       </div>
                     </td>
                     <td>
                       <div class="small">{{ $user->email }}</div>
                       @if ($memberProfile?->phone)
                         <small class="text-muted d-block"><i class="bi bi-telephone me-1"></i>{{ $memberProfile->phone }}</small>
                       @endif
                       <small class="text-muted d-block">
                         {{ $countryName ?: trans('misc.not_available') }}@if($user->state), {{ $user->state }}@endif
                       </small>
                     </td>
                     <td>
                       @if ($memberProfile && ($memberProfile->job_role || $memberProfile->industry || $memberProfile->primary_purpose))
                         @if ($memberProfile->job_role)
                           <div class="small fw-medium">{{ $memberProfile->job_role }}</div>
                         @endif
                         @if ($memberProfile->industry)
                           <small class="text-muted d-block">{{ $memberProfile->industry }}</small>
                         @endif
                         @if ($memberProfile->primary_purpose)
                           <small class="text-muted d-block text-truncate" style="max-width: 210px;" title="{{ $memberProfile->primary_purpose }}">{{ $memberProfile->primary_purpose }}</small>
                         @endif
                       @else
                         <small class="text-muted">Not completed</small>
                       @endif
                       <div class="mt-1">
                         @if ($user->marketing_opt_in && !$user->marketing_unsubscribed_at)
                           <span class="badge bg-info-subtle text-info-emphasis border" style="font-size: 0.68rem;">Marketing Opt-In</span>
                         @endif
                         @if ($memberProfile?->profile_completed_at)
                           <span class="badge bg-success-subtle text-success-emphasis border" style="font-size: 0.68rem;">{{ $memberProfile->completion_percentage }}% Profile</span>
                         @endif
                       </div>
                     </td>
                     <td class="text-center">
                       <span class="badge rounded-pill {{ $promptDownloadsCount > 0 ? 'bg-primary-subtle text-primary-emphasis border' : 'bg-light text-muted border' }} px-2 py-1">
                         {{ number_format($promptDownloadsCount) }}
                       </span>
                     </td>
                     <td class="text-center">
                       @if ($hasSkillAccess || $skillDownloadsCount > 0)
                         <span class="badge rounded-pill {{ $skillDownloadsCount > 0 ? 'bg-success-subtle text-success-emphasis border' : 'bg-light text-muted border' }} px-2 py-1">
                           {{ number_format($skillDownloadsCount) }}
                         </span>
                         @if (!$hasSkillAccess && $skillDownloadsCount > 0)
                           <small class="d-block text-muted mt-1" style="font-size: 0.68rem;">Expired Sub</small>
                         @endif
                       @else
                         <span class="text-muted small" title="Free member — no skill access">N/A (Free)</span>
                       @endif
                     </td>
                     <td class="text-nowrap small">{{ Helper::formatDate($user->date) }}</td>

                    @php if ($user->status == 'pending') {
                  $mode    = 'info';
                 $_status = trans('admin.pending');
                           } elseif ($user->status == 'active') {
                  $mode = 'success';
                 $_status = trans('admin.active');
                           } else {
                 $mode = 'warning';
                 $_status = trans('admin.suspended');
                         }
                       @endphp

                     <td><span class="badge bg-{{$mode}}">{{ $_status }}</span></td>
                     <td class="text-end text-nowrap">
                      <div class="d-inline-flex align-items-center gap-2">
                      <!-- View User Details Modal Trigger -->
                      <button type="button" class="btn btn-link text-primary e-none fs-6 p-0 btnViewMember" 
                        data-id="{{ $user->id }}" 
                        title="{{ __('admin.view') }}">
                        <i class="bi-eye"></i>
                      </button>

                    @if ($user->id <> auth()->user()->id && $user->id <> 1)

                      <!-- Pro Test Modal Trigger -->
                      <button type="button" class="btn btn-link text-warning e-none fs-6 p-0 btnManageProTest" 
                        data-id="{{ $user->id }}" 
                        data-username="{{ $user->username }}" 
                        data-name="{{ $user->name ?: $user->username }}"
                        data-has-test="{{ $activeTestSub ? 'yes' : 'no' }}"
                        data-ends="{{ $activeTestSub ? Helper::formatDate($activeTestSub->ends_at) : '' }}"
                        data-remaining="{{ $activeTestSub ? $activeTestSub->days_remaining : '' }}"
                        data-notes="{{ $activeTestSub ? $activeTestSub->test_notes : '' }}"
                        data-grant-url="{{ url('panel/admin/members/' . $user->id . '/grant-test-pro') }}"
                        data-revoke-url="{{ url('panel/admin/members/' . $user->id . '/revoke-test-pro') }}"
                        title="{{ $activeTestSub ? 'Manage / Revoke Pro Test Access' : 'Grant Pro Test Access' }}">
                        <i class="bi bi-star{{ $activeTestSub ? '-fill' : '' }}"></i>
                      </button>

                  <a href="{{ url('panel/admin/members/edit', $user->id) }}" class="text-reset fs-6" title="{{ __('admin.edit') }}">
                         <i class="far fa-edit"></i>
                       </a>

                  {!! Form::open([
                 'method' => 'POST',
                 'route' => ['user.destroy', $user->id],
                 'id' => 'form'.$user->id,
                 'class' => 'd-inline-block m-0'
               ]) !!}
               {!! Form::button('<i class="bi-trash-fill"></i>', ['data-url' => $user->id, 'class' => 'btn btn-link text-danger e-none fs-6 p-0 actionDelete', 'title' => __('misc.delete')]) !!}
           {!! Form::close() !!}

        @endif
                      </div>
                       </td>

                   </tr><!-- /.TR -->
                   @endforeach

									@else
										<h5 class="text-center p-5 text-muted fw-light m-0">{{ trans('misc.no_results_found') }}

                      @if (!empty($hasActiveFilters))
                        <div class="d-block w-100 mt-2">
                          <a href="{{url('panel/admin/members')}}" class="btn btn-sm btn-outline-secondary"><i class="bi-arrow-counterclockwise me-1"></i> Reset Filters</a>
                        </div>
                      @endif
                    </h5>
									@endif

								</tbody>
								</table>
							</div><!-- /.box-body -->

				 </div><!-- card-body -->
 			</div><!-- card  -->

			{{ $data->onEachSide(1)->links() }}
 		</div><!-- col-lg-12 -->

	</div><!-- end row -->
</div><!-- end content -->

<!-- Pro Test Access Modal -->
<div class="modal fade" id="modalManageProTest" tabindex="-1" aria-labelledby="modalManageProTestLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold" id="modalManageProTestLabel">
          <i class="bi bi-star-fill text-warning me-1"></i> Pro Plan Test Access
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body py-3">
        <div class="d-flex align-items-center mb-3 p-2 bg-light rounded">
          <i class="bi bi-person-circle fs-3 text-muted me-2"></i>
          <div>
            <div class="fw-bold text-dark" id="modalTargetName"></div>
            <small class="text-muted" id="modalTargetUsername"></small>
          </div>
        </div>

        <!-- Section: Active Test Access -->
        <div id="sectionActiveTest" style="display: none;">
          <div class="alert alert-info border-0 d-flex align-items-center mb-3">
            <i class="bi bi-info-circle-fill me-2 fs-5"></i>
            <div>
              <strong>Active Test Access</strong><br>
              <small>Expires on <span id="modalCurrentEnds" class="fw-semibold"></span> (<span id="modalCurrentRemaining"></span>)</small>
              <small class="d-block text-muted" id="modalCurrentNotes"></small>
            </div>
          </div>

          <!-- Extend Duration Form -->
          <form id="formExtendTestPro" method="POST" action="">
            @csrf
            <label class="form-label small fw-semibold">Extend Duration</label>
            <div class="input-group mb-2">
              <select name="duration" class="form-select form-select-sm">
                <option value="7">+7 Days</option>
                <option value="14">+14 Days</option>
                <option value="30" selected>+30 Days (1 Month)</option>
                <option value="60">+60 Days</option>
                <option value="90">+90 Days</option>
                <option value="365">+365 Days (1 Year)</option>
              </select>
              <button type="submit" class="btn btn-dark btn-sm px-3">
                <i class="bi bi-calendar-plus me-1"></i> Extend
              </button>
            </div>
            <input type="text" name="notes" class="form-control form-control-sm mb-3" placeholder="Optional note for extension">
          </form>

          <hr>

          <!-- Revoke Access Form -->
          <form id="formRevokeTestPro" method="POST" action="">
            @csrf
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <span class="fw-semibold text-danger small d-block">Revoke Test Access</span>
                <small class="text-muted">Clears test quota and ends Pro features immediately.</small>
              </div>
              <button type="button" class="btn btn-outline-danger btn-sm px-3 actionRevokeTest">
                <i class="bi bi-x-circle me-1"></i> Revoke
              </button>
            </div>
          </form>
        </div>

        <!-- Section: Grant New Test Access -->
        <div id="sectionGrantTest" style="display: none;">
          <form id="formGrantTestPro" method="POST" action="">
            @csrf
            <p class="small text-muted mb-3">
              Grant test access to the <strong>Pro Photography Plan</strong>. This will enable full prompt copying, daily quotas, and high-res downloads without generating invoices or charging payment gateways.
            </p>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Duration <span class="text-danger">*</span></label>
              <select name="duration" class="form-select form-select-sm" required>
                <option value="7">7 Days (Quick Test)</option>
                <option value="14">14 Days (Two Weeks)</option>
                <option value="30" selected>30 Days (1 Month - Recommended)</option>
                <option value="60">60 Days (2 Months)</option>
                <option value="90">90 Days (Quarterly)</option>
                <option value="365">365 Days (1 Year)</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Admin Notes (Optional)</label>
              <input type="text" name="notes" class="form-control form-control-sm" placeholder="e.g. Partner review, QA testing">
            </div>

            <button type="submit" class="btn btn-dark w-100 py-2">
              <i class="bi bi-star-fill text-warning me-1"></i> Grant Pro Test Access
            </button>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Member Detail Modal -->
<div class="modal fade" id="modalMemberDetail" tabindex="-1" aria-labelledby="modalMemberDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow" id="modalMemberDetailContent">
      <!-- Loaded via AJAX -->
    </div>
  </div>
</div>
@endsection

@section('javascript')
<script type="text/javascript">
  $(document).on('click', '.btnViewMember', function(e) {
    e.preventDefault();
    var userId = $(this).data('id');
    var modalEl = new bootstrap.Modal(document.getElementById('modalMemberDetail'));

    $('#modalMemberDetailContent').html(
      '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>'
    );
    modalEl.show();

    $.ajax({
      url: '{{ url("panel/admin/members") }}/' + userId + '/detail',
      type: 'GET',
      dataType: 'html',
      success: function(response) {
        $('#modalMemberDetailContent').html(response);
      },
      error: function() {
        $('#modalMemberDetailContent').html('<div class="p-4 text-center text-danger"><i class="bi bi-exclamation-triangle fs-3 d-block mb-2"></i> Failed to load user details. Please try again.</div>');
      }
    });
  });
  $(document).on('click', '.btnManageProTest', function(e) {
    e.preventDefault();
    var btn = $(this);
    var name = btn.data('name');
    var username = btn.data('username');
    var hasTest = btn.data('has-test');
    var ends = btn.data('ends');
    var remaining = btn.data('remaining');
    var notes = btn.data('notes');
    var grantUrl = btn.data('grant-url');
    var revokeUrl = btn.data('revoke-url');

    $('#modalTargetName').text(name);
    $('#modalTargetUsername').text('@' + username);

    if (hasTest === 'yes') {
      $('#sectionActiveTest').show();
      $('#sectionGrantTest').hide();
      $('#modalCurrentEnds').text(ends);
      $('#modalCurrentRemaining').text(remaining);
      if (notes) {
        $('#modalCurrentNotes').text('Note: ' + notes).show();
      } else {
        $('#modalCurrentNotes').hide();
      }
      $('#formExtendTestPro').attr('action', grantUrl);
      $('#formRevokeTestPro').attr('action', revokeUrl);
    } else {
      $('#sectionActiveTest').hide();
      $('#sectionGrantTest').show();
      $('#formGrantTestPro').attr('action', grantUrl);
    }

    var modal = new bootstrap.Modal(document.getElementById('modalManageProTest'));
    modal.show();
  });

  $(document).on('click', '.actionRevokeTest', function(e) {
    e.preventDefault();
    var form = $(this).closest('form');
    $(this).blur();

    swal({
      title: "{{ trans('misc.delete_confirm') }}",
      text: "Are you sure you want to revoke Pro Plan test access for this user?",
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#DD6B55",
      confirmButtonText: "Yes, revoke it!",
      cancelButtonText: "{{ trans('misc.cancel_confirm') }}",
      closeOnConfirm: false,
      showLoaderOnConfirm: true
    }, function(isConfirm) {
      if (isConfirm) {
        form.submit();
      }
    });
  });

  (function () {
    function bindCustomRange(selectId, wrapperSelector, fromId, toId) {
      var select = document.getElementById(selectId);
      var fromInput = document.getElementById(fromId);
      var toInput = document.getElementById(toId);
      var wrappers = document.querySelectorAll(wrapperSelector);
      if (!select) return;

      function syncVisibility() {
        var isCustom = select.value === 'custom';
        wrappers.forEach(function (el) {
          el.classList.toggle('d-none', !isCustom);
        });
        if (fromInput) fromInput.required = isCustom;
        if (toInput) toInput.required = isCustom;
      }

      function syncBounds() {
        if (fromInput && toInput && fromInput.value) {
          toInput.min = fromInput.value;
        }
      }

      select.addEventListener('change', syncVisibility);
      if (fromInput) fromInput.addEventListener('change', syncBounds);
      syncVisibility();
      syncBounds();
    }

    bindCustomRange('promptPeriodSelect', '.js-prompt-custom-dates', 'promptFromDate', 'promptToDate');
    bindCustomRange('skillPeriodSelect', '.js-skill-custom-dates', 'skillFromDate', 'skillToDate');
  })();
</script>
@endsection
