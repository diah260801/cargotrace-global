<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Commercial Invoice - {{ $shipment->reference }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6 text-gray-900 font-sans antialiased min-h-screen flex flex-col items-center">

    <!-- Action Bar -->
    <div class="no-print w-full max-w-4xl mb-4 flex justify-between items-center bg-white p-4 rounded-xl shadow border border-gray-200">
        <div class="text-sm font-bold text-gray-800">
            Export Commercial Document Viewer &bull; <span class="font-mono text-blue-600">{{ $shipment->reference }}</span>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-bold hover:bg-blue-700 transition">
                🖨️ Print / Save as PDF
            </button>
            <button onclick="window.close()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-xs hover:bg-gray-300 transition">
                Close
            </button>
        </div>
    </div>

    <!-- Official Document Sheet -->
    <div class="w-full max-w-4xl bg-white p-8 md:p-12 rounded-xl shadow-lg border border-gray-300 relative space-y-6">

        <!-- Simulation Watermark -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-5 rotate-[-25deg]">
            <span class="text-7xl font-extrabold uppercase text-gray-900 tracking-wider">
                SIMULASI EDUKASI &bull; BUKAN DOKUMEN HUKUM
            </span>
        </div>

        <!-- Header -->
        <div class="flex justify-between items-start border-b-2 border-gray-900 pb-4">
            <div>
                <h1 class="text-2xl font-black uppercase tracking-wider text-gray-900">COMMERCIAL INVOICE</h1>
                <p class="text-xs text-gray-500 font-mono mt-0.5">Republic of Indonesia Export Document</p>
                <div class="mt-2 text-xs text-gray-700">
                    <p class="font-bold">PT NUSANTARA MANDIRI EKSPOR</p>
                    <p>Kawasan Berikat Nusantara, Tanjung Priok</p>
                    <p>Jakarta Utara 14310, INDONESIA</p>
                    <p>NIB / Custom Reg: 9120004819283 &bull; NPWP: 01.382.910.4-002.000</p>
                </div>
            </div>

            <div class="text-right space-y-1">
                <div class="p-2 border border-gray-400 rounded bg-gray-50 inline-block text-left text-xs font-mono">
                    <div><b>Invoice No:</b> INV/{{ date('Y') }}/{{ substr($shipment->reference, -4) }}</div>
                    <div><b>Date:</b> {{ $shipment->expected_departure?->format('d F Y') }}</div>
                    <div><b>Booking Ref:</b> {{ $shipment->reference }}</div>
                    <div><b>Incoterm:</b> CIF {{ $shipment->destination?->name }}</div>
                </div>

                <!-- Simulated Dynamic SVG QR Code -->
                <div class="pt-2 flex justify-end">
                    <div class="text-center">
                        <svg class="w-20 h-20 border border-gray-300 p-1" viewBox="0 0 100 100">
                            <rect width="100" height="100" fill="#fff"/>
                            <!-- Outer Corners -->
                            <rect x="5" y="5" width="25" height="25" fill="#000"/>
                            <rect x="9" y="9" width="17" height="17" fill="#fff"/>
                            <rect x="13" y="13" width="9" height="9" fill="#000"/>

                            <rect x="70" y="5" width="25" height="25" fill="#000"/>
                            <rect x="74" y="9" width="17" height="17" fill="#fff"/>
                            <rect x="78" y="13" width="9" height="9" fill="#000"/>

                            <rect x="5" y="70" width="25" height="25" fill="#000"/>
                            <rect x="9" y="74" width="17" height="17" fill="#fff"/>
                            <rect x="13" y="78" width="9" height="9" fill="#000"/>

                            <!-- Center simulated data dots -->
                            <rect x="40" y="15" width="6" height="6" fill="#000"/>
                            <rect x="50" y="25" width="6" height="6" fill="#000"/>
                            <rect x="35" y="45" width="30" height="10" fill="#000"/>
                            <rect x="45" y="65" width="12" height="12" fill="#000"/>
                            <rect x="75" y="75" width="15" height="15" fill="#000"/>
                        </svg>
                        <span class="text-[9px] font-mono text-gray-500 block">Digital Verification</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Consignee & Shipment Details -->
        <div class="grid grid-cols-2 gap-6 text-xs border-b border-gray-300 pb-4">
            <div>
                <span class="font-bold text-gray-500 uppercase font-mono block mb-1">Consignee (Buyer):</span>
                <p class="font-bold text-gray-900">{{ $shipment->customer?->name }}</p>
                <p>{{ $shipment->customer?->company_name ?? 'Importing Commercial Consignee' }}</p>
                <p>{{ $shipment->destination?->city }}, {{ $shipment->destination?->country_name }}</p>
                <p>Contact: {{ $shipment->customer?->email }} &bull; {{ $shipment->customer?->phone }}</p>
            </div>

            <div>
                <span class="font-bold text-gray-500 uppercase font-mono block mb-1">Shipping Logistics Details:</span>
                <p><b>Port of Loading:</b> {{ $shipment->origin?->name }} ({{ $shipment->origin?->city }}, Indonesia)</p>
                <p><b>Port of Discharge:</b> {{ $shipment->destination?->name }} ({{ $shipment->destination?->city }})</p>
                <p><b>Carrier & Mode:</b> {{ $shipment->carrier?->name }} ({{ $shipment->carrier?->mode }})</p>
                <p><b>Gross Weight / Volume:</b> {{ number_format($shipment->weight_kg) }} KG / {{ $shipment->volume_m3 }} CBM</p>
            </div>
        </div>

        <!-- Line Items Table -->
        <table class="w-full text-xs text-left border-collapse border border-gray-300">
            <thead class="bg-gray-100 font-mono uppercase text-gray-700">
                <tr>
                    <th class="border border-gray-300 p-2">No</th>
                    <th class="border border-gray-300 p-2">Description of Export Goods</th>
                    <th class="border border-gray-300 p-2">HS Code</th>
                    <th class="border border-gray-300 p-2 text-right">Quantity</th>
                    <th class="border border-gray-300 p-2 text-right">Unit Price (USD)</th>
                    <th class="border border-gray-300 p-2 text-right">Total Amount (USD)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @php $grandTotal = 0; @endphp
                @foreach($shipment->items as $idx => $it)
                @php $grandTotal += $it->total_value; @endphp
                <tr>
                    <td class="border border-gray-300 p-2 font-mono">{{ $idx + 1 }}</td>
                    <td class="border border-gray-300 p-2 font-medium">
                        {{ $it->description }}
                        <div class="text-[10px] text-gray-500">Origin: Indonesia &bull; Standard Export Packaging</div>
                    </td>
                    <td class="border border-gray-300 p-2 font-mono">{{ $it->hs_code ?? '0901.11.10' }}</td>
                    <td class="border border-gray-300 p-2 text-right font-mono">{{ number_format($it->quantity) }} {{ $it->unit }}</td>
                    <td class="border border-gray-300 p-2 text-right font-mono">${{ number_format($it->unit_value, 2) }}</td>
                    <td class="border border-gray-300 p-2 text-right font-mono font-bold">${{ number_format($it->total_value, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50 font-bold font-mono">
                <tr>
                    <td colspan="5" class="border border-gray-300 p-2 text-right uppercase">Subtotal FOB Value:</td>
                    <td class="border border-gray-300 p-2 text-right">${{ number_format($grandTotal, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="5" class="border border-gray-300 p-2 text-right uppercase">Freight & Marine Insurance:</td>
                    <td class="border border-gray-300 p-2 text-right">$1,850.00</td>
                </tr>
                <tr class="bg-gray-200 text-sm">
                    <td colspan="5" class="border border-gray-300 p-2 text-right uppercase">TOTAL CIF INVOICE AMOUNT (USD):</td>
                    <td class="border border-gray-300 p-2 text-right text-blue-900">${{ number_format($grandTotal + 1850, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Signatures & Stamp -->
        <div class="flex justify-between items-end pt-8 text-xs">
            <div class="space-y-1">
                <p class="font-bold">Declaration:</p>
                <p class="text-gray-600 max-w-sm text-[11px] leading-relaxed">
                    We hereby certify that the goods mentioned above are wholly of Indonesian origin, properly packed and marked according to international maritime freight safety standards.
                </p>
                <div class="pt-2 text-[10px] text-red-600 font-mono font-bold">
                    [SIMULASI EDUKASI - BUKAN DOKUMEN HUKUM RESMI]
                </div>
            </div>

            <div class="text-center space-y-12">
                <p class="font-mono text-gray-500">Jakarta, {{ date('d F Y') }}</p>
                <div class="border-t-2 border-gray-800 pt-1 font-bold text-gray-900 w-48">
                    Capt. Hendra Wijaya
                    <span class="text-[10px] block font-normal text-gray-500">Export Director &bull; Authorized</span>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
