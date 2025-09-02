<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-user"></i> {{ $client->name }}
                    <small class="float-end">Total Invoices: {{ $invoices->count() }}</small>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>Email:</strong> {{ $client->email }}
                    </div>
                    <div class="col-md-3">
                        <strong>Phone:</strong> {{ $client->phone }}
                    </div>
                    <div class="col-md-3">
                        <strong>Total Amount:</strong> ${{ number_format($invoices->sum('amount'), 2) }}
                    </div>
                    <div class="col-md-3">
                        <strong>Paid Amount:</strong> ${{ number_format($invoices->where('status', 'paid')->sum('amount'), 2) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($invoices->count() > 0)
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Invoice #</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Created Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
            <tr>
                <td>
                    <strong>{{ $invoice->invoice_number }}</strong>
                </td>
                <td>{{ $invoice->description ?? 'Gym Membership' }}</td>
                <td>
                    <span class="fw-bold">${{ number_format($invoice->amount, 2) }}</span>
                </td>
                <td>
                    @if($invoice->status == 'paid')
                        <span class="badge bg-success">
                            <i class="fas fa-check"></i> Paid
                        </span>
                    @elseif($invoice->status == 'pending')
                        <span class="badge bg-warning">
                            <i class="fas fa-clock"></i> Pending
                        </span>
                    @elseif($invoice->status == 'overdue')
                        <span class="badge bg-danger">
                            <i class="fas fa-exclamation-triangle"></i> Overdue
                        </span>
                    @else
                        <span class="badge bg-secondary">{{ ucfirst($invoice->status) }}</span>
                    @endif
                </td>
                <td>
                    @if($invoice->due_date)
                        {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M, Y') }}
                        @if($invoice->status !== 'paid' && \Carbon\Carbon::parse($invoice->due_date)->isPast())
                            <small class="text-danger">(Overdue)</small>
                        @endif
                    @else
                        <span class="text-muted">No due date</span>
                    @endif
                </td>
                <td>{{ $invoice->created_at->format('d M, Y') }}</td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-sm btn-outline-primary" title="View Invoice" target="_blank">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Invoice" target="_blank">
                            <i class="fas fa-edit"></i>
                        </a>
                        @if($invoice->status !== 'paid')
                        <button class="btn btn-sm btn-outline-success mark-paid" data-invoice-id="{{ $invoice->id }}" title="Mark as Paid">
                            <i class="fas fa-check"></i>
                        </button>
                        @endif
                        <a href="{{ route('invoices.download', $invoice->id) }}" class="btn btn-sm btn-outline-info" title="Download PDF" target="_blank">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot class="table-light">
            <tr>
                <th colspan="2">Summary</th>
                <th>${{ number_format($invoices->sum('amount'), 2) }}</th>
                <th>
                    <small>
                        Paid: {{ $invoices->where('status', 'paid')->count() }}<br>
                        Pending: {{ $invoices->where('status', 'pending')->count() }}
                    </small>
                </th>
                <th colspan="3"></th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Quick Stats Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h5>${{ number_format($invoices->where('status', 'paid')->sum('amount'), 2) }}</h5>
                <small>Total Paid</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h5>${{ number_format($invoices->where('status', 'pending')->sum('amount'), 2) }}</h5>
                <small>Total Pending</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h5>${{ number_format($invoices->where('status', 'overdue')->sum('amount'), 2) }}</h5>
                <small>Total Overdue</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h5>{{ $invoices->count() }}</h5>
                <small>Total Invoices</small>
            </div>
        </div>
    </div>
</div>

@else
<div class="alert alert-info text-center">
    <i class="fas fa-info-circle fa-3x mb-3"></i>
    <h5>No Invoices Found</h5>
    <p>This client doesn't have any invoices yet.</p>
    <a href="{{ route('invoices.create', ['client_id' => $member->id]) }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create First Invoice
    </a>
</div>
@endif

<script>
// Mark invoice as paid functionality
$('.mark-paid').on('click', function() {
    var invoiceId = $(this).data('invoice-id');
    var button = $(this);

    if (confirm('Mark this invoice as paid?')) {
        $.ajax({
            url: '/invoices/' + invoiceId + '/mark-paid',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Update the row
                    var row = button.closest('tr');
                    row.find('.badge').removeClass('bg-warning bg-danger').addClass('bg-success').html('<i class="fas fa-check"></i> Paid');
                    button.remove();

                    // Show success message
                    toastr.success('Invoice marked as paid successfully!');
                } else {
                    alert('Error updating invoice status');
                }
            },
            error: function() {
                alert('Error updating invoice status');
            }
        });
    }
});
</script>
