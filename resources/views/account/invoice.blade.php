<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice - {{ $invoiceNumber }} | {{ $company['name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --slate-50: #f8fafc;
            --emerald: #059669;
            --amber: #d97706;
            --rose: #e11d48;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            color: var(--slate-900);
            line-height: 1.5;
            padding: 2rem 1rem;
        }

        .invoice-wrapper {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
            border: 1px solid var(--slate-200);
            overflow: hidden;
        }

        .invoice-actions {
            max-width: 800px;
            margin: 0 auto 1.25rem auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 700;
            border-radius: 0.75rem;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
            border: none;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: #ffffff;
            color: var(--slate-700);
            border: 1px solid var(--slate-200);
        }

        .btn-secondary:hover {
            background: var(--slate-50);
        }

        .invoice-header {
            padding: 2.5rem 2.5rem 2rem 2.5rem;
            border-bottom: 1px solid var(--slate-200);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .brand-logo {
            font-size: 1.625rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.025em;
        }

        .brand-tag {
            font-size: 0.8125rem;
            color: var(--slate-500);
            margin-top: 0.25rem;
        }

        .invoice-badge-wrap {
            text-align: right;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.875rem;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-radius: 9999px;
        }

        .badge-paid {
            background: #d1fae5;
            color: var(--emerald);
        }

        .badge-refunded {
            background: #fef3c7;
            color: var(--amber);
        }

        .badge-failed {
            background: #ffe4e6;
            color: var(--rose);
        }

        .invoice-meta {
            margin-top: 0.75rem;
            font-size: 0.8125rem;
            color: var(--slate-500);
        }

        .invoice-meta strong {
            color: var(--slate-900);
        }

        .invoice-body {
            padding: 2.5rem;
        }

        .party-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-bottom: 2.5rem;
        }

        .party-card h4 {
            font-size: 0.6875rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--slate-500);
            margin-bottom: 0.75rem;
        }

        .party-card p {
            font-size: 0.875rem;
            color: var(--slate-700);
            margin-bottom: 0.25rem;
        }

        .party-card p strong {
            color: var(--slate-900);
            font-weight: 700;
        }

        .table-wrap {
            width: 100%;
            border: 1px solid var(--slate-200);
            border-radius: 0.75rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.875rem;
        }

        th {
            background: var(--slate-50);
            padding: 0.875rem 1.25rem;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--slate-500);
            border-bottom: 1px solid var(--slate-200);
        }

        td {
            padding: 1.125rem 1.25rem;
            border-bottom: 1px solid var(--slate-200);
            color: var(--slate-700);
        }

        tr:last-child td {
            border-bottom: none;
        }

        .td-amount {
            text-align: right;
            font-weight: 700;
            color: var(--slate-900);
        }

        .totals-section {
            margin-left: auto;
            max-width: 320px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 0.875rem;
            padding: 1.25rem;
            margin-bottom: 2rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.875rem;
            color: var(--slate-500);
            margin-bottom: 0.5rem;
        }

        .total-row strong {
            color: var(--slate-900);
        }

        .total-row.grand-total {
            border-top: 1px solid var(--slate-200);
            padding-top: 0.625rem;
            margin-top: 0.625rem;
            font-size: 1.125rem;
            font-weight: 800;
            color: var(--primary);
        }

        .invoice-footer {
            padding: 1.5rem 2.5rem;
            background: var(--slate-50);
            border-top: 1px solid var(--slate-200);
            font-size: 0.75rem;
            color: var(--slate-500);
            text-align: center;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .invoice-actions {
                display: none !important;
            }
            .invoice-wrapper {
                box-shadow: none;
                border: none;
                max-width: 100%;
            }
        }

        @media (max-width: 640px) {
            .party-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .invoice-header, .invoice-body, .invoice-footer {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="invoice-actions">
        <a href="javascript:history.back()" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Print / Download PDF
        </button>
    </div>

    <div class="invoice-wrapper">
        {{-- Header --}}
        <div class="invoice-header">
            <div>
                <div class="brand-logo">{{ $company['name'] }}</div>
                <div class="brand-tag">Verified Real Estate Marketplace Platform</div>
            </div>
            <div class="invoice-badge-wrap">
                @if($payment->status === 'completed')
                    <span class="badge-status badge-paid"><i class="fas fa-check-circle"></i> Payment Completed</span>
                @elseif($payment->status === 'refunded')
                    <span class="badge-status badge-refunded"><i class="fas fa-rotate-left"></i> Refunded</span>
                @else
                    <span class="badge-status badge-failed"><i class="fas fa-clock"></i> {{ ucfirst($payment->status) }}</span>
                @endif

                <div class="invoice-meta">
                    <div><strong>Invoice No:</strong> {{ $invoiceNumber }}</div>
                    <div><strong>Date:</strong> {{ $payment->created_at->format('d M Y, h:i A') }}</div>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="invoice-body">
            {{-- Parties --}}
            <div class="party-grid">
                <div class="party-card">
                    <h4>Issued By</h4>
                    <p><strong>{{ $company['name'] }} Technologies</strong></p>
                    <p>{{ $company['address'] }}</p>
                    <p>Email: {{ $company['email'] }}</p>
                    <p>Phone: {{ $company['phone'] }}</p>
                    @if(!empty($company['gstin']))
                        <p>GSTIN: {{ $company['gstin'] }}</p>
                    @endif
                </div>

                <div class="party-card">
                    <h4>Billed To</h4>
                    <p><strong>{{ $payment->user?->name ?: 'Valued Customer' }}</strong></p>
                    <p>Email: {{ $payment->user?->email ?: 'N/A' }}</p>
                    <p>Phone: {{ $payment->user?->phone ?: 'N/A' }}</p>
                    <p>Role: {{ ucfirst($payment->user?->role ?: 'User') }}</p>
                </div>
            </div>

            {{-- Line Items --}}
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Reference / Item Details</th>
                            <th style="text-align: right;">Amount (INR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>{{ $itemTitle }}</strong>
                            </td>
                            <td>
                                {{ $itemDescription }}
                            </td>
                            <td class="td-amount">
                                ₹{{ number_format($payment->amount, 2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Summary Totals --}}
            <div class="totals-section">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <strong>₹{{ number_format($payment->amount, 2) }}</strong>
                </div>
                <div class="total-row">
                    <span>Applicable Taxes / GST:</span>
                    <strong>₹0.00 (Inclusive)</strong>
                </div>
                <div class="total-row grand-total">
                    <span>Total Paid:</span>
                    <span>₹{{ number_format($payment->amount, 2) }}</span>
                </div>
                <div style="font-size: 0.6875rem; color: var(--slate-500); margin-top: 0.5rem; text-align: right;">
                    Payment Method: <strong>{{ strtoupper($payment->gateway ?: 'ONLINE') }}</strong>
                    @if($payment->transaction_id)
                        <br>Txn ID: <strong>{{ $payment->transaction_id }}</strong>
                    @endif
                </div>
            </div>

            {{-- Terms / Note --}}
            <div style="font-size: 0.8125rem; color: var(--slate-500); border-left: 3px solid var(--primary); padding-left: 0.875rem; margin-top: 1rem;">
                This is an electronically generated digital tax invoice and acknowledgment receipt. No physical signature is required. For inquiries regarding this invoice, contact {{ $company['email'] }}.
            </div>
        </div>

        {{-- Footer --}}
        <div class="invoice-footer">
            &copy; {{ date('Y') }} {{ $company['name'] }}. All rights reserved. • Computer-generated legal receipt.
        </div>
    </div>

</body>
</html>
