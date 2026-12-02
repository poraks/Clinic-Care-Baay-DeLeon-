<x-app-layout>
    <x-slot name="header">
        Appointment Request Form
    </x-slot>

    <style>
        .form-card { 
            background: #eef2f6; 
            border-radius: 14px; 
            border: 1px solid #cbd5e1; 
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.06); 
            padding: 30px; 
            margin-bottom: 26px;
        }
        .section-heading {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            line-height: 1.3;
        }
        .section-subtext {
            font-size: 15px;
            color: #334155;
            margin-top: 6px;
            line-height: 1.5;
        }
        .doctor-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 16px; 
            margin-top: 16px; 
        }
        .doctor-chip { 
            background: #f4f6f9; 
            border: 2px solid #cbd5e1; 
            border-radius: 12px; 
            padding: 18px; 
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .doctor-chip:hover {
            border-color: #2563eb;
            background-color: #e8eef7;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
        }
        .doctor-chip.is-selected {
            border-color: #2563eb;
            background-color: #dbeafe;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14);
        }
        .form-group { margin-bottom: 22px; }
        .form-label { 
            display: block; 
            font-size: 13px; 
            font-weight: 800; 
            color: #1e293b; 
            text-transform: uppercase; 
            letter-spacing: 0.4px; 
            margin-bottom: 8px; 
        }
        .modal-trigger-field {
            width: 100%;
            border: 1px solid #94a3b8;
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 16px;
            line-height: 1.5;
            color: #0f172a;
            background-color: #f4f6f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            cursor: pointer;
            text-align: left;
            box-sizing: border-box;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .modal-trigger-field:hover,
        .modal-trigger-field:focus {
            outline: none;
            border-color: #2563eb;
            background-color: #e8eef7;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .time-slot-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .time-slot-btn {
            background: #f4f6f9;
            border: 1px solid #94a3b8;
            border-radius: 10px;
            padding: 12px 8px;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            cursor: pointer;
            text-align: center;
            transition: 0.15s;
        }
        .time-slot-btn:hover,
        .time-slot-btn.is-selected {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }
        .doctor-placeholder-box {
            background: #f4f6f9;
            border: 1px dashed #94a3b8;
            border-radius: 12px;
            padding: 16px 18px;
            font-size: 15px;
            color: #475569;
        }
        .doctor-profile-box {
            background: #dbeafe;
            border: 1px solid #93c5fd;
            border-radius: 12px;
            padding: 16px 18px;
            display: none;
        }
        .btn-submit {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 700;
            font-size: 16px;
            padding: 14px 28px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .btn-submit:hover { background-color: #1d4ed8; }
        .records-table { width: 100%; border-collapse: collapse; margin-top: 14px; text-align: left; }
        .records-table th { 
            background-color: #dfe6ef; 
            border-bottom: 2px solid #cbd5e1; 
            color: #1e293b; 
            font-size: 13px; 
            font-weight: 800; 
            text-transform: uppercase; 
            letter-spacing: 0.4px; 
            padding: 14px 16px; 
        }
        .records-table td { 
            border-bottom: 1px solid #cbd5e1; 
            background-color: #f4f6f9;
            padding: 16px; 
            font-size: 15px; 
            line-height: 1.6;
            color: #0f172a; 
        }
        .status-pill { padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 700; text-transform: uppercase; display: inline-block; }
        .status-accepted { background-color: #dcfce7; color: #15803d; border: 1px solid #86efac; }
        .status-canceled { background-color: #ffe4e6; color: #be123c; border: 1px solid #fda4af; }
        .status-rescheduled { background-color: #dbeafe; color: #1d4ed8; border: 1px solid #93c5fd; }
        .status-pending { background-color: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }

        #patient-date-modal .flatpickr-calendar.inline {
            margin: 0 auto;
            box-shadow: none;
            background: #f4f6f9;
            border: 1px solid #94a3b8;
            border-radius: 12px;
        }
    </style>

    <div style="max-width: 1020px; margin: 0 auto;">
        @if (session('success'))
            <div style="padding: 14px 18px; background-color: #dcfce7; border: 1px solid #86efac; color: #166534; border-radius: 10px; font-size: 15px; font-weight: 700; margin-bottom: 22px;">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="padding: 14px 18px; background-color: #ffe4e6; border: 1px solid #fecdd3; color: #be123c; border-radius: 10px; font-size: 15px; font-weight: 600; margin-bottom: 22px;">
                <ul style="margin: 0; padding-left: 18px;">
                    <?php foreach ($errors->all() as $error): ?>
                        <li>{{ $error }}</li>
                    <?php endforeach; ?>
                </ul>
            </div>
        @endif

        <!-- MEDICAL STAFF & PHYSICIAN PROFILES DIRECTORY -->
        <div class="form-card" id="doctor-directory-card">
            <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 14px;">
                <h2 class="section-heading">Medical Staff &amp; Physician Profiles</h2>
                <p class="section-subtext">Tap any physician card below to select your attending doctor for your appointment.</p>
            </div>

            @if($doctors->isEmpty())
                <p style="text-align: center; color: #64748b; padding: 24px 0; font-size: 15px;">No physician profiles registered yet.</p>
            @else
                <div class="doctor-grid">
                    <?php foreach ($doctors as $doc): ?>
                        <div
                            class="doctor-chip {{ old('doctor_name') === $doc->name ? 'is-selected' : '' }}"
                            data-name="{{ $doc->name }}"
                            data-specialization="{{ $doc->specialization }}"
                            data-schedule="{{ $doc->schedule }}"
                            data-room="{{ $doc->room ?? 'Main Clinic' }}"
                            data-bio="{{ $doc->bio ?? 'Available for patient consultations.' }}"
                            onclick="choosePatientDoctor(this, true)"
                        >
                            <div style="display: flex; justify-content: space-between; align-items: start; gap: 8px;">
                                <div style="font-size: 17px; font-weight: 800; color: #0f172a; line-height: 1.3;">{{ $doc->name }}</div>
                                @if($doc->room)
                                    <span style="background: #dbeafe; color: #1d4ed8; font-size: 12px; font-weight: 800; padding: 3px 10px; border-radius: 999px; white-space: nowrap;">{{ $doc->room }}</span>
                                @endif
                            </div>
                            <div style="font-size: 14px; font-weight: 700; color: #2563eb; margin-top: 4px;">{{ $doc->specialization }}</div>
                            <div style="font-size: 14px; font-weight: 600; color: #334155; margin-top: 8px;">{{ $doc->schedule }}</div>
                            @if($doc->bio)
                                <p style="font-size: 14px; color: #475569; margin-top: 8px; margin-bottom: 0; line-height: 1.55;">{{ $doc->bio }}</p>
                            @endif
                        </div>
                    <?php endforeach; ?>
                </div>
            @endif
        </div>

        <!-- BOOK APPOINTMENT CARD -->
        <div class="form-card" id="booking-form-card">
            <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 14px; margin-bottom: 24px;">
                <h2 class="section-heading">Schedule New Appointment</h2>
                <p class="section-subtext">Tap a physician card above, then pick your preferred date, time slot, and medical notes below.</p>
            </div>

            <form method="POST" action="{{ route('appointments.store') }}">
                @csrf

                <!-- Hidden Actual Form Values -->
                <input type="hidden" id="doctor_name" name="doctor_name" value="{{ old('doctor_name') }}" required />
                <input type="hidden" id="appointment_date_only" name="appointment_date_only" value="{{ old('appointment_date_only', date('Y-m-d')) }}" required />
                <input type="hidden" id="appointment_time_slot" name="appointment_time_slot" value="{{ old('appointment_time_slot') }}" required />
                <input type="hidden" id="medical_notes" name="medical_notes" value="{{ old('medical_notes') }}" required />

                <!-- 1. Selected Attending Physician Display (No Redundant Select Button) -->
                <div class="form-group">
                    <label class="form-label">Attending Physician</label>

                    <div id="doctor-placeholder-box" class="doctor-placeholder-box" onclick="document.getElementById('doctor-directory-card').scrollIntoView({ behavior: 'smooth', block: 'start' })" style="cursor: pointer;">
                        No physician selected yet — tap one of the doctor cards above.
                    </div>

                    <div id="doctor-profile-card" class="doctor-profile-box">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                            <div>
                                <div id="doc-card-name" style="font-size: 17px; font-weight: 800; color: #0f172a;"></div>
                                <div id="doc-card-spec" style="font-size: 14px; font-weight: 700; color: #2563eb;"></div>
                            </div>
                            <div style="text-align: right; font-size: 13px; color: #1e293b;">
                                <span id="doc-card-room" style="background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 6px; font-weight: 800;"></span>
                                <div id="doc-card-schedule" style="margin-top: 6px; font-weight: 600;"></div>
                            </div>
                        </div>
                        <p id="doc-card-bio" style="font-size: 14px; color: #334155; margin-top: 10px; margin-bottom: 0; line-height: 1.6;"></p>
                    </div>

                    <x-input-error :messages="$errors->get('doctor_name')" class="mt-1" />
                </div>

                <!-- 2 & 3. Preferred Date & Time Slot Modal Triggers -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;" class="form-group">
                    <div>
                        <label class="form-label">Preferred Date</label>
                        <button type="button" class="modal-trigger-field" onclick="openCenterModal('patient-date-modal')">
                            <span id="date-display-text" style="font-weight: 700; color: #0f172a;">
                                {{ \Carbon\Carbon::parse(old('appointment_date_only', date('Y-m-d')))->format('F j, Y') }}
                            </span>
                            <span style="font-size: 13px; font-weight: 800; color: #2563eb;">Change</span>
                        </button>
                        <x-input-error :messages="$errors->get('appointment_date_only')" class="mt-1" />
                    </div>

                    <div>
                        <label class="form-label">Time Slot (08:00 AM – 05:00 PM)</label>
                        <button type="button" class="modal-trigger-field" onclick="openCenterModal('patient-time-modal')">
                            <span id="time-display-text" style="font-weight: 600; color: {{ old('appointment_time_slot') ? '#0f172a' : '#64748b' }};">
                                {{ old('appointment_time_slot') ? \Carbon\Carbon::createFromFormat('H:i', old('appointment_time_slot'))->format('h:i A') : '-- Tap to Select Time Slot --' }}
                            </span>
                            <span style="font-size: 13px; font-weight: 800; color: #2563eb;">Select</span>
                        </button>
                        <x-input-error :messages="$errors->get('appointment_time_slot')" class="mt-1" />
                    </div>
                </div>

                <!-- 4. Medical Notes Modal Trigger -->
                <div class="form-group">
                    <label class="form-label">Medical Notes / Symptoms (AES-256 Encrypted)</label>
                    <button type="button" class="modal-trigger-field" style="min-height: 82px; align-items: flex-start;" onclick="openNotesModal()">
                        <span id="notes-display-text" style="color: {{ old('medical_notes') ? '#0f172a' : '#64748b' }}; white-space: pre-wrap;">
                            {{ old('medical_notes') ?: 'Tap here to enter your symptoms or reason for medical visit...' }}
                        </span>
                        <span style="font-size: 13px; font-weight: 800; color: #2563eb; white-space: nowrap;">Edit</span>
                    </button>
                    <x-input-error :messages="$errors->get('medical_notes')" class="mt-1" />
                </div>

                <div style="margin-top: 26px;">
                    <button type="submit" class="btn-submit">Submit Appointment Request</button>
                </div>
            </form>
        </div>

        <!-- PATIENT SCHEDULED APPOINTMENTS TABLE (READ-ONLY STATUS) -->
        <div class="form-card">
            <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 14px; margin-bottom: 16px;">
                <h2 class="section-heading">My Appointment Records</h2>
            </div>

            @if($appointments->isEmpty())
                <p style="text-align: center; color: #64748b; padding: 28px 0; font-size: 15px;">No appointment records registered yet.</p>
            @else
                <div style="overflow-x: auto;">
                    <table class="records-table">
                        <thead>
                            <tr>
                                <th>Physician</th>
                                <th>Date &amp; Time</th>
                                <th>Medical Notes</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $app): ?>
                                <tr>
                                    <td style="font-weight: 700; color: #0f172a;">{{ $app->doctor_name }}</td>
                                    <td style="font-weight: 600; color: #1d4ed8;">{{ \Carbon\Carbon::parse($app->appointment_date)->format('F j, Y - h:i A') }}</td>
                                    <td style="color: #334155;">{{ $app->medical_notes }}</td>
                                    <td>
                                        @if($app->status === 'Accepted')
                                            <span class="status-pill status-accepted">Accepted</span>
                                        @elseif($app->status === 'Canceled')
                                            <span class="status-pill status-canceled">Canceled</span>
                                            @if($app->cancellation_reason)
                                                <div style="font-size: 13px; font-weight: 600; color: #be123c; margin-top: 6px;">Reason: {{ $app->cancellation_reason }}</div>
                                            @endif
                                        @elseif($app->status === 'Rescheduled')
                                            <span class="status-pill status-rescheduled">Rescheduled</span>
                                        @else
                                            <span class="status-pill status-pending">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                @if(method_exists($appointments, 'links'))
                    <div style="margin-top: 20px;">
                        {{ $appointments->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- REUSABLE CENTER MODAL: PREFERRED DATE CALENDAR -->
    <x-center-modal id="patient-date-modal" title="Select Preferred Date" maxWidth="420px">
        <p style="font-size: 15px; color: #475569; margin-top: 0; margin-bottom: 14px; text-align: center;">
            Pick an available date on the calendar below:
        </p>
        <div id="patient-inline-calendar"></div>
        <div class="cc-modal-footer">
            <button type="button" onclick="closeCenterModal('patient-date-modal')" class="cc-btn-primary">Done</button>
        </div>
    </x-center-modal>

    <!-- REUSABLE CENTER MODAL: TIME SLOT PICKER -->
    <x-center-modal id="patient-time-modal" title="Select Time Slot" maxWidth="480px">
        <p style="font-size: 15px; color: #475569; margin-top: 0; margin-bottom: 14px;">
            Operational clinic hours (08:00 AM – 05:00 PM):
        </p>
        @php
            $slots = [
                '08:00' => '08:00 AM', '08:30' => '08:30 AM', '09:00' => '09:00 AM',
                '09:30' => '09:30 AM', '10:00' => '10:00 AM', '10:30' => '10:30 AM',
                '11:00' => '11:00 AM', '11:30' => '11:30 AM', '12:00' => '12:00 PM',
                '12:30' => '12:30 PM', '13:00' => '01:00 PM', '13:30' => '01:30 PM',
                '14:00' => '02:00 PM', '14:30' => '02:30 PM', '15:00' => '03:00 PM',
                '15:30' => '03:30 PM', '16:00' => '04:00 PM', '16:30' => '04:30 PM',
                '17:00' => '05:00 PM',
            ];
        @endphp
        <div class="time-slot-grid">
            <?php foreach ($slots as $val => $label): ?>
                <button
                    type="button"
                    class="time-slot-btn"
                    data-val="{{ $val }}"
                    data-label="{{ $label }}"
                    onclick="choosePatientTimeSlot(this)"
                >
                    {{ $label }}
                </button>
            <?php endforeach; ?>
        </div>
        <div class="cc-modal-footer">
            <button type="button" onclick="closeCenterModal('patient-time-modal')" class="cc-btn-secondary">Cancel</button>
        </div>
    </x-center-modal>

    <!-- REUSABLE CENTER MODAL: MEDICAL NOTES -->
    <x-center-modal id="patient-notes-modal" title="Medical Notes & Symptoms" maxWidth="520px">
        <p style="font-size: 15px; color: #475569; margin-top: 0; margin-bottom: 12px;">
            Describe your symptoms or reason for visiting (encrypted with AES-256):
        </p>
        <textarea
            id="modal-notes-textarea"
            rows="5"
            class="cc-modal-input"
            placeholder="Describe reason for medical visit..."
        >{{ old('medical_notes') }}</textarea>
        <div class="cc-modal-footer">
            <button type="button" onclick="closeCenterModal('patient-notes-modal')" class="cc-btn-secondary">Cancel</button>
            <button type="button" onclick="savePatientNotes()" class="cc-btn-primary">Save Notes</button>
        </div>
    </x-center-modal>

    <script>
        function choosePatientDoctor(el, scrollToForm) {
            const name = el.getAttribute('data-name');
            const spec = el.getAttribute('data-specialization');
            const room = el.getAttribute('data-room');
            const schedule = el.getAttribute('data-schedule');
            const bio = el.getAttribute('data-bio');

            document.getElementById('doctor_name').value = name;

            document.querySelectorAll('.doctor-chip').forEach(card => card.classList.remove('is-selected'));
            el.classList.add('is-selected');

            document.getElementById('doc-card-name').textContent = name;
            document.getElementById('doc-card-spec').textContent = spec;
            document.getElementById('doc-card-room').textContent = room;
            document.getElementById('doc-card-schedule').textContent = schedule;
            document.getElementById('doc-card-bio').textContent = bio;

            document.getElementById('doctor-placeholder-box').style.display = 'none';
            document.getElementById('doctor-profile-card').style.display = 'block';

            if (scrollToForm) {
                document.getElementById('booking-form-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        function choosePatientTimeSlot(btn) {
            const val = btn.getAttribute('data-val');
            const label = btn.getAttribute('data-label');

            document.getElementById('appointment_time_slot').value = val;
            const display = document.getElementById('time-display-text');
            display.textContent = label;
            display.style.color = '#0f172a';
            display.style.fontWeight = '700';

            document.querySelectorAll('.time-slot-btn').forEach(b => b.classList.remove('is-selected'));
            btn.classList.add('is-selected');

            closeCenterModal('patient-time-modal');
        }

        function openNotesModal() {
            document.getElementById('modal-notes-textarea').value = document.getElementById('medical_notes').value;
            openCenterModal('patient-notes-modal');
            setTimeout(() => document.getElementById('modal-notes-textarea').focus(), 50);
        }

        function savePatientNotes() {
            const text = document.getElementById('modal-notes-textarea').value.trim();
            document.getElementById('medical_notes').value = text;

            const display = document.getElementById('notes-display-text');
            if (text) {
                display.textContent = text;
                display.style.color = '#0f172a';
            } else {
                display.textContent = 'Tap here to enter your symptoms or reason for medical visit...';
                display.style.color = '#64748b';
            }

            closeCenterModal('patient-notes-modal');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const selectedCard = document.querySelector('.doctor-chip.is-selected');
            if (selectedCard) {
                choosePatientDoctor(selectedCard, false);
            }

            if (typeof flatpickr !== 'undefined') {
                flatpickr('#patient-inline-calendar', {
                    inline: true,
                    dateFormat: 'Y-m-d',
                    minDate: 'today',
                    defaultDate: "{{ old('appointment_date_only', date('Y-m-d')) }}",
                    onChange: function (selectedDates, dateStr, instance) {
                        if (selectedDates.length > 0) {
                            document.getElementById('appointment_date_only').value = dateStr;
                            document.getElementById('date-display-text').textContent = instance.formatDate(selectedDates[0], 'F j, Y');
                            closeCenterModal('patient-date-modal');
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>