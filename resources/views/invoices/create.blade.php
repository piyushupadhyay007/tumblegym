@extends('layouts.app')

@section('title', 'Create Invoice - TumbleGym')

@section('content')

    <style>
        /* Custom styles for the dark theme and form elements */
        .content-area {
            background-color: #0d1117;
            /* Dark background */
            color: #e6edf3;
            /* Light text */
            padding: 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid #30363d;
            padding-bottom: 1rem;
        }

        .page-title {
            font-weight: 600;
            font-size: 1.5rem;
        }

        .invoice-view-section {
            background-color: #161b22;
            padding: 2rem;
            border-radius: 8px;
        }

        .form-label {
            color: #c9d1d9;
        }

        .form-control,
        .form-select {
            /* background-color: #0d1117; */
            border: 1px solid #30363d;
            /* color: #e6edf3; */
            padding: 0.75rem 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #0d1117;
            border-color: #388bfd;
            box-shadow: 0 0 0 0.25rem rgba(56, 139, 253, 0.25);
            color: #e6edf3;
        }

        .btn-primary {
            background-color: #388bfd;
            border-color: #388bfd;
        }

        .btn-secondary {
            background-color: #21262d;
            border-color: #30363d;
            color: #c9d1d9;
        }

        .invoice-total {
            background-color: #0d1117;
            border: 1px solid #30363d;
            border-radius: 8px;
            padding: 1.5rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .total-row.final {
            font-weight: bold;
            font-size: 1.25rem;
            border-top: 1px dashed #30363d;
            padding-top: 10px;
            margin-top: 10px;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>

    <div class="content-area">
        <div class="page-header">
            <h1 class="page-title">Create New Invoice</h1>
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Invoices
            </a>
        </div>
        <form method="POST" action="{{ route('invoices.store') }}">
            @csrf
            <div class="invoice-view-section mb-4">

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="client" class="form-label">Select Client</label>
                            <select name="client" id="client" class="form-control @error('client') is-invalid @enderror"
                                required>
                                <option value="">Choose a client...</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}"
                                        {{ old('member') == $member->id ? 'selected' : '' }}>
                                        {{ $member->name }} - {{ $member->email }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="invoice_date" class="form-label">Invoice Date</label>
                            <input type="date" name="invoice_date" id="invoice_date"
                                class="form-control @error('invoice_date') is-invalid @enderror"
                                value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                            @error('invoice_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="due_date" class="form-label">Due Date</label>
                            <input type="date" name="due_date" id="due_date"
                                class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date') }}">
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="invoice-view-section mb-4">
                <h4 style="color: #e6edf3; margin-bottom: 20px;">Package details</h4>
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="package_type" class="form-label">Select package type</label>
                            <select name="package_type" id="package_type"
                                class="form-control @error('package_type') is-invalid @enderror" required>
                                <option value="">Choose a package type...</option>
                                @foreach ($packagestype as $packagetype)
                                    <option value="{{ $packagetype->id }}"
                                        {{ old('package_type') == $packagetype->id ? 'selected' : '' }}>
                                        {{ $packagetype->name }}</option>
                                @endforeach
                            </select>
                            @error('package_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="package" class="form-label">Select package</label>
                            <select name="package" id="package"
                                class="form-control @error('package') is-invalid @enderror" required>
                                <option value="">Choose a package...</option>
                                @foreach ($packages as $package)
                                    <option value="{{ $package->id }}"
                                        {{ old('package') == $package->id ? 'selected' : '' }}>
                                        {{ $package->name }}</option>
                                @endforeach
                            </select>
                            @error('package')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="duration">Duration</label>
                            <input type="number" readonly class="form-control @error('duration') border-red-500 @enderror"
                                id="duration" placeholder="Enter Duration" name="duration"
                                value="{{ old('duration', 0) }}" min="0">
                            @error('duration')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="session">Session</label>
                            <input type="number" readonly class="form-control @error('session') border-red-500 @enderror"
                                id="session" placeholder="Enter Session" name="session" value="{{ old('session', 0) }}"
                                min="0">
                            @error('session')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="fullName">Start date *</label>
                            <input type="date" class="form-control" id="start_date" placeholder="Enter Start Date"
                                name="start_date" value="{{ old('start_date') }}" required min="0"
                                @error('start_date') border-red-500 @enderror" readonly>
                            @error('start_date')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="fullName">End date *</label>
                            <input type="date" class="form-control" id="end_date" placeholder="Enter End Date"
                                name="end_date" value="{{ old('end_date') }}" required min="0"
                                @error('end_date') border-red-500 @enderror" readonly>
                            @error('end_date')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="fullName">Package Fees *</label>
                            <input type="number" class="form-control" id="fees" placeholder="Enter Fees"
                                name="fees" value="{{ old('fees') }}" required min="0"
                                @error('fees') border-red-500 @enderror" readonly>
                            @error('fees')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    {{-- <div class="col-md-3">
                        <div class="form-group">
                            <label for="fullName">Registration Fees *</label>
                            <input type="number" class="form-control" id="registration_fees"
                                placeholder="Enter Registration Fees" name="registration_fees"
                                value="{{ old('registration_fees') }}" required min="0"
                                @error('registration_fees') border-red-500 @enderror" readonly>
                            @error('registration_fees')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div> --}}
                </div>
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="fullName">Discount</label>
                            <input type="number" class="form-control" id="discount" placeholder="Enter discount"
                                name="discount" value="{{ old('discount') ?? 0 }}" min="0"
                                @error('discount') border-red-500 @enderror">
                            @error('discount')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="fullName">Rate</label>
                            <input type="text" readonly class="form-control" id="rate" placeholder="Enter rate"
                                name="rate" value="{{ old('rate') ?? 0 }}" min="0"
                                @error('rate') border-red-500 @enderror">
                            @error('rate')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fullName">Discount Reason</label>
                            <input type="text" class="form-control" id="discount_reason"
                                placeholder="Enter discount reason" name="discount_reason"
                                value="{{ old('discount_reason') }}" min="0"
                                @error('discount_reason') border-red-500 @enderror">
                            @error('discount_reason')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    {{-- <div class="col-md-3">
                        <div class="form-group">
                            <label for="package_type" class="form-label">Select Days</label>
                            <select name="days" id="days"
                                class="form-control @error('days') is-invalid @enderror" required>
                                <option value="">Choose days...</option>
                                @foreach ($days as $day)
                                    <option value="{{ $day->id }}" {{ old('days') == $day->id ? 'selected' : '' }}>
                                        {{ $day->name }}</option>
                                @endforeach
                            </select>
                            @error('days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div> --}}
                    {{-- <div class="col-md-3">
                        <div class="form-group">
                            <label for="package_type" class="form-label">Select Time</label>
                            <select name="time" id="time"
                                class="form-control @error('time') is-invalid @enderror" required>
                                <option value="">Choose time...</option>
                                @foreach ($times as $time)
                                    <option value="{{ $time->id }}" {{ old('time') == $time->id ? 'selected' : '' }}>
                                        {{ $time->name }}</option>
                                @endforeach
                            </select>
                            @error('time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div> --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="instructor" class="form-label">Select Instructor</label>
                            <select name="instructor" id="instructor"
                                class="form-control @error('instructor') is-invalid @enderror" required>
                                <option value="">Choose instructor...</option>
                                @foreach ($instructors as $instructor)
                                    <option value="{{ $instructor->id }}"
                                        {{ old('instructor') == $instructor->id ? 'selected' : '' }}>
                                        {{ $instructor->name }}</option>
                                @endforeach
                            </select>
                            @error('instructor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="invoice-view-section">
                <h4 style="color: #e6edf3; margin-bottom: 20px;">Payment Details</h4>
                <h3 style="color: #e6edf3; margin-bottom: 20px;" class="total">Total Amount : <span>0</span></h3>

                <div id="invoice-items">
                    <div class="invoice-item row mb-3">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="payment_mode" class="form-label">Select Payment mode</label>
                                <select name="payment_mode" id="payment_mode"
                                    class="form-control @error('payment_mode') is-invalid @enderror" required>
                                    <option value="">Choose payment mode...</option>
                                    @foreach ($paymentmodes as $mode)
                                        <option value="{{ $mode->name }}"
                                            {{ old('payment_mode') == $mode->name ? 'selected' : '' }}>
                                            {{ $mode->name }}</option>
                                    @endforeach
                                </select>
                                @error('payment_mode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="fullName">Payment Details</label>
                                <input type="text" class="form-control" id="payment_details"
                                    placeholder="Enter Payment details" name="payment_details"
                                    value="{{ old('payment_details') }}" min="0"
                                    @error('payment_details') border-red-500 @enderror">
                                @error('payment_details')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="fullName">Paid Amount</label>
                                <input type="number" class="form-control" id="paid_amount"
                                    placeholder="Enter Paid Amount" name="paid_amount"
                                    value="{{ old('paid_amount') ?? 0 }}" min="0"
                                    @error('paid_amount') border-red-500 @enderror">
                                @error('paid_amount')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="fullName">Final Balance</label>
                                <input type="number" class="form-control" id="final_balance"
                                    placeholder="Enter Final balance" name="final_balance"
                                    value="{{ old('final_balance') ?? 0 }}" min="0"
                                    @error('final_balance') border-red-500 @enderror">
                                @error('final_balance')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="invoice-item row mb-3">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="sales_executive" class="form-label">Select Sale Executive</label>
                                <select name="sales_executive" id="sales_executive"
                                    class="form-control @error('sales_executive') is-invalid @enderror" required>
                                    <option value="">Choose sales executive...</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('sales_executive') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}</option>
                                    @endforeach
                                </select>
                                @error('sales_executive')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fullName">Comments</label>
                                <input type="text" class="form-control" id="comments" placeholder="Enter Comments"
                                    name="comments" value="{{ old('comments') }}" min="0"
                                    @error('comments') border-red-500 @enderror">
                                @error('comments')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Invoice
                    </button>
                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#package_type').change(function() {
                fetch('/api/packages?package_type=' + $(this).val())

                    .then(function(response) {
                        return response.json();
                    })
                    .then(function(myJson) {
                        var options = '';
                        myJson.forEach(function(value) {
                            options += '<option value="' + value.id + '">' + value.name +
                                '</option>';
                        });
                        $('#package').html(options);
                        $('#package').trigger('change');
                    });
            });

            $('#package').change(function() {
                fetch('/api/packages/' + $(this).val())
                    .then(function(response) {
                        return response.json();
                    })
                    .then(function(myJson) {

                        let startDate = new Date();

                        let endDate = new Date(startDate);
                        endDate.setDate(endDate.getDate() + parseInt(myJson.duration));

                        let startDateFormatted = startDate.toISOString().split('T')[0];
                        let endDateFormatted = endDate.toISOString().split('T')[0];

                        // Set values in form
                        $('#duration').val(myJson.duration);
                        $('#session').val(myJson.session);
                        $('#start_date').val(startDateFormatted);
                        $('#end_date').val(endDateFormatted);
                        $('#fees').val(myJson.fees);
                    });
            });


            // $('#registration_fees').on('keyup change', function() {
            //     var fees = Number($('#fees').val());
            //     var registration_fees = Number($(this).val());
            //     $('#rate').val(fees + registration_fees);
            //     $('#final_balance').val(fees + registration_fees);
            //     $('.total').find('span').text($('#rate').val());
            // });
            $('#discount').on('keyup change', function() {
                var fees = Number($('#fees').val());
                // var registration_fees = Number($('#registration_fees').val());
                var discount = Number($(this).val());
                $('#rate').val((fees) - discount);
                $('#final_balance').val((fees) - discount);
                $('.total').find('span').text($('#rate').val());
            });
            $('#paid_amount').on('keyup change', function() {
                $('#final_balance').val(Number($('#rate').val()) - Number($(this).val()));
            });
        });

        // $(document).ready(function() {
        //     $('#client').on('change', function() {
        //         let memberId = $(this).val();

        //         if (memberId) {
        //             $.ajax({
        //                 url: '/members/' + memberId + '/registration-fee',
        //                 type: 'GET',
        //                 success: function(response) {
        //                     $('#registration_fees').val(response.registration_fee);
        //                 },
        //                 error: function() {
        //                     alert('Unable to fetch registration fee. Please try again.');
        //                 }
        //             });
        //         } else {
        //             $('#registration_fees').val('');
        //         }
        //     });
        // });
    </script>
@endsection
