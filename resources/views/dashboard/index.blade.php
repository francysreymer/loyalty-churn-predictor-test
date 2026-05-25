@extends('layouts.app')

@section('title', 'Loyalty Churn Predictor')

@section('content')
    <header class="mb-8 border-b border-slate-200 pb-6">
        <p class="text-sm font-medium uppercase tracking-wide text-slate-500">AllCalls Take-Home</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
            Loyalty Churn Predictor
        </h1>
        <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
            Top at-risk loyalty members ranked by predicted churn probability.
        </p>
    </header>

    <section class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi-card
            label="Total Members"
            :value="number_format($stats['total_members'])"
        />
        <x-kpi-card
            label="Scored Active Members"
            :value="number_format($stats['at_risk_members'])"
        />
        <x-kpi-card
            label="Average Churn Probability"
            hint="Across all scored active members"
            :value="$stats['average_churn_probability'] !== null ? number_format($stats['average_churn_probability'] * 100, 1).'%' : '—'"
        />
        <x-kpi-card
            label="Gold / Platinum At-Risk"
            :value="number_format($stats['premium_at_risk'])"
        />
    </section>

    @if ($members->isEmpty())
        <section class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6M4 5h16v14H4V5z" />
                </svg>
            </div>
            <h2 class="mt-4 text-lg font-medium text-slate-900">No predictions available yet</h2>
            <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">
                Run the SynapCores pipeline to generate churn scores for active members.
            </p>
            <div class="mt-4 inline-flex flex-col gap-1 rounded-lg bg-slate-50 px-4 py-3 text-left text-sm text-slate-700 sm:inline-block">
                <code>php artisan synapcores:seed</code>
                <code>php artisan synapcores:train</code>
                <code>php artisan synapcores:predict</code>
            </div>
        </section>
    @else
        @if ($stats['at_risk_members'] > 0)
            <section class="mb-8 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-slate-900">At-Risk Members by Tier</h2>
                    <p class="text-sm text-slate-500">Active scored members with churn predictions.</p>
                </div>
                <div class="h-56 sm:h-64">
                    <canvas id="tierChart" aria-label="At-risk members grouped by loyalty tier"></canvas>
                </div>
            </section>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-4 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-slate-900">Top 50 At-Risk Members</h2>
                <p class="mt-1 text-sm text-slate-500">Highest predicted churn probability among active members.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="sticky top-0 z-10 bg-slate-50 shadow-sm">
                        <tr class="border-b border-slate-200 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                            <th scope="col" class="px-4 py-3 sm:px-6">ID</th>
                            <th scope="col" class="px-4 py-3">Tier</th>
                            <th scope="col" class="px-4 py-3">Tenure</th>
                            <th scope="col" class="px-4 py-3">Visits</th>
                            <th scope="col" class="px-4 py-3">Spend</th>
                            <th scope="col" class="px-4 py-3">Last Visit</th>
                            <th scope="col" class="px-4 py-3">Churn Probability</th>
                            <th scope="col" class="px-4 py-3 sm:px-6">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($members as $member)
                            <tr @class([
                                'transition-colors hover:bg-slate-50',
                                'bg-white' => $loop->even,
                                'bg-slate-50/40' => $loop->odd,
                            ])>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900 sm:px-6">
                                    #{{ $member->id }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <x-tier-badge :tier="$member->tier" />
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-700">
                                    {{ $member->tenure_months }} mo
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-700">
                                    {{ $member->visits_30d }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-700">
                                    ${{ number_format((float) $member->spend_30d, 2) }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                                    {{ $member->last_visit_at?->diffForHumans() }}
                                </td>
                                <td class="px-4 py-3">
                                    <x-churn-risk :probability="$member->churnPrediction?->churn_probability ?? 0" />
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 sm:px-6">
                                    <form method="POST" action="{{ route('dashboard.retention-offer', $member) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="rounded-md bg-slate-900 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2"
                                        >
                                            Send retention offer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection

@if ($members->isNotEmpty() && $stats['at_risk_members'] > 0)
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const canvas = document.getElementById('tierChart');

                if (!canvas) {
                    return;
                }

                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            label: 'Scored active members',
                            data: @json($chartValues),
                            backgroundColor: [
                                'rgba(217, 119, 6, 0.75)',
                                'rgba(100, 116, 139, 0.75)',
                                'rgba(202, 138, 4, 0.75)',
                                'rgba(109, 40, 217, 0.45)',
                            ],
                            borderRadius: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: 'rgba(148, 163, 184, 0.2)' },
                            },
                            x: {
                                grid: { display: false },
                            },
                        },
                    },
                });
            });
        </script>
    @endpush
@endif
