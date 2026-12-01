@extends('layouts.backend')

@section('content')
    <style>
        .purchase-order-invoice {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #dfe3e8;
        }

        .invoice-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            border-bottom: 1px solid #dfe3e8;
        }

        .invoice-document {
            padding: 32px;
        }

        .invoice-heading {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 28px;
        }

        .invoice-heading h2 {
            margin: 0 0 4px;
            font-size: 26px;
            font-weight: 700;
        }

        .invoice-number {
            text-align: right;
        }

        .invoice-number strong {
            display: block;
            font-size: 18px;
        }

        .invoice-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .invoice-party {
            min-height: 115px;
            border: 1px solid #dfe3e8;
            border-radius: 4px;
            padding: 16px;
        }

        .invoice-party h6 {
            margin-bottom: 10px;
            color: #6c757d;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .invoice-party p {
            margin-bottom: 4px;
        }

        .invoice-table {
            width: 100%;
            margin-bottom: 24px;
        }

        .invoice-table th,
        .invoice-table td {
            border: 1px solid #dfe3e8;
            padding: 10px 12px;
            vertical-align: middle;
        }

        .invoice-table thead th {
            background: #f4f6f8;
            font-size: 12px;
            white-space: nowrap;
        }

        .invoice-table .text-end {
            text-align: right;
        }

        .invoice-summary {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
            margin-top: 8px;
        }

        .invoice-remarks {
            border: 1px solid #dfe3e8;
            border-radius: 4px;
            padding: 14px;
            min-height: 100px;
        }

        .totals-table {
            width: 100%;
        }

        .totals-table td {
            padding: 7px 10px;
            border-bottom: 1px solid #e7eaee;
        }

        .totals-table td:last-child {
            text-align: right;
            white-space: nowrap;
        }

        .totals-table tr:last-child td {
            border-bottom: 0;
            border-top: 2px solid #333;
            font-size: 16px;
            font-weight: 700;
        }

        .invoice-footer {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 54px;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #333;
            padding-top: 7px;
            margin: 0 12px;
            font-size: 12px;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            .invoice-toolbar,
            #page-header,
            #page-container > header,
            #side-overlay,
            #sidebar,
            .no-print {
                display: none !important;
            }

            html,
            body {
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            #page-container,
            #main-container,
            #main,
            .content {
                margin: 0 !important;
                padding: 0 !important;
            }

            .purchase-order-invoice {
                max-width: none;
            }
        }

        @media (max-width: 767px) {

            .invoice-heading,
            .invoice-meta,
            .invoice-summary {
                grid-template-columns: 1fr;
            }

            .invoice-heading {
                display: grid;
            }

            .invoice-number {
                text-align: left;
            }

            .invoice-summary {
                display: grid;
            }

            .invoice-table {
                min-width: 720px;
            }

            .table-scroll {
                overflow-x: auto;
            }
        }
    </style>

    @php
        $locale = App::getLocale();
        $calculatedGross = $purchaseOrderDetails->sum('amount');
        $grossTotal = (float) ($purchaseOrder->gross_total ?? $calculatedGross);
        $taxAmount = (float) ($purchaseOrder->tax_amount ?? 0);
        $shippingAmount = (float) ($purchaseOrder->shipping_amount ?? 0);
        $otherAmount = (float) ($purchaseOrder->other_amount ?? 0);
        $totalAmount = (float) ($purchaseOrder->total_amount ?? $grossTotal + $taxAmount + $shippingAmount + $otherAmount);
    @endphp

    <div class="block block-rounded no-print">
        <div class="block-header block-header-default">
            <h3 class="block-title text-primary">
                <i class="fa fa-building me-1"></i>@lang('messages.purchase-order')
            </h3>
            <div class="block-options">
                <a href="{{ route('purchase-order.edit', $purchaseOrder->id) }}" class="btn btn-sm btn-alt-primary">
                    <i class="fa fa-edit me-1"></i>@lang('messages.edit-purchase-order')
                </a>
            </div>
        </div>
    </div>

    <div class="purchase-order-invoice">
        <div class="invoice-toolbar no-print">
            <strong>@lang('messages.purchase-order')</strong>
            <div>
                <button type="button" class="btn btn-sm btn-primary" onclick="window.print()">
                    <i class="fa fa-print me-1"></i>@lang('messages.print')
                </button>
                <a href="{{ route('purchase-order.index') }}" class="btn btn-sm btn-alt-secondary">
                    <i class="fa fa-arrow-left me-1"></i>@lang('messages.back')
                </a>
            </div>
        </div>

        <div class="invoice-document">
            <div class="invoice-heading">
                {{-- <div>
                    <h2>{{ config('app.name') }}</h2>
                    <div class="text-muted">@lang('messages.purchase-order')</div>
                </div> --}}
                <div class="invoice-number">
                    <strong >@lang('messages.purchase_order_no'){{ $purchaseOrder->id }}</strong>
                    <div>{{ optional($purchaseOrder->date)->locale(app()->getLocale() == 'ur' ? 'ur' : 'en')->translatedFormat('d M Y') }}</div>
                </div>
            </div>

            <div class="invoice-meta">
                <div class="invoice-party">
                    <h6>@lang('messages.party')</h6>
                    <p><strong>{{ $locale === 'ur' ? $purchaseOrder->party?->name_ur ?? '-' : $purchaseOrder->party?->name_en ?? '-' }}</strong>
                    </p>
                    @if (!empty($purchaseOrder->party?->cnic_no))
                        <p>{{ $purchaseOrder->party->cnic_no }}</p>
                    @endif
                    @if (!empty($purchaseOrder->party?->contact_number_1))
                        <p>{{ $purchaseOrder->party->contact_number_1 }}</p>
                    @endif
                </div>
                <div class="invoice-party">
                    <h6>@lang('messages.detail_account')</h6>
                    <p><strong>{{ $locale === 'ur' ? $purchaseOrder->detailAccount?->name_ur ?? '-' : $purchaseOrder->detailAccount?->name_en ?? '-' }}</strong>
                    </p>
                    @if (!empty($purchaseOrder->project))
                        <p>@lang('messages.projects'):
                            {{ $locale === 'ur' ? $purchaseOrder->project->name_ur ?? '-' : $purchaseOrder->project->name_en ?? '-' }}
                        </p>
                    @endif
                    @if (!empty($purchaseOrder->contact_person))
                        <p>@lang('messages.contact_person'): {{ $purchaseOrder->contact_person }}</p>
                    @endif
                </div>
            </div>

            <div class="table-scroll">
                <table class="table invoice-table">
                    <thead>
                        <tr>
                            <th style="width: 55px;">#</th>
                            <th>@lang('messages.items')</th>
                            <th style="width: 100px;">@lang('messages.unit')</th>
                            <th class="text-end" style="width: 100px;">@lang('messages.quantity')</th>
                            <th class="text-end" style="width: 120px;">@lang('messages.price')</th>
                            <th class="text-end" style="width: 130px;">@lang('messages.amount')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($purchaseOrderDetails as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    {{ $locale === 'ur' ? $detail->product->name_ur ?? '-' : $detail->product->name_en ?? '-' }}
                                    @if (!empty($detail->detail_remarks))
                                        <div class="text-muted small">{{ $detail->detail_remarks }}</div>
                                    @endif
                                </td>
                                <td>{{ $locale === 'ur' ? $detail->product->measurementUnit->name_ur ?? '-' : $detail->product->measurementUnit->name_en ?? '-' }}
                                </td>
                                <td class="text-end">{{ number_format((float) $detail->quantity, 2) }}</td>
                                <td class="text-end">{{ number_format((float) $detail->price, 2) }}</td>
                                <td class="text-end">{{ number_format((float) $detail->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">@lang('messages.no_available')</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="invoice-summary">
                <div class="invoice-remarks">
                    <strong>@lang('messages.remarks')</strong>
                    <div class="mt-2">{{ $purchaseOrder->remarks ?: '-' }}</div>
                </div>
                <table class="totals-table">
                    <tr>
                        <td>@lang('messages.gross_amount')</td>
                        <td>{{ number_format($grossTotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td>@lang('messages.tax_amount')</td>
                        <td>{{ number_format($taxAmount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>@lang('messages.shipping_amount')</td>
                        <td>{{ number_format($shippingAmount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>@lang('messages.other_amount')</td>
                        <td>{{ number_format($otherAmount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>@lang('messages.net_amount')</td>
                        <td>{{ number_format($totalAmount, 2) }}</td>
                    </tr>
                </table>
            </div>

            <div class="invoice-footer">
                <div class="signature-line">@lang('messages.prepared_by')</div>
                <div class="signature-line">@lang('messages.checked_by')</div>
                <div class="signature-line">@lang('messages.approved_by')</div>
            </div>
        </div>
    </div>
@endsection
