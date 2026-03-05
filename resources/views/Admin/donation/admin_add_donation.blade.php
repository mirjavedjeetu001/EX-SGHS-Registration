@extends('Admin.master')

@section('title', 'Add Donation by Admin')

@section('content')
<div class="container-fluid p-4">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard_index') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('donation_report') }}" class="text-decoration-none">Donation Report</a></li>
                <li class="breadcrumb-item active">Add Donation</li>
            </ol>
        </nav>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-8 col-xl-6 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-hand-holding-heart me-2"></i>Add Donation/Sponsorship on Behalf of Member
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin_donation_submit') }}" method="POST" id="donationForm">
                        @csrf
                        
                        {{-- Donation Type --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="type" id="typeDonation" value="Donation" required checked>
                                    <label class="btn btn-outline-success w-100 py-3" for="typeDonation">
                                        <i class="fas fa-heart fa-lg mb-2 d-block"></i>
                                        <span class="fw-semibold">Donation</span>
                                    </label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="type" id="typeSponsorship" value="Sponsorship">
                                    <label class="btn btn-outline-warning w-100 py-3" for="typeSponsorship">
                                        <i class="fas fa-star fa-lg mb-2 d-block"></i>
                                        <span class="fw-semibold">Sponsorship</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Batch Selection --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Select Batch <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg" name="batch" id="batchSelect" required>
                                <option value="">-- Select Batch --</option>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch }}">Batch {{ $batch }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Member Selection --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Select Member(s) <span class="text-muted fw-normal">(Optional - leave empty for batch-wide)</span></label>
                            <select class="form-select" name="members[]" id="memberSelect" multiple>
                                <option value="">Select batch first...</option>
                            </select>
                            <div class="form-text">Leave empty to add donation for entire batch. Select specific members to add individual donations.</div>
                            <div id="memberLoading" class="text-primary mt-2 d-none">
                                <span class="spinner-border spinner-border-sm me-1"></span> Loading members...
                            </div>
                        </div>

                        {{-- Purpose --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Purpose <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" name="purpose" placeholder="e.g., School Development, Student Support" required>
                        </div>

                        {{-- Amount --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Amount (BDT) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">৳</span>
                                <input type="number" class="form-control" name="amount" min="1" placeholder="Enter amount" required>
                            </div>
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-amount" data-amount="500">৳500</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-amount" data-amount="1000">৳1,000</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-amount" data-amount="2000">৳2,000</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-amount" data-amount="5000">৳5,000</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-amount" data-amount="10000">৳10,000</button>
                            </div>
                        </div>

                        {{-- Remarks --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Remarks <span class="text-muted fw-normal">(Optional)</span></label>
                            <textarea class="form-control" name="remarks" rows="2" placeholder="Any additional notes..."></textarea>
                        </div>

                        {{-- Notification Options --}}
                        <div class="mb-4 p-3 bg-light rounded-3">
                            <label class="form-label fw-semibold mb-3">
                                <i class="fas fa-bell me-1"></i>Send Notification
                            </label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="send_sms" id="sendSms" checked>
                                <label class="form-check-label" for="sendSms">
                                    <i class="fas fa-sms text-primary me-1"></i>Send SMS notification
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="send_email" id="sendEmail" checked>
                                <label class="form-check-label" for="sendEmail">
                                    <i class="fas fa-envelope text-danger me-1"></i>Send Email notification
                                </label>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg py-3">
                                <i class="fas fa-plus-circle me-2"></i>Add Donation Record
                            </button>
                            <a href="{{ route('donation_report') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Report
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2 for member dropdown
    $('#memberSelect').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select members (optional)',
        allowClear: true,
        width: '100%'
    });
    
    // Quick amount buttons
    $('.quick-amount').click(function() {
        $('input[name="amount"]').val($(this).data('amount'));
    });
    
    // Load members when batch changes
    $('#batchSelect').change(function() {
        var batch = $(this).val();
        var $memberSelect = $('#memberSelect');
        var $loading = $('#memberLoading');
        
        if (!batch) {
            $memberSelect.empty().append('<option value="">Select batch first...</option>').trigger('change');
            return;
        }
        
        $loading.removeClass('d-none');
        $memberSelect.prop('disabled', true);
        
        $.ajax({
            url: '{{ route("admin_get_members_by_batch") }}',
            method: 'GET',
            data: { batch: batch },
            success: function(response) {
                $memberSelect.empty();
                if (response.members && response.members.length > 0) {
                    response.members.forEach(function(member) {
                        $memberSelect.append(new Option(member.FullName + ' (' + member.PhoneNumber + ')', member.id, false, false));
                    });
                } else {
                    $memberSelect.append('<option value="">No members found</option>');
                }
                $memberSelect.trigger('change');
            },
            error: function() {
                $memberSelect.empty().append('<option value="">Error loading members</option>').trigger('change');
            },
            complete: function() {
                $loading.addClass('d-none');
                $memberSelect.prop('disabled', false);
            }
        });
    });
});
</script>
@endpush
@endsection
