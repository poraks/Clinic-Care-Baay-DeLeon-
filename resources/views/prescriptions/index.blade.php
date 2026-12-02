<x-app-layout>
    <x-slot name="header">
        My Prescriptions &amp; Medical Records
    </x-slot>

    <div class="max-w-6xl mx-auto">
        <div class="rounded-2xl bg-slate-50 border border-slate-300/80 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-slate-200 pb-4 mb-6 gap-2">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Prescribed Medications</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Official digital prescriptions issued by your ClinicCare physician.</p>
                </div>
                <span class="inline-flex items-center self-start sm:self-auto rounded-full bg-blue-100 text-blue-700 border border-blue-200 px-3 py-1 text-xs font-bold">
                    {{ $prescriptions->count() }} {{ Str::plural('Record', $prescriptions->count()) }}
                </span>
            </div>

            @if($prescriptions->isEmpty())
                <div class="rounded-xl bg-blue-50/80 border border-blue-200 p-6 text-center">
                    <p class="text-sm font-semibold text-blue-800">No prescriptions have been recorded for your account yet.</p>
                    <p class="text-xs text-blue-600 mt-1">Prescriptions issued after your consultation will appear here as medical cards.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($prescriptions as $item)
                        <div class="flex flex-col justify-between rounded-xl bg-white border border-slate-200 shadow-xs hover:shadow-md hover:border-blue-300 transition overflow-hidden">
                            <!-- Card Top Accent & Header -->
                            <div>
                                <div class="h-1.5 w-full bg-gradient-to-r from-blue-600 to-blue-400"></div>
                                <div class="p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-blue-600">Rx Medication</span>
                                            <h4 class="text-base font-extrabold text-slate-900 mt-0.5 leading-snug">
                                                {{ $item->medication_name }}
                                            </h4>
                                        </div>
                                        <span class="shrink-0 rounded-lg bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                            {{ $item->dosage }}
                                        </span>
                                    </div>

                                    <!-- Clinical Instructions Box -->
                                    <div class="mt-4 rounded-lg bg-slate-50 border border-slate-200/80 p-3">
                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                            Dosage &amp; Intake Instructions
                                        </span>
                                        <p class="text-xs text-slate-700 leading-relaxed">
                                            {{ $item->instructions ?? 'Follow standard physician instructions.' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer: Doctor & Date in Words -->
                            <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-3 flex items-center justify-between text-xs">
                                <div>
                                    <span class="block text-[10px] font-semibold text-slate-400 uppercase">Prescribed By</span>
                                    <span class="font-bold text-slate-800">{{ $item->doctor_name }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-[10px] font-semibold text-slate-400 uppercase">Date Issued</span>
                                    <span class="font-semibold text-blue-600">
                                        {{ \Carbon\Carbon::parse($item->prescribed_date)->format('F j, Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>