<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Document</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap4-6-2.min.css') }}">
    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
            }
            .no-print {
                display: none;
            }
            hr {
                border-top: 1px solid black !important;
            }
            .table-bordered th,
            .table-bordered td,
            .table-bordered {
                border: 1px solid black !important;
            }
            .stamp {
                border: 3px double red !important;
                color: red !important;
                font-weight: bold !important;
                padding: 8px 20px !important;
                text-transform: uppercase !important;
                font-size: 1.5rem !important;
                display: inline-block !important;
                margin-top: 10px !important;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5>PITAHC Integrated Management System (PIMS)</h5>
                <h6>Document Tracking</h6>
                <h4><strong>DOCUMENT MONITORING SLIP</strong></h4>
            </div>
            <div>
                <img src="{{ asset('images/logo4.png') }}" alt="PITAHC Logo" style="height: 100px;">
                <img src="{{ asset('images/Bagong Pilipinas Logo.png') }}" alt="Bagong Pilipinas Logo" style="height: 125px;">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-8">
                <div class="row invoice-info mb-2">
                    <div class="col-12">
                        <strong>Document Title:</strong><br>
                        <span style="font-size: 1.5rem;">{{ $document->document_title }}</span>
                    </div>
                </div>
                <div class="row invoice-info">
                    <div class="col-sm-6 invoice-col">
                        <strong>Document Route:</strong><br>
                        {{ $document->documentRoute->document_route_name }}
                    </div>
                    <div class="col-sm-6 invoice-col">
                        <strong>Document Date:</strong><br>
                        {{ $document->created_at->format('M d, Y h:i A') }}
                    </div>
                </div>
                <div class="row invoice-info">
                    <div class="col-sm-6 invoice-col">
                        <strong>Document Type:</strong><br>
                        {{ $document->document_type->document_type_name }}
                    </div>
                    <div class="col-sm-6 invoice-col">
                        <strong>Deadline:</strong><br>
                        {{ $document->expected_completion_date ? \Carbon\Carbon::parse($document->expected_completion_date)->format('M d, Y') : '(Not set)' }}
                    </div>
                </div>
                <div class="row invoice-info">
                    <div class="col-sm-6 invoice-col">
                        <strong>Document Sub-Type:</strong><br>
                        {{ $document->document_sub_type->document_sub_type_name }}
                    </div>
                    <div class="col-sm-6 invoice-col">
                        <strong>Note:</strong><br>
                        {{ $document->note ?? '(No notes)' }}
                    </div>
                </div>
                <div class="row invoice-info">
                    <div class="col-sm-6 invoice-col">
                        <strong>Attachments:</strong><br>
                        {{ $document->specify_attachments ?? '(No attachments)' }}
                    </div>
                </div>
                @if($document->extremely_urgent_id == 1)
                <div class="row invoice-info mt-4">
                    <div class="col-12 text-left">
                        <div class="stamp">Extremely Urgent</div>
                    </div>
                </div>
                @endif
            </div>
            <div class="col-4 d-flex flex-column align-items-center justify-content-start">
                <img src="{{ route('qr.code.generate', ['data' => base64_encode(route('documents.public.show', ['tracking_number' => Crypt::encryptString($document->document_reference_code)]))]) }}" alt="qrcode" style="margin-left: 5px;"/>
                <p class="lead mt-2">Tracking #: {{ $document->document_reference_code }}</p>
            </div>
        </div>

        <hr>
        <h5 class="mt-4 mb-3">Routing History</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr style="text-align: center; vertical-align: middle;">
                        <th style="width: 18%;">Date Created/Received</th>
                        <th style="width: 18%;">Date Forwarded</th>
                        <th style="width: 7%;">From</th>
                        <th style="width: 7%;">To</th>
                        <th style="width: 35%;">Action/Remarks</th>
                        <th style="width: 15%;">Name/Signature</th>
                    </tr>
                </thead>
                <tbody id="routing-history-table-body">
                    @forelse ($document->logs as $log)
                        <tr>
                            <td>
                                @if ($loop->first)
                                    Created at {{ $log->created_at->format('M d, Y h:i A') }} by {{ $log->userCreated->signature_name }}
                                @else
                                    Received at {{ $log->created_at->format('M d, Y h:i A') }} by {{ $log->userCreated->signature_name ?? '' }}
                                @endif
                            </td>
                            <td>
                                @if ($log->forwarded_date)
                                    Forwarded at {{ $log->forwarded_date->format('M d, Y h:i A') }} by {{ $log->userForwarded->signature_name ?? '' }}
                                @endif
                            </td>
                            <td>{{ $log->fromDocumentRoute->initials }}</td>
                            <td>{{ $log->toDocumentRoute->initials ?? '' }}</td>
                            <td>{{ $log->remarks }}</td>
                            <td>{{ $log->userForwarded->signature_name ?? '' }}</td>
                        </tr>
                    @empty
                        @if (isset($blankHistoryMode) && $blankHistoryMode)
                            <tr style="height: 38px;"> {{-- Match rowHeight from JS --}}
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                        @endif
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Use a slight delay to ensure all content is rendered before calculating height
            setTimeout(function() {
                const tableBody = document.getElementById('routing-history-table-body');
                const rowHeight = 26; // Approximate height of a row in pixels, adjust if necessary
                const a4Height = 1123; // A4 height in pixels at 96 DPI for portrait mode

                // Use scrollHeight on the body for a more accurate measure of total content height
                const totalHeight = document.body.scrollHeight;

                // Calculate the height of the content on the final page
                const contentOnFinalPage = totalHeight % a4Height;

                let remainingHeight;

                if (contentOnFinalPage === 0) {
                    // Content perfectly fills the pages, no rows needed.
                    remainingHeight = 0;
                } else {
                    // Calculate the empty space on the final page
                    remainingHeight = a4Height - contentOnFinalPage;
                }

                // Safety margin to prevent spillover to a new page due to slight calculation errors
                // or browser rendering differences.
                const safetyMargin = 50;
                remainingHeight -= safetyMargin;

                const rowsToAdd = Math.floor(remainingHeight / rowHeight);

                if (rowsToAdd > 0) {
                    for (let i = 0; i < rowsToAdd; i++) {
                        const newRow = tableBody.insertRow();
                        for (let j = 0; j < 6; j++) {
                            const newCell = newRow.insertCell();
                            newCell.innerHTML = '&nbsp;';
                        }
                    }
                }

                window.print();
            }, 100); // 100ms delay
        }
    </script>
</body>
</html>
