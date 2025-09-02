@extends('layouts.app')

@section('title', 'Invoice #' . $invoice->invoice_number . ' - TumbleGym')

@section('content')
    <style>
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #161b22;
            /* Darker card background */
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            border: 1px solid #30363d;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #30363d;
        }

        .company-info h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #e6edf3;
            margin-bottom: 5px;
        }

        .company-info p {
            font-size: 0.9rem;
            color: #8b949e;
            margin-bottom: 3px;
        }

        .invoice-meta {
            text-align: right;
        }

        .invoice-meta div {
            margin-bottom: 10px;
        }

        .invoice-meta label {
            font-size: 0.8rem;
            color: #8b949e;
            text-transform: uppercase;
            margin-bottom: 5px;
            display: block;
        }

        .invoice-meta h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #e6edf3;
            margin: 0;
        }

        .invoice-meta p {
            font-size: 1rem;
            color: #c9d1d9;
            margin: 0;
        }

        .client-info {
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #30363d;
        }

        .client-info h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #e6edf3;
            margin-bottom: 15px;
        }

        .client-info p {
            font-size: 0.95rem;
            color: #c9d1d9;
            margin-bottom: 5px;
        }

        .invoice-items-table .table {
            color: #e6edf3;
            margin-bottom: 30px;
        }

        .invoice-items-table .table th,
        .invoice-items-table .table td {
            border-color: #30363d;
            padding: 15px;
            vertical-align: middle;
        }

        .invoice-items-table .table th {
            color: #8b949e;
            font-size: 0.85rem;
            text-transform: uppercase;
            font-weight: 600;
        }

        .invoice-items-table .table td {
            font-size: 0.95rem;
        }

        .invoice-summary {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 40px;
        }

        .invoice-summary-box {
            width: 100%;
            max-width: 300px;
            background-color: #0d1117;
            border-radius: 8px;
            padding: 20px;
            border: 1px solid #30363d;
        }

        .invoice-summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 0.95rem;
            color: #c9d1d9;
        }

        .invoice-summary-row.total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #388bfd;
            /* Highlight total */
            padding-top: 15px;
            border-top: 1px solid #30363d;
            margin-top: 15px;
        }

        .invoice-notes {
            margin-bottom: 40px;
        }

        .invoice-notes h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #e6edf3;
            margin-bottom: 10px;
        }

        .invoice-notes p {
            font-size: 0.95rem;
            color: #c9d1d9;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding-top: 20px;
            border-top: 1px solid #30363d;
        }

        .signature {
            font-family: 'Dancing Script', cursive;
            /* Example for a script font */
            font-size: 2.5rem;
            color: #e6edf3;
            line-height: 1;
        }

        .signature-label {
            font-size: 0.8rem;
            color: #8b949e;
            margin-top: 5px;
        }

        .terms-conditions {
            font-size: 0.8rem;
            color: #8b949e;
            text-align: right;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .invoice-container {
                padding: 20px;
            }

            .invoice-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .company-info {
                margin-bottom: 20px;
            }

            .invoice-meta {
                text-align: center;
            }

            .client-info {
                text-align: center;
            }

            .invoice-summary {
                justify-content: center;
            }

            .invoice-summary-box {
                max-width: 100%;
            }

            .signature-section {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .terms-conditions {
                margin-top: 15px;
            }

        }

        @media print {
            .content-area {
                background: white;
                color: black;
            }
        }
    </style>

    <div class="content-area">
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif
        <div class="text-right">
            <button class="btn btn-primary" type="button" onclick="print()">Download</button>
            <button id="shareBtn" class="btn btn-primary">Share on WhatsApp</button>
        </div>
        <div class="invoice-container" id="printArea">
            <!-- Invoice Header -->
            <div class="invoice-header">
                <div class="company-info">

                    <h2><img src="{{ asset('images/gym-logo.png') }}" alt="Logo" class="logo" width="50"
                            height="50">Tumble Gym</h2>
                    <p class="mt-4">Address</p>
                    {{-- {{ dd($invoice) }} --}}
                    <p>{{ auth()->user()->role === 'franchise' ? auth()->user()->franchise->address : '5, Indradhanush, Hennur Bagalur Main Road, Kothanur, Bengaluru – 560077.' }}
                    </p>
                    <p>support@tumblegym.in</p>
                </div>
                <div class="invoice-meta">
                    <div>
                        <label>INVOICE NO.</label>
                        <h3>{{ $invoice->invoice_number }}</h3>
                    </div>
                    <div>
                        <label>PAYMENT</label>
                        <p>{{ $invoice->payment_mode ?? 'Online' }}</p> {{-- Assuming a payment_method field --}}
                    </div>
                    <div>
                        <label>DATE</label>
                        <h3>{{ date('d-m-Y', strtotime($invoice->invoice_date)) }}</h3>
                    </div>
                </div>
            </div>

            <!-- Client Information -->
            <div class="client-info">
                <h4>Customer Detail</h4>
                <p>{{ $invoice->member->name ?? 'N/A' }}</p> {{-- Assuming 'name' on client model --}}
                <p>{{ $invoice->member->email ?? 'N/A' }}</p> {{-- Assuming 'email' on client model --}}
                <div class="row mt-3">
                    <div class="col-md-6">
                        <p>Address</p>
                        <p>{{ $invoice->member->address ?? 'Lorem ipsum is simply dummy text of the printing and typesetting industry' }}
                        </p> {{-- Assuming 'address' on client model --}}
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p>Phone no.</p>
                        <p>+91 {{ $invoice->member->phone ?? '6854152687' }}</p> {{-- Assuming 'phone_number' on client model --}}
                    </div>
                </div>
            </div>

            <!-- Invoice Items Table -->
            <div class="invoice-items-table table-responsive">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Package Type</th>
                            <th>Package Detail</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>AMOUNT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>{{ $invoice->package_type->name }}</td>
                            <td>{{ $invoice->package->name }}</td>
                            <td>{{ date('d-m-Y', strtotime($invoice->package->start_date)) }}</td>
                            <td>{{ date('d-m-Y', strtotime($invoice->package->end_date)) }}</td>
                            <td>₹{{ number_format($invoice->rate, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Invoice Summary -->
            <div class="invoice-summary">
                <div class="invoice-summary-box">
                    <div class="invoice-summary-row">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($invoice->rate, 2) }}</span>
                    </div>
                    <div class="invoice-summary-row">
                        <span>Tax (GST 18%)</span>
                        <span>₹{{ number_format($invoice->rate * (18 / 100), 2) }}</span>
                    </div>
                    <div class="invoice-summary-row total">
                        <span>Total</span>
                        <span>₹{{ number_format($invoice->rate + $invoice->rate * (18 / 100), 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Invoice Notes -->
            <div class="invoice-notes">
                <h4>Notes</h4>
                <p>{{ $invoice->notes ?? 'Thank you for your business!' }}</p>
            </div>

            <!-- Signature Section -->
            <div class="signature-section">
                <div>
                    {{-- <p class="signature">Kumar Sarma</p> --}}
                    <p class="signature-label">Authorized Signature</p>
                </div>
                <p class="terms-conditions">*Terms & Conditions Apply</p>
            </div>
            <div class="terms">
                <p>All services are provided in accordance with the agreed proposal and scope of work. The client
                    acknowledges that payments are non-refundable once the project has commenced. Any deviations or
                    additional requirements beyond the agreed scope shall be subject to separate charges and timelines.
                    Deliverables shall be released only upon receipt of full payment. TumbleGym shall not be held liable for
                    delays arising from client-side approvals, incomplete information, or third-party dependencies.</p>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

        <!-- Loader -->
        <div id="loader"
            style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.8);z-index:9999;align-items:center;justify-content:center;">
            <div style="font-size:18px;font-weight:bold;color: #0d1117">Processing... Please wait</div>
        </div>

        <script>
            document.getElementById("shareBtn").addEventListener("click", function() {
                let invoice = document.getElementById("printArea");
                let loader = document.getElementById("loader");

                loader.style.display = "flex";

                html2canvas(invoice).then((canvas) => {
                    const imgData = canvas.toDataURL("image/png");
                    const pdf = new jspdf.jsPDF();
                    pdf.addImage(imgData, "PNG", 10, 10, 190, 0);

                    const pdfBlob = pdf.output("blob");

                    let formData = new FormData();
                    formData.append("file", pdfBlob, "invoice.pdf");

                    // const saveInvoiceUrl = "{{ url('/api/save-invoice') }}";
                    const saveInvoiceUrl = "https://tumblegym-crm.com/api/save-invoice";

                    let invoiceNumber = "{{ $invoice->invoice_number }}";
                    let invoiceRate = {{ $invoice->rate }};
                    let phone = '+91' + "{{ $invoice->member->phone ?? '' }}";
                    let companyName = "{{ config('app.name') }}";
                    let totalAmount = (invoiceRate + invoiceRate * 0.18).toFixed(2);
                    fetch(saveInvoiceUrl, {
                            method: "POST",
                            body: formData,
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.url) {
                                // let finalMessage = message.replace("DOWNLOAD_LINK", data.url);
                                let finalMessage =
                                    `Dear Customer,Your invoice is ready.
                                    Invoice Number: ${invoiceNumber} 
                                    Amount: ₹${totalAmount}
                                    You can securely download your invoice from the link below:
                                    ${data.url}
                                    Thank you for choosing *${companyName}*.
                                    For any queries, feel free to contact us.`;


                                let whatsappUrl = "";

                                if (phone && phone.trim() !== "") {
                                    whatsappUrl =
                                        `https://wa.me/${phone}?text=${encodeURIComponent(finalMessage)}`;
                                } else {
                                    alert(" Phone number not available, opening forward window instead.");
                                    whatsappUrl = `https://wa.me/?text=${encodeURIComponent(finalMessage)}`;
                                }

                                window.open(whatsappUrl, "_blank");
                            }
                        })
                        .catch(err => {
                            console.error("Error saving invoice:", err);
                            alert("Something went wrong while generating invoice.");
                        })
                        .finally(() => {
                            loader.style.display = "none";
                        });
                });
            });
        </script>




        <script>
            async function print() {
                // Clean up styles for printing
                $('body').css('background', 'white').css('color', 'black').css('border', '0px !important');
                $('.invoice-container,h1,h2,h3,h4,h5,h6,p,span,a,div').css('background', 'white').css('color', 'black').css(
                    'border', '0px !important');
                $('.invoice-summary-box,h1,h2,h3,h4,h5,h6,p,span,a,div').css('background', 'white').css('color', 'black')
                    .css('border', '0px !important');
                $('.signature-section').css('font-size', '8px');
                $('.terms p').css('font-size', '8px');
                $('.invoice-notes').remove();

                const element = document.getElementById("printArea");

                // 👇 Important part: useCORS added
                const canvas = await html2canvas(element, {
                    scale: 2,
                    useCORS: true, // ✅ allow cross-origin images
                    allowTaint: true // ✅ allow tainted canvas (in case server doesn’t send CORS headers)
                });

                const imgData = canvas.toDataURL("image/png");

                const {
                    jsPDF
                } = window.jspdf;
                const pdf = new jsPDF("p", "mm", "a4");

                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = pdf.internal.pageSize.getHeight();

                const imgWidth = pdfWidth;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                let heightLeft = imgHeight;
                let position = 0;

                pdf.addImage(imgData, "PNG", 0, position, imgWidth, imgHeight);
                heightLeft -= pdfHeight;

                while (heightLeft > 0) {
                    position = -(imgHeight - heightLeft);
                    pdf.addPage();
                    pdf.addImage(imgData, "PNG", 0, position, imgWidth, imgHeight);
                    heightLeft -= pdfHeight;
                }

                pdf.save("invoice.pdf");
                location.reload();
            }
        </script>
    @endsection
