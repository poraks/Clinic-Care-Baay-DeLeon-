@props([
    'id',
    'title',
    'titleColor' => '#0f172a',
    'maxWidth' => '480px',
])

<div
    id="{{ $id }}"
    class="cc-modal-overlay"
    onclick="if(event.target === this) closeCenterModal('{{ $id }}')"
>
    <div class="cc-modal-box" style="max-width: {{ $maxWidth }};">
        <div class="cc-modal-header">
            <h3 class="cc-modal-title" style="color: {{ $titleColor }};">{{ $title }}</h3>
            <button
                type="button"
                onclick="closeCenterModal('{{ $id }}')"
                class="cc-modal-close"
                aria-label="Close modal"
            >
                &times;
            </button>
        </div>

        <div class="cc-modal-body">
            {{ $slot }}
        </div>
    </div>
</div>

@once
    <style>
        .cc-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(15, 23, 42, 0.70);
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
            max-height: 90vh;
            overflow-y: auto;
            background-color: #eef2f6;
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
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .cc-modal-title {
            font-size: 20px;
            font-weight: 800;
            margin: 0;
            line-height: 1.3;
        }
        .cc-modal-close {
            background: none;
            border: none;
            font-size: 28px;
            line-height: 1;
            color: #475569;
            cursor: pointer;
            padding: 0 4px;
        }
        .cc-modal-close:hover {
            color: #0f172a;
        }
        .cc-modal-input {
            width: 100%;
            border: 1px solid #94a3b8;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 16px;
            line-height: 1.5;
            color: #0f172a;
            background-color: #f4f6f9;
            box-sizing: border-box;
        }
        .cc-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        .cc-btn-secondary {
            border: 1px solid #94a3b8;
            background-color: #e2e8f0;
            color: #1e293b;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }
        .cc-btn-secondary:hover {
            background-color: #cbd5e1;
        }
        .cc-btn-primary {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }
        .cc-btn-primary:hover {
            background-color: #1d4ed8;
        }
    </style>

    <script>
        function openCenterModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('is-open');
            }
        }

        function closeCenterModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('is-open');
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.cc-modal-overlay.is-open').forEach(function (modal) {
                    modal.classList.remove('is-open');
                });
            }
        });
    </script>
@endonce