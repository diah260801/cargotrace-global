<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $isAir ? 'Air Waybill (AWB)' : 'Multimodal Ocean Bill of Lading (B/L)' }} - {{ $shipment->reference }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6 text-gray-900 font-sans antialiased min-h-screen flex flex-col items-center">

    <div class="no-print w-full max-w-4xl mb-4 flex justify-between items-center bg-white p-4 rounded-xl shadow border border-gray-200">
        <div class="text-sm font-bold text-gray-800">
            {{ $isAir ? 'IATA Air Waybill (Non-Negotiable)' : 'Ocean Bill of Lading (Negotiable)' }} &bull; <span class="font-mono text-blue-600">{{ $shipment->reference }}</span>
        </div>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-bold hover:bg-blue-700">
            🖨️ Print Document
        </button>
    </div>

    <div class="w-full max-w-4xl bg-white p-8 md:p-12 rounded-xl shadow-lg border-2 border-gray-900 relative space-y-4">

        <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-5 rotate-[-25deg]">
            <span class="text-7xl font-extrabold uppercase text-gray-900 tracking-wider">
                SIMULASI EDUKASI &bull; BUKAN DOKUMEN HUKUM
            </span>
        </div>

        <!-- Header -->
        <div class="flex justify-between items-start border-b-2 border-gray-900 pb-3">
            <div>
                <div class="text-xl font-black uppercase tracking-wider text-blue-900">
                    {{ $shipment->carrier?->name }}
                </div>
                <div class="text-[11px] font-mono text-gray-600">
                    {{ $isAir ? 'INTERNATIONAL AIR TRANSPORT ASSOCIATION (IATA) CARGO' : 'COMBINED TRANSPORT BILL OF LADING / MULTIMODAL TRANSPORT DOCUMENT' }}
                </div>
            </div>
            <div class="text-right font-mono text-xs">
                <div class="font-bold text-sm text-gray-900">
                    {{ $isAir ? 'AWB No: 820-' . substr($shipment->reference, -8) : 'B/L No: ' . $shipment->carrier?->code . '/' . substr($shipment->reference, -6) }}
                </div>
                <div class="text-gray-500">ORIGINAL &bull; 3 COPIES ISSUED</div>
            </div>
        </div>

        <!-- 4 Grid Box for Shipper / Consignee / Notify / Carrier -->
        <div class="grid grid-cols-2 border border-gray-800 text-xs">
            <div class="p-3 border-r border-b border-gray-800">
                <span class="font-bold text-gray-500 text-[10px] uppercase font-mono block">Shipper (Exporter):</span>
                <p class="font-bold">PT Nusantara Mandiri Ekspor</p>
                <p>Tanjung Priok Logistics Center, Jakarta, INDONESIA</p>
            </div>
            <div class="p-3 border-b border-gray-800">
                <span class="font-bold text-gray-500 text-[10px] uppercase font-mono block">Consignee (to Order of):</span>
                <p class="font-bold">{{ $shipment->customer?->name }}</p>
                <p>{{ $shipment->destination?->city }}, {{ $shipment->destination?->country_name }}</p>
            </div>
            <div class="p-3 border-r border-gray-800">
                <span class="font-bold text-gray-500 text-[10px] uppercase font-mono block">Notify Party:</span>
                <p>Same as Consignee / Designated Customs Broker</p>
            </div>
            <div class="p-3">
                <span class="font-bold text-gray-500 text-[10px] uppercase font-mono block">Carrier Agent / Vessel:</span>
                <p class="font-bold">{{ $shipment->carrier?->name }} ({{ $shipment->carrier?->mode }})</p>
                <p>Voyage: {{ $isAir ? 'SKB-FLIGHT-902' : 'MV NUSANTARA V.42' }}</p>
            </div>
        </div>

        <!-- Port Details -->
        <div class="grid grid-cols-4 border-x border-b border-gray-800 text-xs p-2.5 bg-gray-50 font-mono">
            <div>
                <span class="text-[9px] text-gray-500 uppercase block">Port of Loading:</span>
                <span class="font-bold text-gray-900">{{ $shipment->origin?->name }}</span>
            </div>
            <div>
                <span class="text-[9px] text-gray-500 uppercase block">Port of Discharge:</span>
                <span class="font-bold text-gray-900">{{ $shipment->destination?->name }}</span>
            </div>
            <div>
                <span class="text-[9px] text-gray-500 uppercase block">Freight Term:</span>
                <span class="font-bold text-emerald-800">FREIGHT PREPAID</span>
            </div>
            <div>
                <span class="text-[9px] text-gray-500 uppercase block">Declared Value:</span>
                <span class="font-bold text-gray-900">AS PER INVOICE</span>
            </div>
        </div>

        <!-- Goods Table -->
        <table class="w-full text-xs text-left border border-gray-800 border-collapse">
            <thead class="bg-gray-200 font-mono text-gray-800 uppercase text-[10px]">
                <tr>
                    <th class="border border-gray-800 p-2">Container / Seal / Flight</th>
                    <th class="border border-gray-800 p-2">Kind of Packages & Description of Goods</th>
                    <th class="border border-gray-800 p-2 text-right">Gross Weight</th>
                    <th class="border border-gray-800 p-2 text-right">Measurement</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="border border-gray-800 p-3 font-mono">
                        {{ $isAir ? 'ULD PALLET PMC-82190' : 'TEMU-882910-2 / SEAL ID-991204' }}
                    </td>
                    <td class="border border-gray-800 p-3">
                        <div class="font-bold text-sm">{{ $shipment->cargo_type }}</div>
                        <div class="text-[11px] text-gray-600 mt-1">
                            Said to contain authentic Indonesian specialty export commodity. Shipped on board in apparent good order and condition.
                        </div>
                    </td>
                    <td class="border border-gray-800 p-3 text-right font-mono font-bold">{{ number_format($shipment->weight_kg) }} KGS</td>
                    <td class="border border-gray-800 p-3 text-right font-mono font-bold">{{ $shipment->volume_m3 }} CBM</td>
                </tr>
            </tbody>
        </table>

        <!-- Legal Disclaimer & Signatures -->
        <div class="border border-gray-800 p-3 text-[10px] text-gray-600 leading-normal space-y-2">
            <p>
                <b>CARRIER CLAUSE:</b> In accepting this Bill of Lading / Air Waybill, the shipper, consignee, and the owner of the goods agree to be bound by all of its stipulations, exceptions, and conditions, whether written, printed, stamped or incorporated on the front or back hereof.
            </p>
            <p class="text-red-600 font-mono font-bold">
                * DOKUMEN INI ADALAH SIMULASI AKADEMIS UNTUK UAS WEB PROGRAMMING 2 (BUKAN DOKUMEN HUKUM/COMMERCIAL ASLI).
            </p>
        </div>

        <div class="flex justify-between items-center pt-4 text-xs">
            <div class="text-gray-500 font-mono">
                Place of Issue: Jakarta, Indonesia &bull; {{ date('d F Y') }}
            </div>
            <div class="text-center font-bold">
                <div class="text-gray-900 border-b-2 border-gray-800 pb-1 w-56">
                    For the Carrier as Master / Agent
                </div>
                <div class="text-[10px] text-gray-500 mt-0.5">Signed by Authorized Maritime Dispatcher</div>
            </div>
        </div>

    </div>
</body>
</html>
