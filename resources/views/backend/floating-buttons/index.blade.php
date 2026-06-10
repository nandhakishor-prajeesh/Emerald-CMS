@extends('backend.layouts.app')

@section('title', 'Floating Buttons')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.min.css">
<style>
    :root {
        --accent: #2563eb;
        --success: #16a34a;
        --danger: #dc2626;
        --surface: #ffffff;
        --surface-2: #f8fafc;
        --border: #e2e8f0;
        --text-primary: #0f172a;
        --text-secondary: #475569;
        --text-muted: #94a3b8;
        --radius: 10px;
        --radius-sm: 6px;
        --radius-lg: 14px;
    }

    .page-wrap { padding: 28px 20px 60px; }
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
    .page-header h1 { font-size: 20px; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-header p { font-size: 13px; color: var(--text-muted); margin: 0; }

    .btn-preview { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: var(--surface); border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: var(--text-secondary); font-size: 13px; }
    .btn-preview:hover { background: #f1f5f9; color: var(--text-secondary); }

    .section-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; }

    .section-header-bar { display: flex; align-items: center; gap: 14px; padding: 16px 20px; border-bottom: 1px solid var(--border); }
    .section-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
    .section-meta h2 { font-size: 14.5px; font-weight: 600; margin: 0; }
    .section-meta span { font-size: 12px; color: var(--text-muted); }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .field { display: flex; flex-direction: column; gap: 5px; }
    .field label { font-size: 12.5px; font-weight: 600; color: var(--text-secondary); }
    .field small { font-size: 11.5px; color: var(--text-muted); }
    .form-control { width: 100%; padding: 8px 11px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background: white; }
    .form-control:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }

    .input-group { display: flex; }
    .input-group .input-group-text { padding: 8px 12px; border-radius: 6px 0 0 6px; display: flex; align-items: center; font-size: 16px; border: 1px solid #cbd5e1; border-right: none; }
    .input-group .form-control { border-radius: 0 6px 6px 0; }

    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; }
    .btn-primary { background: var(--accent); color: #fff; }
    .btn-primary:hover { background: #1d4ed8; color: #fff; }
    .btn-light { background: #f1f5f9; color: var(--text-secondary); border: 1px solid var(--border); }
    .btn-light:hover { background: #e2e8f0; }

    .spin { display: inline-block; width: 13px; height: 13px; border: 2px solid rgba(255,255,255,.3); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }

    .number-row { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: var(--radius); }
    .number-icon { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 18px; flex-shrink: 0; }
    .number-label { font-size: 11px; text-transform: uppercase; letter-spacing: .5px; color: var(--text-muted); }
    .number-value { font-size: 14px; font-weight: 600; color: var(--text-primary); }
    .link-btn { margin-left: auto; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; background: white; border: 1px solid var(--border); border-radius: 6px; color: var(--text-secondary); text-decoration: none; }
    .link-btn:hover { background: #f1f5f9; color: var(--text-primary); }
</style>
@endpush

@section('content')
<div class="page-wrap">

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1>Floating Buttons</h1>
            <p>Manage the phone and WhatsApp numbers shown as floating buttons on the website</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="btn-preview">
            <i class="bx bx-link-external"></i> Preview
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bx bx-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Form Card --}}
        <div class="col-lg-6">
            <div class="section-card">
                <div class="section-header-bar">
                    <div class="section-icon" style="background:#eff6ff; color:#2563eb;">
                        <i class="bx bx-cog"></i>
                    </div>
                    <div class="section-meta">
                        <h2>Contact Settings</h2>
                        <span>Update phone and WhatsApp numbers</span>
                    </div>
                </div>
                <div style="padding: 20px;">
                    <form id="floatForm" action="{{ route('admin.floating-buttons.update') }}" method="POST">
                        @csrf

                        <div style="display:flex; flex-direction:column; gap:18px;">

                            <div class="field">
                                <label>Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text text-white" style="background:#3b82f6;">
                                        <i class="bx bx-phone"></i>
                                    </span>
                                    <input type="text" name="phone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $settings->phone) }}"
                                           placeholder="e.g. 918714704086">
                                </div>
                                @error('phone')
                                    <small style="color:var(--danger);">{{ $message }}</small>
                                @enderror
                                <small>Include country code without + (e.g. 918714704086)</small>
                            </div>

                            <div class="field">
                                <label>WhatsApp Number</label>
                                <div class="input-group">
                                    <span class="input-group-text text-white" style="background:#25d366;">
                                        <i class="bx bxl-whatsapp"></i>
                                    </span>
                                    <input type="text" name="whatsapp"
                                           class="form-control @error('whatsapp') is-invalid @enderror"
                                           value="{{ old('whatsapp', $settings->whatsapp) }}"
                                           placeholder="e.g. 918714704086">
                                </div>
                                @error('whatsapp')
                                    <small style="color:var(--danger);">{{ $message }}</small>
                                @enderror
                                <small>Include country code without + (e.g. 918714704086)</small>
                            </div>

                        </div>

                        <div style="margin-top:20px; padding-top:20px; border-top:1px solid var(--border); display:flex; gap:8px;">
                            <button type="submit" class="btn btn-primary" id="saveBtn">
                                <i class="bx bx-save"></i> Save Changes
                            </button>
                            <button type="reset" class="btn btn-light">
                                <i class="bx bx-reset"></i> Reset
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="col-lg-6" style="display:flex; flex-direction:column; gap:16px;">

            {{-- Active Numbers Card --}}
            <div class="section-card">
                <div class="section-header-bar">
                    <div class="section-icon" style="background:#fffbeb; color:#d97706;">
                        <i class="bx bx-info-circle"></i>
                    </div>
                    <div class="section-meta">
                        <h2>Active Numbers</h2>
                        <span>Currently live on the website</span>
                    </div>
                </div>
                <div style="padding:20px; display:flex; flex-direction:column; gap:10px;">

                    <div class="number-row" style="background:#eff6ff;">
                        <div class="number-icon" style="background:#3b82f6;">
                            <i class="bx bx-phone"></i>
                        </div>
                        <div>
                            <div class="number-label">Phone</div>
                            <div class="number-value">+{{ $settings->phone }}</div>
                        </div>
                        <a href="tel:+{{ $settings->phone }}" class="link-btn">
                            <i class="bx bx-link-external"></i>
                        </a>
                    </div>

                    <div class="number-row" style="background:#f0fdf4;">
                        <div class="number-icon" style="background:#25d366;">
                            <i class="bx bxl-whatsapp"></i>
                        </div>
                        <div>
                            <div class="number-label">WhatsApp</div>
                            <div class="number-value">+{{ $settings->whatsapp }}</div>
                        </div>
                        <a href="https://wa.me/{{ $settings->whatsapp }}" target="_blank" class="link-btn">
                            <i class="bx bx-link-external"></i>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.all.min.js"></script>
<script>
const Toast = Swal.mixin({
    toast: true, position: 'top-end', showConfirmButton: false,
    timer: 3500, timerProgressBar: true,
    didOpen: t => { t.addEventListener('mouseenter', Swal.stopTimer); t.addEventListener('mouseleave', Swal.resumeTimer); }
});

document.getElementById('floatForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const btn = document.getElementById('saveBtn');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spin"></span> Saving…';

    fetch(this.action, {
        method: 'POST',
        body: new FormData(this),
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        btn.disabled = false;
        btn.innerHTML = orig;
        if (res.status) {
            Toast.fire({ icon: 'success', title: res.message || 'Saved successfully.' });
            setTimeout(() => location.reload(), 1500);
        } else {
            Toast.fire({ icon: 'error', title: res.message || 'Something went wrong.' });
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = orig;
        Toast.fire({ icon: 'error', title: 'Request failed.' });
    });
});
</script>
@endpush