<x-app-layout>

    {{-- HEADER --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Transaksi
        </h2>
    </x-slot>

    {{-- CONTENT --}}
    <div class="py-6 min-h-screen bg-gradient-to-br from-slate-100 to-slate-300">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FORM TRANSAKSI --}}
            <div class="bg-white p-6 rounded shadow mb-6">
                <form action="{{ route('dashboard.store') }}" method="POST"
                      class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf

                    <select name="product_id" class="border p-2 rounded" required>
                        <option value="">Pilih Produk</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>

                    <select name="customer_id" class="border p-2 rounded" required>
                        <option value="">Pilih Pelanggan</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <input type="number" name="qty" min="1" required
                           placeholder="Qty"
                           class="border p-2 rounded"/>

                    <button
                        class="bg-blue-600 text-white font-semibold rounded-lg px-4 py-2 shadow hover:bg-blue-700 transition">
                        Simpan Transaksi
                    </button>

                </form>
            </div>

            {{-- BUTTON REPORT --}}
            <div class="flex flex-wrap gap-3 mb-6">
                <a href="{{ route('report.pdf') }}"
                   class="bg-red-600 text-white font-semibold px-4 py-2 rounded-lg shadow hover:bg-red-700 transition">
                    Download PDF
                </a>

                <a href="{{ route('report.excel') }}"
                   class="bg-green-600 text-white font-semibold px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                    Download Excel
                </a>
            </div>

            {{-- TABEL TRANSAKSI --}}
            <div class="bg-white p-6 rounded shadow">
                <table class="w-full border">
                    <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">Produk</th>
                        <th class="border p-2">Pelanggan</th>
                        <th class="border p-2">Qty</th>
                        <th class="border p-2">Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($sales as $s)
                        <tr>
                            <td class="border p-2">{{ $s->product->name }}</td>
                            <td class="border p-2">{{ $s->customer->name }}</td>
                            <td class="border p-2">{{ $s->qty }}</td>
                            <td class="border p-2">
                                Rp {{ number_format($s->total_price) }}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{-- CHART --}}
            @if(isset($chart) && count($chart) > 0)
                <div class="bg-white p-6 rounded shadow mt-6">
                    <canvas id="chartTransaksi"></canvas>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    new Chart(document.getElementById('chartTransaksi'), {
                        type: 'bar',
                        data: {
                            labels: {!! json_encode($chart->pluck('date')) !!},
                            datasets: [{
                                label: 'Total Penjualan',
                                data: {!! json_encode($chart->pluck('total')) !!}
                            }]
                        }
                    });
                </script>
            @endif

        </div>
    </div>

</x-app-layout>
