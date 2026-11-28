<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customs Clearance Checklist - {{ $shipment->reference }}</title>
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
            Customs Clearance & Compliance Checklist &bull; <span class="font-mono text-blue-600">{{ $shipment->reference }}</span>
        </div>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-bold hover:bg-blue-700">
            🖨️ Print Checklist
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
                <h1 class="text-2xl font-black uppercase tracking-wider text-gray-900">CUSTOMS COMPLIANCE CHECKLIST</h1>
                <p class="text-xs text-gray-500 font-mono mt-0.5">Indonesian Export & Destination Country Clearance Protocol</p>
                <div class="mt-2 text-xs">
                    <span class="font-bold text-gray-700">Target Jurisdiction:</span>
                    <span class="text-blue-900 font-bold font-mono">{{ $customsConfig['name'] }}</span>
                </div>
            </div>
            <div class="p-3 border border-gray-300 rounded-lg bg-blue-50 text-xs font-mono space-y-1">
                <div><b>Average Duty:</b> {{ $customsConfig['average_duty'] }}</div>
                <div><b>Local VAT/Tax:</b> {{ $customsConfig['vat'] }}</div>
                <div><b>Currency:</b> {{ $customsConfig['currency'] }}</div>
            </div>
        </div>

        <!-- Shipment Overview -->
        <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
            <div>
                <span class="text-[10px] text-gray-500 uppercase block font-mono">Reference</span>
                <span class="font-bold font-mono text-blue-800">{{ $shipment->reference }}</span>
            </div>
            <div>
                <span class="text-[10px] text-gray-500 uppercase block font-mono">Commodity</span>
                <span class="font-bold text-gray-800 truncate block">{{ $shipment->cargo_type }}</span>
            </div>
            <div>
                <span class="text-[10px] text-gray-500 uppercase block font-mono">Origin Port (PEB)</span>
                <span class="font-bold text-gray-800">{{ $shipment->origin?->name }}</span>
            </div>
            <div>
                <span class="text-[10px] text-gray-500 uppercase block font-mono">Destination Port</span>
                <span class="font-bold text-gray-800">{{ $shipment->destination?->name }}</span>
            </div>
        </div>

        <!-- Mandatory Clearance Checkpoints -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold font-mono uppercase text-gray-900 border-b border-gray-200 pb-1">
                Mandatory Regulatory & Verification Items ({{ $regionKey }} Trade Area)
            </h3>

            <div class="space-y-2.5">
                @foreach($customsConfig['checklist'] as $idx => $item)
                <div class="flex items-start gap-3 p-3 rounded-lg border border-gray-200 bg-white">
                    <div class="w-5 h-5 rounded border-2 border-emerald-600 bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xs mt-0.5 shrink-0">
                        ✓
                    </div>
                    <div>
                        <div class="text-xs font-bold text-gray-900">{{ $item }}</div>
                        <div class="text-[11px] text-gray-500 mt-0.5">
                            Verified and confirmed against INAPORTNET / Indonesian Customs National Logistics Ecosystem (NLE).
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Special Notes -->
        <div class="p-4 rounded-lg bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1">
            <div class="font-bold font-mono uppercase">Jurisdiction Advisory & Risk Note:</div>
            <p>{{ $customsConfig['special_notes'] }}</p>
        </div>

        <div class="flex justify-between items-center pt-6 border-t border-gray-200 text-xs">
            <div class="text-[10px] text-red-600 font-mono font-bold">
                [SIMULASI EDUKASI - BUKAN DOKUMEN HUKUM RESMI]
            </div>
            <div class="font-mono text-gray-500">
                Audited by CargoTrace Compliance Service &bull; {{ date('d F Y') }}
            </div>
        </div>

    </div>
</body>
</html>
