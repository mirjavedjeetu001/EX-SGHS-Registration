@extends('Home.app')
@section('title')
    EX-SGHS Registration System
@endsection

@push('header')
    <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
@endpush

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="relative overflow-hidden bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600 text-white">
    {{-- Decorative background circles --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 -left-20 w-80 h-80 bg-blue-400/10 rounded-full blur-2xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="grid lg:grid-cols-2 gap-10 items-center">

            {{-- Left: Text --}}
            <div class="text-center lg:text-left">
                <span class="inline-flex items-center gap-2 bg-white/10 border border-white/20 rounded-full px-4 py-1.5 text-sm font-medium mb-6 backdrop-blur-sm">
                    <svg class="w-4 h-4 text-yellow-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.38 2.455a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.38-2.454a1 1 0 00-1.175 0l-3.38 2.454c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                    Alumni Registration Portal
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight mb-4">
                    Welcome to <span class="text-yellow-300">EX-SGHS</span>
                </h1>
                <p class="text-lg sm:text-xl text-blue-100 mb-3">
                    Ex-Students' Association of <strong class="text-white">Satkhira Govt. High School</strong>
                </p>
                <p class="text-blue-200 text-base mb-8 max-w-lg mx-auto lg:mx-0">
                    Join our prestigious alumni network. Membership Registration is now open for all batches (1962–{{ date('Y') }}).
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="{{ route('data_entry') }}" class="btn-primary btn-lg inline-flex items-center justify-center gap-2 shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        Member Registration
                    </a>
                    <a href="{{ route('events') }}" class="inline-flex items-center justify-center gap-2 bg-white/10 border border-white/30 hover:bg-white/20 transition-colors text-white font-semibold py-3 px-6 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        View Events
                    </a>
                    <a href="{{ route('donation_form') }}" class="inline-flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 transition-colors text-white font-semibold py-3 px-6 rounded-xl shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        Donate Now
                    </a>
                </div>
            </div>

            {{-- Right: Stats Card --}}
            <div class="flex justify-center lg:justify-end">
                <div class="bg-white/10 border border-white/20 backdrop-blur-md rounded-2xl p-6 w-full max-w-sm shadow-2xl"
                     x-data="{
                         totalMembers: 0,
                         totalEvents: 0,
                         totalDonations: 0,
                         animate(target, endVal, duration) {
                             let start = null;
                             const step = (ts) => {
                                 if (!start) start = ts;
                                 const progress = Math.min((ts - start) / duration, 1);
                                 this[target] = Math.floor(progress * endVal);
                                 if (progress < 1) requestAnimationFrame(step);
                             };
                             requestAnimationFrame(step);
                         }
                     }"
                     x-init="
                         animate('totalMembers', {{ $totalMembers ?? 0 }}, 1800);
                         animate('totalEvents', {{ $totalEvents ?? 0 }}, 1800);
                         animate('totalDonations', {{ $totalDonations ?? 0 }}, 1800);
                     ">
                    <p class="text-sm font-semibold text-blue-200 uppercase tracking-wider mb-5 text-center">Live Statistics</p>
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 bg-white/10 rounded-xl p-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <div class="text-2xl font-extrabold text-white" x-text="totalMembers.toLocaleString()">0</div>
                                <div class="text-blue-200 text-sm">Total Members</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 bg-white/10 rounded-xl p-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <div class="text-2xl font-extrabold text-white" x-text="totalEvents.toLocaleString()">0</div>
                                <div class="text-blue-200 text-sm">Total Events</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 bg-white/10 rounded-xl p-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-yellow-500 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </div>
                            <div>
                                <div class="text-2xl font-extrabold text-white" x-text="totalDonations.toLocaleString()">0</div>
                                <div class="text-blue-200 text-sm">Donations</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== BATCHWISE CHART ===== --}}
<section class="py-12 bg-white" x-data="batchChart()" x-init="init()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="card overflow-hidden">
            <div class="card-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="page-title mb-1">Membership Statistics</h2>
                    <p class="page-subtitle">Registration count by batch</p>
                </div>
                <div class="flex flex-wrap gap-2 items-center">
                    <div class="flex rounded-xl border border-gray-200 overflow-hidden text-sm">
                        <button @click="setType('column')" :class="type==='column' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50'" class="px-4 py-2 font-medium transition-colors">Columns</button>
                        <button @click="setType('line')" :class="type==='line' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50'" class="px-4 py-2 font-medium transition-colors border-x border-gray-200">Line</button>
                        <button @click="setType('pie')" :class="type==='pie' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50'" class="px-4 py-2 font-medium transition-colors">Pie</button>
                    </div>
                    <select x-model="filter" @change="renderChart()" class="form-select text-sm py-2">
                        <option value="all">All Batches</option>
                        <option value="recent">Recent (2010–{{ date('Y') }})</option>
                        <option value="classic">Classic (1990–2009)</option>
                        <option value="vintage">Vintage (1962–1989)</option>
                    </select>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="p-4 sm:p-6">
                    <div id="chartContainer" style="height: 380px; width: 100%;"></div>
                </div>
                {{-- Batch breakdown grid --}}
                <div class="bg-gray-50 border-t border-gray-100 p-4 sm:p-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Batch Breakdown</h3>
                    @php $maxTotal = collect($result)->max('Total') ?: 1; @endphp
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                        @foreach ($result as $res)
                        <div class="bg-white rounded-xl p-3 text-center border border-gray-100 shadow-sm">
                            <div class="font-bold text-blue-700 text-sm">{{ $res->Batch }}</div>
                            <div class="text-gray-500 text-xs mt-0.5">{{ $res->Total }} members</div>
                            <div class="mt-2 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full" style="width: {{ min(100, ($res->Total / max($maxTotal, 1)) * 100) }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== MEMBERSHIP FEE SECTION ===== --}}
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-8">

            {{-- Fee Table --}}
            <div class="card">
                <div class="card-header">
                    <h2 class="page-title mb-1">Membership Registration Fee</h2>
                    <p class="page-subtitle">Transparent pricing for all batches</p>
                </div>
                <div class="card-body p-0">
                    <table class="table-auto">
                        <thead>
                            <tr>
                                <th>Batch Range</th>
                                <th class="text-center">Fee</th>
                                <th class="text-center">Benefits</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="font-semibold text-gray-800">1962 – {{ date('Y') }}</div>
                                    <div class="text-xs text-gray-500">All batches welcome</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge-green text-sm font-bold px-3 py-1">৳100</span>
                                </td>
                                <td class="text-center">
                                    <div class="flex flex-wrap gap-1 justify-center">
                                        <span class="badge-blue">ID Card</span>
                                        <span class="badge-purple">Digital Profile</span>
                                        <span class="badge-yellow">Events</span>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-semibold text-gray-800">Payment Gateway Charge</div>
                                    <div class="text-xs text-gray-500">Processing fee</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge-yellow text-sm font-bold px-3 py-1">2.5%</span>
                                </td>
                                <td class="text-center text-sm text-gray-500">Secure processing</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="p-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between flex-wrap gap-3">
                        <p class="text-xs text-gray-500 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Fees are non-refundable and non-transferable
                        </p>
                        <a href="{{ route('data_entry') }}" class="btn-primary btn-sm">Register Now →</a>
                    </div>
                </div>
            </div>

            {{-- Process Steps --}}
            <div class="space-y-5">
                {{-- Payment methods card --}}
                <div class="card">
                    <div class="card-body">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            Payment Methods
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <span class="badge-blue">bKash</span>
                            <span class="badge-green">Nagad</span>
                            <span class="badge-orange">Rocket</span>
                            <span class="badge-purple">VISA</span>
                            <span class="badge-gray">MasterCard</span>
                            <span class="badge-gray">AMEX</span>
                        </div>
                    </div>
                </div>

                {{-- Registration steps --}}
                <div class="card">
                    <div class="card-body">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            Registration Process
                        </h3>
                        <div class="space-y-3">
                            @foreach([
                                ['1', 'Online Registration', "Click 'Register' for instant online registration", 'bg-blue-600'],
                                ['2', 'Offline Option', 'Contact EX-SGHS office directly for help', 'bg-gray-500'],
                                ['3', 'Support', 'Contact your Batch Representative for any queries', 'bg-indigo-500'],
                            ] as [$step, $title, $desc, $color])
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-7 h-7 {{ $color }} text-white rounded-full flex items-center justify-center text-xs font-bold">{{ $step }}</div>
                                <div>
                                    <div class="font-medium text-gray-800 text-sm">{{ $title }}</div>
                                    <div class="text-gray-500 text-xs">{{ $desc }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Important note --}}
                <div class="alert-warning">
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <div>
                            <div class="font-semibold text-yellow-800 text-sm mb-0.5">Non-Refundable Policy</div>
                            <div class="text-yellow-700 text-xs">Registration fees are non-refundable and non-transferable. For support, contact your Batch Representative first.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA SECTION ===== --}}
<section class="py-16 bg-gradient-to-r from-blue-700 to-blue-900 text-white">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">Ready to Join the Alumni Network?</h2>
        <p class="text-blue-200 text-lg mb-8">Register today and become part of a growing community of <strong class="text-white">{{ $totalMembers ?? 0 }}+</strong> members.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('data_entry') }}" class="btn-primary btn-lg inline-flex items-center justify-center gap-2 bg-white !text-blue-700 hover:bg-blue-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Register Now
            </a>
            <a href="{{ route('public_br') }}" class="inline-flex items-center justify-center gap-2 border border-white/40 hover:bg-white/10 transition-colors text-white font-semibold py-3 px-6 rounded-xl">
                Find Batch Representative
            </a>
        </div>
    </div>
</section>

@endsection

@push('footer')
<script>
function batchChart() {
    return {
        type: 'column',
        filter: 'all',
        currentChart: null,
        allData: [
            @foreach ($result as $res)
            { label: "{{ $res->Batch }}", y: {{ $res->Total }}, batch: {{ $res->Batch }} },
            @endforeach
        ],
        init() { this.renderChart(); },
        setType(t) { this.type = t; this.renderChart(); },
        filteredData() {
            switch(this.filter) {
                case 'recent':  return this.allData.filter(d => d.batch >= 2010);
                case 'classic': return this.allData.filter(d => d.batch >= 1990 && d.batch < 2010);
                case 'vintage': return this.allData.filter(d => d.batch < 1990);
                default:        return this.allData;
            }
        },
        renderChart() {
            if (this.currentChart) { this.currentChart.destroy(); }
            const data = this.filteredData();
            const cfg = {
                theme: 'light2',
                backgroundColor: 'transparent',
                animationEnabled: true,
                title: { text: '' },
                axisX: { labelFontFamily: 'Inter,sans-serif', labelFontSize: 11, gridThickness: 0, labelAngle: this.type === 'column' ? -45 : 0 },
                axisY: { labelFontFamily: 'Inter,sans-serif', labelFontSize: 11, gridColor: '#f1f3f4' },
                toolTip: { cornerRadius: 4 },
                data: [{ type: this.type, color: '#3b82f6', dataPoints: data }]
            };
            if (this.type === 'pie') {
                cfg.data[0].showInLegend = true;
                cfg.data[0].legendText = '{label}';
                cfg.data[0].indexLabel = '{y}';
            }
            this.currentChart = new CanvasJS.Chart('chartContainer', cfg);
            this.currentChart.render();
        }
    };
}
</script>
@endpush
