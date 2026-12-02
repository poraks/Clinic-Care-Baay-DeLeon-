<x-app-layout>
    <x-slot name="header">
        Admin Management — Appointments Overview
    </x-slot>

    <style>
        .admin-card { background: #f8fafc; border-radius: 14px; border: 1px solid #cbd5e1; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.05); padding: 28px; margin-bottom: 26px; }
        .section-heading { font-size: 20px; font-weight: 800; color: #0f172a; margin: 0; line-height: 1.3; }
        .section-subtext { font-size: 15px; color: #475569; margin-top: 6px; line-height: 1.5; }
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 16px; text-align: left; }
        .admin-table th { background-color: #eef2f6; border-bottom: 2px solid #cbd5e1; color: #334155; font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.4px; padding: 14px 16px; }
        .admin-table td { border-bottom: 1px solid #e2e8f0; padding: 16px; font-size: 15px; line-height: 1.6; color: #0f172a; vertical-align: middle; }
        
        .status-pill { padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 700; text-transform: uppercase; display: inline-block; }
        .status-accepted { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .status-canceled { background-color: #ffe4e6; color: #be123c; border: 1px solid #fecdd3; }
        .status-rescheduled { background-color: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .status-pending { background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; }

        .btn-action-accept { background-color: #10b981; color: white; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.15s; }
        .btn-action-accept:hover { background-color: #059669; }
        
        .btn-action-cancel { background-color: #ef4444; color: white; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.15s; }
        .btn-action-cancel:hover { background-color: #dc2626; }

        .btn-action-reschedule { background-color: #2563eb; color: white; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.15s; }
        .btn-action-reschedule:hover { background-color: #1d4ed8; }

        .btn-action-reopen { background-color: #2563eb; color: white; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.15s; }
        .btn-action-reopen:hover { background-color: #1d4ed8; }

        .btn-action-delete { background-color: #ef4444; color: white; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.15s; }
        .btn-action-delete:hover { background-color: #dc2626; }

        .doctor-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; margin-top: 16px; }
        .doctor-chip { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 18px; }

        /* GUARANTEED CENTERED MODAL OVERLAY & BOX (NO DROPDOWNS) */
        .cc-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(2px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }
        .cc-modal-overlay.is-open {
            display: flex !important;
        }
        .cc-modal-box {
            width: 100%;
            max-width: 480px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.45);
            box-sizing: border-box;
            margin: auto;
        }
        .cc-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .cc-modal-title { font-size: 19px; font-weight: 800; color: #0f172a; margin: 0; }
        .cc-modal-close { background: none; border: none; font-size: 26px; line-height: 1; color: #475569; cursor: pointer; }
        .cc-modal-close:hover { color: #0f172a; }
        .cc-modal-input {
            width: 100%;
            border: 1px solid #94a3b8;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 16px;
            line-height: 1.5;
            color: #0f172a;
            background-color: #ffffff;
            box-sizing: border-box;
        }
        .cc-modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
        .cc-btn-secondary {
            border: 1px solid #94a3b8;
            background-color: #ffffff;
            color: #1e293b;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .cc-btn-secondary:hover { background-color: #f1f5f9; }
    </style>

    <!-- REGISTERED DOCTORS DIRECTORY & ADD BUTTON -->
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px;">
            <div>
                <h2 class="section-heading">Medical Staff &amp; Physician Profiles</h2>
                <p class="section-subtext">Registered doctors automatically appear in the patient appointment booking dropdown.</p>
            </div>
            <button type="button" onclick="openModal('register-doctor-modal')" class="btn-action-reschedule" style="padding: 11px 18px; font-size: 14px;">
                + Register Doctor Profile
            </button>
        </div>

        <div class="doctor-grid">
            <?php foreach ($doctors as $doc): ?>
                <div class="doctor-chip">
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
    </div>

    <!-- APPOINTMENTS TABLE CARD -->
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px; margin-bottom: 18px;">
            <div>
                <h2 class="section-heading">All Scheduled Patient Bookings</h2>
                <p class="section-subtext">Review, approve, cancel, reschedule, reconsider past decisions, or remove records.</p>
            </div>
            <span style="font-size: 15px; font-weight: 700; color: #334155;">
                Total Bookings: {{ method_exists($appointments, 'total') ? $appointments->total() : $appointments->count() }}
            </span>
        </div>

        @if (session('success'))
            <div style="padding: 14px 18px; background-color: #dcfce7; border: 1px solid #86efac; color: #166534; border-radius: 10px; font-size: 15px; font-weight: 700; margin-bottom: 18px;">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="padding: 14px 18px; background-color: #ffe4e6; border: 1px solid #fecdd3; color: #be123c; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 18px;">
                <ul style="margin: 0; padding-left: 18px;">
                    <?php foreach ($errors->all() as $error): ?>
                        <li>{{ $error }}</li>
                    <?php endforeach; ?>
                </ul>
            </div>
        @endif

        @if($appointments->isEmpty())
            <p style="text-align: center; color: #64748b; padding: 36px 0; font-size: 15px;">No patient appointment bookings available.</p>
        @else
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Assigned Physician</th>
                            <th>Scheduled Date &amp; Time</th>
                            <th>Medical Notes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $item): ?>
                            @php
                                $patientName = $item->user->name ?? 'Patient';
                                $formattedDate = \Carbon\Carbon::parse($item->appointment_date)->format('F j, Y - h:i A');
                                $rawDate = \Carbon\Carbon::parse($item->appointment_date)->format('Y-m-d');
                                $rawTime = \Carbon\Carbon::parse($item->appointment_date)->format('H:i');
                            @endphp
                            <tr>
                                <td style="font-weight: 700; color: #0f172a;">{{ $patientName }}</td>
                                <td style="font-weight: 600; color: #1e293b;">{{ $item->doctor_name }}</td>
                                <td style="font-weight: 600; color: #1d4ed8;">{{ $formattedDate }}</td>
                                <td style="color: #334155; max-width: 240px;">{{ $item->medical_notes }}</td>
                                <td>
                                    @if($item->status === 'Accepted')
                                        <span class="status-pill status-accepted">Accepted</span>
                                    @elseif($item->status === 'Canceled')
                                        <span class="status-pill status-canceled">Canceled</span>
                                        @if($item->cancellation_reason)
                                            <div style="font-size: 13px; font-weight: 600; color: #be123c; margin-top: 6px;">Reason: {{ $item->cancellation_reason }}</div>
                                        @endif
                                    @elseif($item->status === 'Rescheduled')
                                        <span class="status-pill status-rescheduled">Rescheduled</span>
                                    @else
                                        <span class="status-pill status-pending">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                        @if(in_array($item->status, ['Accepted', 'Canceled']))
                                            <button
                                                type="button"
                                                class="btn-action-reopen"
                                                data-id="{{ $item->id }}"
                                                data-patient="{{ $patientName }}"
                                                data-date="{{ $formattedDate }}"
                                                onclick="openReopenModal(this)"
                                            >
                                                Reconsider
                                            </button>
                                        @else
                                            <button
                                                type="button"
                                                class="btn-action-accept"
                                                data-id="{{ $item->id }}"
                                                data-patient="{{ $patientName }}"
                                                data-doctor="{{ $item->doctor_name }}"
                                                data-date="{{ $formattedDate }}"
                                                onclick="openAcceptModal(this)"
                                            >
                                                Accept
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-action-cancel"
                                                data-id="{{ $item->id }}"
                                                data-patient="{{ $patientName }}"
                                                onclick="openCancelModal(this)"
                                            >
                                                Cancel
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-action-reschedule"
                                                data-id="{{ $item->id }}"
                                                data-patient="{{ $patientName }}"
                                                data-raw-date="{{ $rawDate }}"
                                                data-raw-time="{{ $rawTime }}"
                                                onclick="openRescheduleModal(this)"
                                            >
                                                Reschedule
                                            </button>
                                        @endif

                                        <button
                                            type="button"
                                            class="btn-action-delete"
                                            data-id="{{ $item->id }}"
                                            data-patient="{{ $patientName }}"
                                            data-date="{{ $formattedDate }}"
                                            onclick="openDeleteModal(this)"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            @if(method_exists($appointments, 'links'))
                <div style="margin-top: 22px;">
                    {{ $appointments->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- 1. CENTERED MODAL: REGISTER DOCTOR PROFILE -->
    <div id="register-doctor-modal" class="cc-modal-overlay" onclick="if(event.target === this) closeModal('register-doctor-modal')">
        <div class="cc-modal-box">
            <div class="cc-modal-header">
                <h3 class="cc-modal-title">Register New Doctor Profile</h3>
                <button type="button" onclick="closeModal('register-doctor-modal')" class="cc-modal-close">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.doctors.store') }}">
                @csrf
                <div style="margin-bottom: 14px;">
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">Doctor Full Name *</label>
                    <input type="text" name="name" placeholder="Dr. Maria Clara" required class="cc-modal-input" />
                </div>
                <div style="margin-bottom: 14px;">
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">Specialization *</label>
                    <input type="text" name="specialization" placeholder="e.g., Pediatrics, Cardiology" required class="cc-modal-input" />
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">Clinic Schedule *</label>
                        <input type="text" name="schedule" value="Mon–Fri, 08:00 AM – 05:00 PM" required class="cc-modal-input" />
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">Room / Clinic No.</label>
                        <input type="text" name="room" placeholder="Room 104" class="cc-modal-input" />
                    </div>
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">Doctor Profile / Bio</label>
                    <textarea name="bio" rows="2" placeholder="Brief background or expertise..." class="cc-modal-input"></textarea>
                </div>
                <div class="cc-modal-footer">
                    <button type="button" onclick="closeModal('register-doctor-modal')" class="cc-btn-secondary">Cancel</button>
                    <button type="submit" class="btn-action-reschedule" style="padding: 10px 18px; font-size: 14px; border-radius: 10px;">Save Doctor Profile</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. CENTERED MODAL: ACCEPT APPOINTMENT -->
    <div id="accept-modal" class="cc-modal-overlay" onclick="if(event.target === this) closeModal('accept-modal')">
        <div class="cc-modal-box">
            <div class="cc-modal-header">
                <h3 class="cc-modal-title">Confirm Appointment Approval</h3>
                <button type="button" onclick="closeModal('accept-modal')" class="cc-modal-close">&times;</button>
            </div>
            <p style="font-size: 16px; color: #334155; line-height: 1.6; margin: 0;">
                Approve appointment for <strong id="accept-patient-name" style="color: #0f172a;"></strong> with <strong id="accept-doctor-name" style="color: #2563eb;"></strong> on <strong id="accept-date-text" style="color: #0f172a;"></strong>?
            </p>
            <form id="accept-form" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="cc-modal-footer">
                    <button type="button" onclick="closeModal('accept-modal')" class="cc-btn-secondary">Close</button>
                    <button type="submit" class="btn-action-accept" style="padding: 10px 18px; font-size: 14px; border-radius: 10px;">Confirm Accept</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3. CENTERED MODAL: CANCEL APPOINTMENT -->
    <div id="cancel-modal" class="cc-modal-overlay" onclick="if(event.target === this) closeModal('cancel-modal')">
        <div class="cc-modal-box">
            <div class="cc-modal-header">
                <h3 class="cc-modal-title">Cancel Patient Appointment</h3>
                <button type="button" onclick="closeModal('cancel-modal')" class="cc-modal-close">&times;</button>
            </div>
            <p style="font-size: 15px; color: #334155; margin-top: 0; margin-bottom: 14px; line-height: 1.5;">
                Provide a cancellation reason for <strong id="cancel-patient-name" style="color: #0f172a;"></strong> (minimum 5 characters):
            </p>
            <form id="cancel-form" method="POST" action="">
                @csrf
                @method('PATCH')
                <textarea name="cancellation_reason" rows="3" required minlength="5" placeholder="e.g., Doctor unavailable on selected date..." class="cc-modal-input"></textarea>
                <div class="cc-modal-footer">
                    <button type="button" onclick="closeModal('cancel-modal')" class="cc-btn-secondary">Close</button>
                    <button type="submit" class="btn-action-cancel" style="padding: 10px 18px; font-size: 14px; border-radius: 10px;">Confirm Cancellation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. CENTERED MODAL: RESCHEDULE APPOINTMENT -->
    <div id="reschedule-modal" class="cc-modal-overlay" onclick="if(event.target === this) closeModal('reschedule-modal')">
        <div class="cc-modal-box">
            <div class="cc-modal-header">
                <h3 class="cc-modal-title">Reschedule Appointment</h3>
                <button type="button" onclick="closeModal('reschedule-modal')" class="cc-modal-close">&times;</button>
            </div>
            <p style="font-size: 15px; color: #334155; margin-top: 0; margin-bottom: 16px; line-height: 1.5;">
                Select a new date and operational time slot for <strong id="reschedule-patient-name" style="color: #0f172a;"></strong>:
            </p>
            <form id="reschedule-form" method="POST" action="">
                @csrf
                @method('PATCH')
                <div style="margin-bottom: 14px;">
                    <label style="display: block; font-size: 13px; font-weight: 800; text-transform: uppercase; color: #1e293b; margin-bottom: 6px;">New Preferred Date</label>
                    <input id="modal_reschedule_date" type="text" name="reschedule_date_only" required class="cc-modal-input" style="font-weight: 600; cursor: pointer;" />
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 800; text-transform: uppercase; color: #1e293b; margin-bottom: 6px;">New Time Slot</label>
                    <select id="modal_reschedule_time" name="reschedule_time_slot" required class="cc-modal-input">
                        <option value="08:00">08:00 AM</option>
                        <option value="08:30">08:30 AM</option>
                        <option value="09:00">09:00 AM</option>
                        <option value="09:30">09:30 AM</option>
                        <option value="10:00">10:00 AM</option>
                        <option value="10:30">10:30 AM</option>
                        <option value="11:00">11:00 AM</option>
                        <option value="11:30">11:30 AM</option>
                        <option value="12:00">12:00 PM</option>
                        <option value="12:30">12:30 PM</option>
                        <option value="13:00">01:00 PM</option>
                        <option value="13:30">01:30 PM</option>
                        <option value="14:00">02:00 PM</option>
                        <option value="14:30">02:30 PM</option>
                        <option value="15:00">03:00 PM</option>
                        <option value="15:30">03:30 PM</option>
                        <option value="16:00">04:00 PM</option>
                        <option value="16:30">04:30 PM</option>
                        <option value="17:00">05:00 PM</option>
                    </select>
                </div>
                <div class="cc-modal-footer">
                    <button type="button" onclick="closeModal('reschedule-modal')" class="cc-btn-secondary">Close</button>
                    <button type="submit" class="btn-action-reschedule" style="padding: 10px 18px; font-size: 14px; border-radius: 10px;">Confirm Reschedule</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 5. CENTERED MODAL: RECONSIDER APPOINTMENT -->
    <div id="reopen-modal" class="cc-modal-overlay" onclick="if(event.target === this) closeModal('reopen-modal')">
        <div class="cc-modal-box">
            <div class="cc-modal-header">
                <h3 class="cc-modal-title" style="color: #1d4ed8;">Reconsider Appointment Decision</h3>
                <button type="button" onclick="closeModal('reopen-modal')" class="cc-modal-close">&times;</button>
            </div>
            <p style="font-size: 16px; color: #334155; line-height: 1.6; margin: 0;">
                Reset the appointment status for <strong id="reopen-patient-name" style="color: #0f172a;"></strong> (<span id="reopen-date-text"></span>) back to <strong>Pending</strong> so you can accept, cancel, or reschedule it again?
            </p>
            <form id="reopen-form" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="cc-modal-footer">
                    <button type="button" onclick="closeModal('reopen-modal')" class="cc-btn-secondary">Cancel</button>
                    <button type="submit" class="btn-action-reopen" style="padding: 10px 18px; font-size: 14px; border-radius: 10px;">Yes, Reconsider</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 6. CENTERED MODAL: DELETE APPOINTMENT -->
    <div id="delete-modal" class="cc-modal-overlay" onclick="if(event.target === this) closeModal('delete-modal')">
        <div class="cc-modal-box">
            <div class="cc-modal-header">
                <h3 class="cc-modal-title" style="color: #be123c;">Delete Appointment Record</h3>
                <button type="button" onclick="closeModal('delete-modal')" class="cc-modal-close">&times;</button>
            </div>
            <p style="font-size: 16px; color: #334155; line-height: 1.6; margin: 0;">
                Are you sure you want to permanently remove the booking for <strong id="delete-patient-name" style="color: #0f172a;"></strong> (<span id="delete-date-text"></span>)?
            </p>
            <form id="delete-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="cc-modal-footer">
                    <button type="button" onclick="closeModal('delete-modal')" class="cc-btn-secondary">Cancel</button>
                    <button type="submit" class="btn-action-cancel" style="padding: 10px 18px; font-size: 14px; border-radius: 10px;">Yes, Delete Record</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let reschedulePicker = null;

        function openModal(id) { document.getElementById(id).classList.add('is-open'); }
        function closeModal(id) { document.getElementById(id).classList.remove('is-open'); }

        function openAcceptModal(btn) {
            document.getElementById('accept-patient-name').textContent = btn.getAttribute('data-patient');
            document.getElementById('accept-doctor-name').textContent = btn.getAttribute('data-doctor');
            document.getElementById('accept-date-text').textContent = btn.getAttribute('data-date');
            document.getElementById('accept-form').action = `/admin/appointments/${btn.getAttribute('data-id')}/accept`;
            openModal('accept-modal');
        }

        function openCancelModal(btn) {
            document.getElementById('cancel-patient-name').textContent = btn.getAttribute('data-patient');
            document.getElementById('cancel-form').action = `/admin/appointments/${btn.getAttribute('data-id')}/cancel`;
            openModal('cancel-modal');
        }

        function openRescheduleModal(btn) {
            document.getElementById('reschedule-patient-name').textContent = btn.getAttribute('data-patient');
            document.getElementById('reschedule-form').action = `/admin/appointments/${btn.getAttribute('data-id')}/reschedule`;

            const rawDate = btn.getAttribute('data-raw-date');
            const rawTime = btn.getAttribute('data-raw-time');
            const timeSelect = document.getElementById('modal_reschedule_time');
            if (timeSelect.querySelector(`option[value="${rawTime}"]`)) {
                timeSelect.value = rawTime;
            }

            if (reschedulePicker) {
                reschedulePicker.setDate(rawDate || 'today', true);
            }

            openModal('reschedule-modal');
        }

        function openReopenModal(btn) {
            document.getElementById('reopen-patient-name').textContent = btn.getAttribute('data-patient');
            document.getElementById('reopen-date-text').textContent = btn.getAttribute('data-date');
            document.getElementById('reopen-form').action = `/admin/appointments/${btn.getAttribute('data-id')}/reopen`;
            openModal('reopen-modal');
        }

        function openDeleteModal(btn) {
            document.getElementById('delete-patient-name').textContent = btn.getAttribute('data-patient');
            document.getElementById('delete-date-text').textContent = btn.getAttribute('data-date');
            document.getElementById('delete-form').action = `/admin/appointments/${btn.getAttribute('data-id')}`;
            openModal('delete-modal');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.cc-modal-overlay.is-open').forEach(function (modal) {
                    modal.classList.remove('is-open');
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            if (typeof flatpickr !== 'undefined') {
                reschedulePicker = flatpickr('#modal_reschedule_date', {
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'F j, Y',
                    minDate: 'today',
                    defaultDate: 'today',
                });
            }
        });
    </script>
</x-app-layout>