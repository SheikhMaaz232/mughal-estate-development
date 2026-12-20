@extends('layouts.backend')

@section('content')
    @php
        $isUrdu = App::getLocale() === 'ur';
    @endphp
    <style>
        html {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        html::-webkit-scrollbar,
        .ledger-view *::-webkit-scrollbar {
            display: none;
        }

        .ledger-view,
        .ledger-view * {
            cursor: default !important;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        #ledgerPrintArea {
            font-size: 14px;
        }

        #ledgerPrintArea .card-body,
        #ledgerPrintArea .card-footer {
            padding: 0.65rem;
        }

        #ledgerPrintArea .table {
            margin-bottom: 0;
        }

        #ledgerPrintArea table[data-ledger-table] {
            width: 100%;
            table-layout: fixed;
            font-size: 14px;
        }

        #ledgerPrintArea table[data-ledger-table] th:nth-child(1),
        #ledgerPrintArea table[data-ledger-table] td:nth-child(1) {
            width: 10%;
        }

        #ledgerPrintArea table[data-ledger-table] th:nth-child(2),
        #ledgerPrintArea table[data-ledger-table] td:nth-child(2) {
            width: 15%;
        }

        #ledgerPrintArea table[data-ledger-table] th:nth-child(3),
        #ledgerPrintArea table[data-ledger-table] td:nth-child(3) {
            width: 39%;
            overflow-wrap: anywhere;
        }

        #ledgerPrintArea table[data-ledger-table] th:nth-child(n+4),
        #ledgerPrintArea table[data-ledger-table] td:nth-child(n+4) {
            width: 12%;
        }

        #ledgerPrintArea .table th,
        #ledgerPrintArea .table td {
            padding: 0.28rem 0.4rem;
            vertical-align: middle;
            font-size: inherit;
        }

        #ledgerPrintArea h2 {
            margin-bottom: 0.5rem;
            font-size: 18px;
        }

        #ledgerPrintArea h5 {
            margin-bottom: 0.4rem;
            font-size: 15px;
        }

        #ledgerPrintArea .mb-4 {
            margin-bottom: 0.65rem !important;
        }

        #ledgerPrintArea .mb-3 {
            margin-bottom: 0.4rem !important;
        }

        /* Fee entries styling */
        .fee-entry {
            background-color: #f8f9fa !important;
            transition: all 0.3s ease;
        }

        .fee-entry.hidden {
            display: none !important;
        }

        /* Make sure any row with hidden class is hidden */
        tr.hidden {
            display: none !important;
        }

        .fee-entry td {
            font-size: inherit;
        }

        .ledger-section-title.ledger-balance-zero {
            color: #0f5132 !important;
            background-color: #d1e7dd;
            padding: 0.35rem 0.6rem;
            border-radius: 0.25rem;
        }

        .ledger-section-title.ledger-balance-nonzero {
            color: #842029 !important;
            background-color: #f8d7da;
            padding: 0.35rem 0.6rem;
            border-radius: 0.25rem;
        }

        .ledger-closing.ledger-balance-zero {
            color: #0f5132 !important;
            background-color: #d1e7dd !important;
        }

        .ledger-closing.ledger-balance-nonzero {
            color: #842029 !important;
            background-color: #f8d7da !important;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 5mm 7mm 12mm;
            }

            /* Hide unnecessary elements */
            aside,
            nav,
            .bg-body-light,
            .alert,
            #printLedgerBtn,
            #toggleFeesBtn {
                display: none !important;
            }

            body {
                margin: 0 !important;
                background: #fff !important;
                font-size: 12px !important;
            }

            .content,
            .container,
            .container-fluid {
                width: 100% !important;
                max-width: 100% !important;
            }

            .content {
                margin-top: 0 !important;
                padding-top: 0 !important;
            }

            #ledgerPrintArea {
                margin-top: 0 !important;
            }

            /* Bootstrap grid fix */
            .row {
                display: flex !important;
                flex-wrap: nowrap !important;
            }

            .col-md-8 {
                flex: 0 0 66.666667% !important;
                max-width: 66.666667% !important;
            }

            .col-md-4 {
                flex: 0 0 33.333333% !important;
                max-width: 33.333333% !important;
            }

            img {
                max-width: 100% !important;
                height: auto !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            #ledgerPrintArea table[data-ledger-table] {
                table-layout: fixed !important;
                font-size: 9.5px !important;
            }

            #ledgerPrintArea table[data-ledger-table] thead,
            #ledgerPrintArea table[data-ledger-table] thead th {
                border-top: 1.5px solid #000 !important;
            }

            th,
            td {
                border: 1px solid #000 !important;
                padding: 3px 5px !important;
                font-size: inherit !important;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-row-group;
            }

            #ledgerPrintArea table[data-ledger-table] tfoot tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            tr,
            th,
            td {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            #ledgerPrintArea,
            #ledgerPrintArea .card,
            #ledgerPrintArea .card-body,
            #ledgerPrintArea .card-footer {
                width: 100% !important;
                border: 0 !important;
                box-shadow: none !important;
            }

            #ledgerPrintArea .party-info-section,
            #ledgerPrintArea .card.mb-3 {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            #ledgerPrintArea .ledger-section-title {
                page-break-after: avoid;
                break-after: avoid;
            }

            #ledgerPrintArea img {
                width: 110px !important;
                height: 110px !important;
            }

            #ledgerPrintArea h2 {
                font-size: 15px !important;
            }

            #ledgerPrintArea h5 {
                font-size: 11px !important;
            }

            /* Keep border for ledger tables */
            .card {
                border: 1px solid #000 !important;
                box-shadow: none !important;
            }

            /* ✅ Remove border only for Party Info section */
            .party-info-section {
                border: none !important;
                box-shadow: none !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>

    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2">
                <div class="flex-grow-1">
                    <h2 class="fs-base lh-base fw-medium text-muted mb-0">
                        {{ __('messages.party_ledger') }}
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <div class="content ledger-view"
        @if ($isUrdu) dir="rtl" style="text-align:right; font-family:'Noto Nastaliq Urdu', serif;" @endif>

        {{-- ✅ Alerts --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ✅ Ledger --}}
        @if ($ledgers->isNotEmpty())
            <div class="d-flex justify-content-{{ $isUrdu ? 'start' : 'end' }} gap-2 mt-4">
                <button class="btn btn-info" id="toggleFeesBtn">
                    <i class="fa fa-eye"></i> {{ __('messages.hide_fees') ?? 'Hide Fees' }}
                </button>
                <button class="btn btn-success" id="printLedgerBtn">
                    <i class="fa fa-print"></i> {{ __('messages.print_ledger') }}
                </button>
            </div>

            <div id="ledgerPrintArea" class="card mt-3">
                {{-- ✅ Party Info Section --}}
                <div class="card-body">
                    @if (isset($selectedParty))
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    {{-- Left Side: Party Info --}}
                                    <div class="col-md-8 col-sm-12">
                                        <h2 class="fw-bold text-primary mb-3">
                                            {{ $isUrdu ? $selectedParty->name_ur ?? $selectedParty->name_en : $selectedParty->name_en ?? $selectedParty->name_ur }}
                                        </h2>

                                        <table class="table table-sm table-borderless mb-0"
                                            @if ($isUrdu) dir="rtl" style="text-align:right; font-family:'Noto Nastaliq Urdu', serif;" @endif>
                                            <tbody>
                                                <tr>
                                                    <th>{{ __('messages.father_name') }}:</th>
                                                    <td>{{ $isUrdu ? $selectedParty->father_name_ur ?? $selectedParty->father_name_en : $selectedParty->father_name_en ?? $selectedParty->father_name_ur }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 160px;">{{ __('messages.cnic_no') }}:</th>
                                                    <td>{{ $selectedParty->cnic_no ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('messages.contact_no') }}:</th>
                                                    <td>{{ $selectedParty->contact_number_1 ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('messages.whatsapp_no') }}:</th>
                                                    <td>{{ $selectedParty->whatsApp_no ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('messages.address') }}:</th>
                                                    <td>{{ $isUrdu ? $selectedParty->home_address_ur ?? $selectedParty->home_address_en : $selectedParty->home_address_en ?? $selectedParty->home_address_ur }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- Right Side: Party Image --}}
                                    <div class="col-md-4 col-sm-12 text-center">
                                        @php
                                            $imgPath = $selectedParty->profile_image
                                                ? asset('storage/' . $selectedParty->profile_image)
                                                : asset('images/no_image.png');
                                        @endphp
                                        <img src="{{ $imgPath }}" alt="Party Image" class="img-thumbnail"
                                            style="width:200px; height:200px; object-fit:cover;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Ledgers Section --}}
                <div class="card-body">
                    @foreach ($ledgers as $ledger)
                        @php
                            $isZeroBalance = round((float) ($ledger['closing_balance'] ?? 0), 2) == 0;
                            $balanceClass = $isZeroBalance ? 'ledger-balance-zero' : 'ledger-balance-nonzero';
                        @endphp
                        <div class="mb-4">
                            <h5 class="fw-bold ledger-section-title {{ $balanceClass }}">
                                {{ $isUrdu ? $ledger['account_name_ur'] ?? $ledger['account_name_en'] : $ledger['account_name_en'] }}
                                @if (!empty($ledger['party_name']))
                                    <small class="text-muted">
                                        ({{ $isUrdu ? $ledger['party_name_ur'] ?? $ledger['party_name'] : $ledger['party_name'] }})
                                    </small>
                                @endif
                            </h5>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm align-middle" data-ledger-table>
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('messages.Date') }}</th>
                                            <th>{{ __('messages.document_number') }}</th>
                                            <th>{{ __('messages.description') }}</th>
                                            <th class="text-end">{{ __('messages.debit') }}</th>
                                            <th class="text-end">{{ __('messages.credit') }}</th>
                                            <th class="text-end">{{ __('messages.balance') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($ledger['entries'] as $entry)
                                            @php
                                                // Check if this is a fee entry using database field
                                                $isFeeEntry = $entry['is_fee_entry'] ?? 0 ? true : false;
                                            @endphp
                                            {{-- <tr class="{{ $isFeeEntry ? 'fee-entry bg-light' : '' }}"
                                                data-is-fee="{{ $isFeeEntry ? 'true' : 'false' }}"> --}}
                                            <tr class="{{ $isFeeEntry ? 'fee-entry bg-light' : '' }}"
                                                data-is-fee="{{ $isFeeEntry ? 'true' : 'false' }}"
                                                data-is-opening="{{ !empty($entry['is_opening_balance']) ? 'true' : 'false' }}"
                                                data-original-balance="{{ $entry['balance'] }}"
                                                data-transaction-type="{{ $entry['transaction_type'] ?? '' }}"
                                                data-debit="{{ $entry['debit'] }}" data-credit="{{ $entry['credit'] }}">
                                                <td>{{ \Carbon\Carbon::parse($entry['date'])->format('d-m-Y') }}</td>
                                                <td>{{ $entry['document_number'] }}</td>
                                                <td>{{ $isUrdu ? $entry['description_ur'] ?? $entry['description_en'] : $entry['description_en'] }}
                                                </td>
                                                <td class="text-end">{{ number_format($entry['debit'], 2) }}</td>
                                                <td class="text-end">{{ number_format($entry['credit'], 2) }}</td>
                                                <td class="text-end fw-semibold">{{ number_format($entry['balance'], 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    {{-- <tfoot class="table-light">
                                        <tr>
                                            <th colspan="5" class="text-end">{{ __('messages.closing_balance') }}</th>
                                            <th class="text-end text-primary fw-bold">
                                                {{ number_format($ledger['closing_balance'], 2) }}</th>
                                        </tr>
                                    </tfoot> --}}
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="5" class="text-end">
                                                {{ __('messages.closing_balance') }}
                                            </th>
                                            <th class="text-end fw-bold ledger-closing {{ $balanceClass }}"
                                                data-original="{{ $ledger['closing_balance'] }}">
                                                {{ number_format($ledger['closing_balance'], 2) }}
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ✅ Ledger-wise + Overall Summary --}}
                @php
                    $overallDebit = 0;
                    $overallCredit = 0;
                    $overallClosing = 0;
                @endphp
                <div class="card-footer">
                    <h5 class="fw-bold mb-3">{{ __('messages.ledger_summary') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('messages.account_name') }}</th>
                                    <th class="text-end">{{ __('messages.total_debit') }}</th>
                                    <th class="text-end">{{ __('messages.total_credit') }}</th>
                                    <th class="text-end">{{ __('messages.closing_balance') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ledgers as $ledger)
                                    @php
                                        $ledgerDebit = collect($ledger['entries'])->sum('debit');
                                        $ledgerCredit = collect($ledger['entries'])->sum('credit');
                                        $ledgerClosing = $ledger['closing_balance'];
                                        $overallDebit += $ledgerDebit;
                                        $overallCredit += $ledgerCredit;
                                        $overallClosing += $ledgerClosing;
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $isUrdu ? $ledger['account_name_ur'] ?? $ledger['account_name_en'] : $ledger['account_name_en'] ?? $ledger['account_name_ur'] }}
                                        </td>
                                        <td class="text-end">{{ number_format($ledgerDebit, 2) }}</td>
                                        <td class="text-end">{{ number_format($ledgerCredit, 2) }}</td>
                                        <td class="text-end fw-semibold text-primary">
                                            {{ number_format($ledgerClosing, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="table-light fw-bold">
                                    <td class="text-end">{{ __('messages.overall_total') }}</td>
                                    <td class="text-end text-success">{{ number_format($overallDebit, 2) }}</td>
                                    <td class="text-end text-danger">{{ number_format($overallCredit, 2) }}</td>
                                    <td class="text-end text-primary">{{ number_format($overallClosing, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        @if (isset($request) && !$ledgers->count() && request()->hasAny(['party_id', 'detail_account_id']))
            <div class="alert alert-info mt-4">
                {{ __('messages.no_ledger_records_found') }}
            </div>
        @endif
    </div>

    {{-- Scripts --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Store original balances on page load
            storeOriginalBalances();

            // Print button
            document.getElementById('printLedgerBtn')
                ?.addEventListener('click', function() {
                    window.print();
                });

            window.addEventListener('beforeprint', function() {
                if (typeof window.recalculateLedgerTotals === 'function') {
                    window.recalculateLedgerTotals();
                }
            });

            // Toggle fees button
            const toggleBtn = document.getElementById('toggleFeesBtn');
            let feesHidden = false;

            // Store original balances on load
            function storeOriginalBalances() {
                document.querySelectorAll('.card-body .table tbody tr').forEach(row => {
                    const cells = row.querySelectorAll('td');
                    if (cells.length >= 6) {
                        const originalBalance = cells[5].textContent.trim().replace(/,/g, '');
                        row.setAttribute('data-original-balance', originalBalance);
                    }
                });
            }

            if (toggleBtn) {
                function getLedgerEntries() {
                    return document.querySelectorAll('#ledgerPrintArea tr[data-transaction-type]');
                }

                toggleBtn.addEventListener('click', function() {
                    feesHidden = !feesHidden;
                    const ledgerEntries = getLedgerEntries();

                    ledgerEntries.forEach(entry => {
                        const transactionType = (entry.dataset.transactionType || '').trim().toLowerCase();
                        const shouldHide = transactionType !== '' && transactionType !== 'booking_payment';

                        if (feesHidden) {
                            entry.classList.toggle('hidden', shouldHide);
                        } else {
                            entry.classList.remove('hidden');
                        }
                    });

                    // Recalculate totals based on visible entries
                    recalculateTotals();

                    // Update button text and icon
                    if (feesHidden) {
                        toggleBtn.innerHTML =
                            '<i class="fa fa-eye-slash"></i> {{ __('messages.show_fees') ?? 'Show Fees' }}';
                        toggleBtn.classList.remove('btn-info');
                        toggleBtn.classList.add('btn-warning');
                    } else {
                        toggleBtn.innerHTML =
                            '<i class="fa fa-eye"></i> {{ __('messages.hide_fees') ?? 'Hide Fees' }}';
                        toggleBtn.classList.remove('btn-warning');
                        toggleBtn.classList.add('btn-info');
                    }

                    // Save state to localStorage (session-based)
                    localStorage.setItem('ledger_fees_hidden', feesHidden);
                    console.log('Ledger state saved to localStorage');
                });

                // Restore state from localStorage
                const savedState = localStorage.getItem('ledger_fees_hidden');
                if (savedState === 'true') {
                    getLedgerEntries().forEach(entry => {
                        const transactionType = (entry.dataset.transactionType || '').trim().toLowerCase();
                        const shouldHide = transactionType !== '' && transactionType !== 'booking_payment';
                        entry.classList.toggle('hidden', shouldHide);
                    });
                    feesHidden = true;
                    toggleBtn.innerHTML =
                        '<i class="fa fa-eye-slash"></i> {{ __('messages.show_fees') ?? 'Show Fees' }}';
                    toggleBtn.classList.remove('btn-info');
                    toggleBtn.classList.add('btn-warning');

                    // Recalculate totals based on hidden fees
                    recalculateTotals();
                }

                // Recalculate totals based on visible entries


                function recalculateTotals() {

                    let overallDebit = 0;
                    let overallCredit = 0;
                    let overallBalance = 0;

                    document.querySelectorAll('#ledgerPrintArea table[data-ledger-table]').forEach((table, ledgerIndex) => {

                        const rows = table.querySelectorAll('tbody tr');

                        let ledgerDebit = 0;
                        let ledgerCredit = 0;
                        let openingBalance = 0;
                        let balance = 0;
                        let hasLedgerRows = false;

                        rows.forEach(row => {
                            if (row.classList.contains('hidden')) {
                                return;
                            }

                            if (row.dataset.isOpening === 'true') {
                                openingBalance = parseFloat(row.dataset.originalBalance || 0);
                                balance = openingBalance;
                                row.cells[5].textContent = balance.toLocaleString('en-US', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                                return;
                            }

                            hasLedgerRows = true;
                            const debit = parseFloat(row.dataset.debit || 0);
                            const credit = parseFloat(row.dataset.credit || 0);

                            ledgerDebit += debit;
                            ledgerCredit += credit;

                            balance += debit - credit;
                            row.cells[5].textContent = balance.toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        });

                        const closingCell = table.querySelector('.ledger-closing');

                        if (closingCell) {
                            if (!hasLedgerRows && openingBalance == 0) {
                                balance = 0;
                            }

                            closingCell.textContent =
                                balance.toLocaleString('en-US', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });

                            closingCell.classList.remove('ledger-balance-zero', 'ledger-balance-nonzero');
                            closingCell.classList.add(Math.abs(balance) < 0.005
                                ? 'ledger-balance-zero'
                                : 'ledger-balance-nonzero');
                        }

                        if (!table.querySelector('.ledger-closing')) {
                            return;
                        }

                        overallDebit += ledgerDebit;
                        overallCredit += ledgerCredit;
                        overallBalance += balance;

                        const summaryRows =
                            document.querySelectorAll('.card-footer tbody tr:not(.table-light)');

                        if (summaryRows[ledgerIndex]) {

                            const cells = summaryRows[ledgerIndex].querySelectorAll('td');

                            cells[1].textContent = ledgerDebit.toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });

                            cells[2].textContent = ledgerCredit.toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });

                            cells[3].textContent = balance.toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    });

                    const overallRow =
                        document.querySelector('.card-footer tbody tr.table-light');

                    if (overallRow) {

                        const cells = overallRow.querySelectorAll('td');

                        cells[1].textContent = overallDebit.toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                        cells[2].textContent = overallCredit.toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                        cells[3].textContent = overallBalance.toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    }

                    document.querySelectorAll('#ledgerPrintArea table[data-ledger-table]').forEach(table => {
                        const closingCell = table.querySelector('.ledger-closing');
                        if (!closingCell) {
                            return;
                        }

                        const balance = parseFloat(closingCell.textContent.replace(/,/g, '') || 0);
                        const sectionTitle = table.closest('.mb-4')?.querySelector('.ledger-section-title');
                        if (sectionTitle) {
                            sectionTitle.classList.remove('ledger-balance-zero', 'ledger-balance-nonzero');
                            sectionTitle.classList.add(Math.abs(balance) < 0.005
                                ? 'ledger-balance-zero'
                                : 'ledger-balance-nonzero');
                        }
                    });
                }

                window.recalculateLedgerTotals = recalculateTotals;
            }
        });
    </script>
@endsection
