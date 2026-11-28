<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Export Packing List - {{ $shipment->reference }}</title>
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
            Export Packing List &bull; <span class="font-mono text-blue-600">{{ $shipment->reference }}</span>
        </div>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-bold hover:bg-blue-700">
            🖨️ Print Document
        </button>
    </div>

    <div class="w-full max-w-4xl bg-white p-8 md:p-12 rounded-xl shadow-lg border border-gray-300 relative space-y-6">

        <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-5 rotate-[-25deg]">
            <span class="text-7xl font-extrabold uppercase text-gray-900 tracking-wider">
                SIMULASI EDUKASI &bull; BUKAN DOKUMEN HUKUM
            </span>
        </div>

        <div class="flex justify-between items-start border-b-2 border-gray-900 pb-4">
            <div>
                <h1 class="text-2xl font-black uppercase tracking-wider text-gray-900">EXPORT PACKING LIST</h1>
                <p class="text-xs text-gray-500 font-mono mt-0.5">Republic of Indonesia Standard Logistics Document</p>
                <div class="mt-2 text-xs text-gray-700">
                    <p class="font-bold">PT NUSANTARA MANDIRI EKSPOR</p>
                    <p>Kawasan Berikat Nusantara, Tanjung Priok, Jakarta, INDONESIA</p>
                </div>
            </div>
            <div class="p-2 border border-gray-400 rounded bg-gray-50 text-xs font-mono">
                <div><b>Packing List No:</b> PKL/{{ date('Y') }}/{{ substr($shipment->reference, -4) }}</div>
                <div><b>Date:</b> {{ $shipment->expected_departure?->format('d F Y') }}</div>
                <div><b>Booking Ref:</b> {{ $shipment->reference }}</div>
                <div><b>Carrier:</b> {{ $shipment->carrier?->name }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 text-xs border-b border-gray-300 pb-4">
            <div>
                <span class="font-bold text-gray-500 uppercase font-mono block mb-1">Consignee:</span>
                <p class="font-bold text-gray-900">{{ $shipment->customer?->name }}</p>
                <p>{{ $shipment->destination?->city }}, {{ $shipment->destination?->country_name }}</p>
            </div>
            <div>
                <span class="font-bold text-gray-500 uppercase font-mono block mb-1">Voyage Particulars:</span>
                <p><b>Port of Loading:</b> {{ $shipment->origin?->name }}</p>
                <p><b>Port of Discharge:</b> {{ $shipment->destination?->name }}</p>
            </div>
        </div>

        <table class="w-full text-xs text-left border-collapse border border-gray-300">
            <thead class="bg-gray-100 font-mono uppercase text-gray-700">
                <tr>
                    <th class="border border-gray-300 p-2">Package Marks</th>
                    <th class="border border-gray-300 p-2">Cargo Description</th>
                    <th class="border border-gray-300 p-2 text-right">Quantity & Unit</th>
                    <th class="border border-gray-300 p-2 text-right">Net Weight (kg)</th>
                    <th class="border border-gray-300 p-2 text-right">Gross Weight (kg)</th>
                    <th class="border border-gray-300 p-2 text-right">Volume (m³)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shipment->items as $idx => $it)
                <tr>
                    <td class="border border-gray-300 p-2 font-mono text-gray-600">CT/{{ substr($shipment->reference, -4) }}/{{ $idx+1 }}</td>
                    <td class="border border-gray-300 p-2 font-medium">{{ $it->description }}</td>
                    <td class="border border-gray-300 p-2 text-right font-mono">{{ $it->quantity }} {{ $it->unit }}</td>
                    <td class="border border-gray-300 p-2 text-right font-mono">{{ number_format($shipment->weight_kg * 0.94, 1) }}</td>
                    <td class="border border-gray-300 p-2 text-right font-mono">{{ number_format($shipment->weight_kg, 1) }}</td>
                    <td class="border border-gray-300 p-2 text-right font-mono">{{ $shipment->volume_m3 }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50 font-bold font-mono">
                <tr>
                    <td colspan="3" class="border border-gray-300 p-2 text-right uppercase">TOTALS:</td>
                    <td class="border border-gray-300 p-2 text-right">{{ number_format($shipment->weight_kg * 0.94, 1) }} KG</td>
                    <td class="border border-gray-300 p-2 text-right">{{ number_format($shipment->weight_kg, 1) }} KG</td>
                    <td class="border border-gray-300 p-2 text-right">{{ $shipment->volume_m3 }} CBM</td>
                </tr>
            </tfoot>
        </table>

        <div class="flex justify-between items-end pt-8 text-xs">
            <div class="text-[10px] text-red-600 font-mono font-bold">
                [SIMULASI EDUKASI - BUKAN DOKUMEN HUKUM RESMI]
            </div>
            <div class="text-center space-y-10">
                <p class="font-mono text-gray-500">Jakarta, {{ date('d F Y') }}</p>
                <div class="border-t-2 border-gray-800 pt-1 font-bold text-gray-900 w-44">
                    Warehouse Superintending
                </div>
            </div>
        </div>
    </div>
</body>
</html>
