@extends('backend.layouts.app')

@section('title', 'Footer Editor')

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
    .page-header p { font-size: 13px; color: var(--text-muted); }
    
    .btn-preview { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: var(--surface); border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: var(--text-secondary); }
    .btn-preview:hover { background: #f1f5f9; }
    
    .section-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); margin-bottom: 12px; overflow: hidden; }
    .section-header { display: flex; align-items: center; gap: 14px; padding: 16px 20px; cursor: pointer; border-bottom: 1px solid transparent; }
    .section-header:hover { background: var(--surface-2); }
    .section-header.active { border-bottom-color: var(--border); }
    .section-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #eff6ff; color: #2563eb; }
    .section-meta { flex: 1; }
    .section-meta h2 { font-size: 14.5px; font-weight: 600; margin: 0; }
    .section-meta span { font-size: 12px; color: var(--text-muted); }
    .section-chevron { transition: transform .2s; }
    .section-chevron.open { transform: rotate(180deg); }
    .section-body { display: none; padding: 20px; }
    .section-body.open { display: block; }
    
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .span-2 { grid-column: 1 / -1; }
    .field { display: flex; flex-direction: column; gap: 5px; }
    .field label { font-size: 12.5px; font-weight: 600; color: var(--text-secondary); }
    .form-control { width: 100%; padding: 8px 11px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; }
    .form-control:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    
    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; }
    .btn-primary { background: var(--accent); color: #fff; }
    .btn-primary:hover { background: #1d4ed8; }
    .btn-success { background: var(--success); color: #fff; }
    .btn-success:hover { background: #15803d; }
    .btn-danger-ghost { background: transparent; color: var(--danger); border: 1px solid #fecaca; }
    .btn-danger-ghost:hover { background: #fef2f2; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }
    
    .item-list { display: flex; flex-direction: column; gap: 10px; }
    .item-card { border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }
    .item-card-header { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: var(--surface-2); flex-wrap: wrap; }
    .item-badge { width: 22px; height: 22px; background: var(--accent); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; }
    
    .spin { display: inline-block; width: 13px; height: 13px; border: 2px solid rgba(255,255,255,.3); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
    
    .empty-state { text-align: center; padding: 32px 20px; color: var(--text-muted); }
    .icon-blue { background: #eff6ff; color: #2563eb; }
    .icon-green { background: #f0fdf4; color: #16a34a; }
    .icon-violet { background: #f5f3ff; color: #7c3aed; }
    .icon-teal { background: #f0fdfa; color: #0d9488; }
    .icon-amber { background: #fffbeb; color: #d97706; }
</style>
@endpush

@section('content')

@php
    $quickLinks = $footerData['quick_links']['links'] ?? [
        ['text' => 'Home', 'url' => '/'],
        ['text' => 'About Us', 'url' => '/about'],
        ['text' => 'Products', 'url' => '/products'],
        ['text' => 'Contact Us', 'url' => '/contact']
    ];
    
    $categoriesLinks = $footerData['categories']['links'] ?? [
        ['text' => 'Speed Boat', 'url' => '/products?cat=boats'],
        ['text' => 'Biogas Plant', 'url' => '/products?cat=biogas'],
        ['text' => 'Solar Panels', 'url' => '/products?cat=solar'],
        ['text' => 'Other Products', 'url' => '/products?cat=frp']
    ];
    
    $othersLinks = $footerData['others']['links'] ?? [
        ['text' => 'FAQ', 'url' => '/faq'],
        ['text' => 'Blog', 'url' => '#'],
        ['text' => 'Terms & Conditions', 'url' => '/terms-and-conditions']
    ];
    
    $contact = $footerData['contact'] ?? [
        'heading' => 'Contact Information',
        'address' => 'Door no:16/1435, Emerald Enterprises, VAT Rd, Edakochi, Kochi, Kerala 682010',
        'address_url' => 'https://maps.google.com/?q=Emerald+Enterprises+Edakochi+Kochi+Kerala',
        'phone' => '8714704086',
        'email' => 'emeraldfrp2013@gmail.com'
    ];
    
    $copyright = $footerData['copyright'] ?? [
        'text' => 'Copyright @',
        'year' => '2023',
        'company_name' => 'Emerald Enterprises'
    ];
    
    $socialLinks = $footerData['social_links']['links'] ?? [
        ['platform' => 'Facebook', 'url' => 'https://www.facebook.com/', 'icon' => 'bxl-facebook'],
        ['platform' => 'Twitter', 'url' => 'https://x.com/', 'icon' => 'bxl-twitter-x'],
        ['platform' => 'WhatsApp', 'url' => 'https://wa.me/918714704086', 'icon' => 'bxl-whatsapp'],
        ['platform' => 'Instagram', 'url' => 'https://www.instagram.com/', 'icon' => 'bxl-instagram-alt']
    ];
    
    $logo = $footerData['logo']['image'] ?? '';
@endphp

<div class="page-wrap">
    <div class="page-header">
        <div>
            <h1>Footer Editor</h1>
            <p>Manage all footer content including links, contact info, social media, and copyright</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="btn-preview">
            <i class="bx bx-link-external"></i> Preview
        </a>
    </div>

    {{-- QUICK LINKS SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('quick-links')">
            <div class="section-icon"><i class="bx bx-link"></i></div>
            <div class="section-meta">
                <h2>Quick Links</h2>
                <span>{{ count($quickLinks) }} link(s) · Main navigation links</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-quick-links"></i>
        </div>
        <div class="section-body" id="body-quick-links">
            <form class="ajax-form" action="{{ route('admin.footer.quick-links.update') }}" method="POST">
                @csrf
                <div class="item-list">
                    @foreach($quickLinks as $index => $link)
                    <div class="item-card">
                        <div class="item-card-header">
                            <span class="item-badge">{{ $index + 1 }}</span>
                            <strong>{{ $link['text'] }}</strong>
                            <button type="button" class="btn btn-sm btn-danger-ghost delete-quick-link" data-index="{{ $index }}">
                                <i class="bx bx-trash"></i> Delete
                            </button>
                        </div>
                        <div class="item-card-body" style="padding: 14px;">
                            <div class="form-grid">
                                <div class="field">
                                    <label>Link Text</label>
                                    <input type="text" name="links[{{ $index }}][text]" class="form-control" value="{{ $link['text'] }}" required>
                                </div>
                                <div class="field">
                                    <label>URL</label>
                                    <input type="text" name="links[{{ $index }}][url]" class="form-control" value="{{ $link['url'] }}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="form-actions" style="margin-top: 16px;">
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Quick Links</button>
                </div>
            </form>
            
            <form class="ajax-form add-link-form" action="{{ route('admin.footer.quick-links.add') }}" method="POST" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border);">
                @csrf
                <h3 style="font-size: 13px; margin-bottom: 12px;">Add New Quick Link</h3>
                <div class="form-grid">
                    <div class="field">
                        <label>Link Text</label>
                        <input type="text" name="text" class="form-control" required>
                    </div>
                    <div class="field">
                        <label>URL</label>
                        <input type="text" name="url" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success btn-sm" style="margin-top: 8px;"><i class="bx bx-plus"></i> Add Link</button>
            </form>
        </div>
    </div>

    {{-- CATEGORIES LINKS SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('categories-links')">
            <div class="section-icon"><i class="bx bx-category"></i></div>
            <div class="section-meta">
                <h2>Categories Links</h2>
                <span>{{ count($categoriesLinks) }} link(s) · Product category links</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-categories-links"></i>
        </div>
        <div class="section-body" id="body-categories-links">
            <form class="ajax-form" action="{{ route('admin.footer.categories.update') }}" method="POST">
                @csrf
                <div class="item-list">
                    @foreach($categoriesLinks as $index => $link)
                    <div class="item-card">
                        <div class="item-card-header">
                            <span class="item-badge">{{ $index + 1 }}</span>
                            <strong>{{ $link['text'] }}</strong>
                            <button type="button" class="btn btn-sm btn-danger-ghost delete-category-link" data-index="{{ $index }}">
                                <i class="bx bx-trash"></i> Delete
                            </button>
                        </div>
                        <div class="item-card-body" style="padding: 14px;">
                            <div class="form-grid">
                                <div class="field">
                                    <label>Link Text</label>
                                    <input type="text" name="links[{{ $index }}][text]" class="form-control" value="{{ $link['text'] }}" required>
                                </div>
                                <div class="field">
                                    <label>URL</label>
                                    <input type="text" name="links[{{ $index }}][url]" class="form-control" value="{{ $link['url'] }}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="form-actions" style="margin-top: 16px;">
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Categories Links</button>
                </div>
            </form>
            
            <form class="ajax-form add-link-form" action="{{ route('admin.footer.categories.add') }}" method="POST" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border);">
                @csrf
                <h3 style="font-size: 13px; margin-bottom: 12px;">Add New Category Link</h3>
                <div class="form-grid">
                    <div class="field">
                        <label>Link Text</label>
                        <input type="text" name="text" class="form-control" required>
                    </div>
                    <div class="field">
                        <label>URL</label>
                        <input type="text" name="url" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success btn-sm" style="margin-top: 8px;"><i class="bx bx-plus"></i> Add Link</button>
            </form>
        </div>
    </div>

    {{-- OTHERS LINKS SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('others-links')">
            <div class="section-icon"><i class="bx bx-folder"></i></div>
            <div class="section-meta">
                <h2>Others Links</h2>
                <span>{{ count($othersLinks) }} link(s) · Additional pages links</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-others-links"></i>
        </div>
        <div class="section-body" id="body-others-links">
            <form class="ajax-form" action="{{ route('admin.footer.others.update') }}" method="POST">
                @csrf
                <div class="item-list">
                    @foreach($othersLinks as $index => $link)
                    <div class="item-card">
                        <div class="item-card-header">
                            <span class="item-badge">{{ $index + 1 }}</span>
                            <strong>{{ $link['text'] }}</strong>
                            <button type="button" class="btn btn-sm btn-danger-ghost delete-other-link" data-index="{{ $index }}">
                                <i class="bx bx-trash"></i> Delete
                            </button>
                        </div>
                        <div class="item-card-body" style="padding: 14px;">
                            <div class="form-grid">
                                <div class="field">
                                    <label>Link Text</label>
                                    <input type="text" name="links[{{ $index }}][text]" class="form-control" value="{{ $link['text'] }}" required>
                                </div>
                                <div class="field">
                                    <label>URL</label>
                                    <input type="text" name="links[{{ $index }}][url]" class="form-control" value="{{ $link['url'] }}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="form-actions" style="margin-top: 16px;">
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Others Links</button>
                </div>
            </form>
            
            <form class="ajax-form add-link-form" action="{{ route('admin.footer.others.add') }}" method="POST" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border);">
                @csrf
                <h3 style="font-size: 13px; margin-bottom: 12px;">Add New Link</h3>
                <div class="form-grid">
                    <div class="field">
                        <label>Link Text</label>
                        <input type="text" name="text" class="form-control" required>
                    </div>
                    <div class="field">
                        <label>URL</label>
                        <input type="text" name="url" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success btn-sm" style="margin-top: 8px;"><i class="bx bx-plus"></i> Add Link</button>
            </form>
        </div>
    </div>

    {{-- CONTACT SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('contact')">
            <div class="section-icon"><i class="bx bx-phone"></i></div>
            <div class="section-meta">
                <h2>Contact Information</h2>
                <span>Address, phone, email</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-contact"></i>
        </div>
        <div class="section-body" id="body-contact">
            <form class="ajax-form" action="{{ route('admin.footer.contact.update') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field span-2">
                        <label>Heading</label>
                        <input type="text" name="heading" class="form-control" value="{{ $contact['heading'] }}" required>
                    </div>
                    <div class="field span-2">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="2" required>{{ $contact['address'] }}</textarea>
                    </div>
                    <div class="field">
                        <label>Address URL (Google Maps Link)</label>
                        <input type="text" name="address_url" class="form-control" value="{{ $contact['address_url'] ?? '' }}">
                        <small>Optional: Google Maps URL for the address</small>
                    </div>
                    <div class="field">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ $contact['phone'] }}" required>
                    </div>
                    <div class="field">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ $contact['email'] }}" required>
                    </div>
                </div>
                <div class="form-actions" style="margin-top: 16px;">
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Contact Info</button>
                </div>
            </form>
        </div>
    </div>

    {{-- SOCIAL LINKS SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('social-links')">
            <div class="section-icon"><i class="bx bx-share-alt"></i></div>
            <div class="section-meta">
                <h2>Social Media Links</h2>
                <span>{{ count($socialLinks) }} link(s) · Social media profiles</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-social-links"></i>
        </div>
        <div class="section-body" id="body-social-links">
            <form class="ajax-form" action="{{ route('admin.footer.social-links.update') }}" method="POST">
                @csrf
                <div class="item-list">
                    @foreach($socialLinks as $index => $link)
                    <div class="item-card">
                        <div class="item-card-header">
                            <span class="item-badge">{{ $index + 1 }}</span>
                            <strong><i class="bx {{ $link['icon'] }}"></i> {{ $link['platform'] }}</strong>
                            <button type="button" class="btn btn-sm btn-danger-ghost delete-social-link" data-index="{{ $index }}">
                                <i class="bx bx-trash"></i> Delete
                            </button>
                        </div>
                        <div class="item-card-body" style="padding: 14px;">
                            <div class="form-grid">
                                <div class="field">
                                    <label>Platform Name</label>
                                    <input type="text" name="links[{{ $index }}][platform]" class="form-control" value="{{ $link['platform'] }}" required>
                                </div>
                                <div class="field">
                                    <label>Icon Class</label>
                                    <input type="text" name="links[{{ $index }}][icon]" class="form-control" value="{{ $link['icon'] }}" required>
                                    <small>e.g., bxl-facebook, bxl-twitter-x, bxl-whatsapp, bxl-instagram-alt</small>
                                </div>
                                <div class="field span-2">
                                    <label>URL</label>
                                    <input type="url" name="links[{{ $index }}][url]" class="form-control" value="{{ $link['url'] }}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="form-actions" style="margin-top: 16px;">
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Social Links</button>
                </div>
            </form>
            
            <form class="ajax-form add-link-form" action="{{ route('admin.footer.social-links.add') }}" method="POST" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border);">
                @csrf
                <h3 style="font-size: 13px; margin-bottom: 12px;">Add New Social Link</h3>
                <div class="form-grid">
                    <div class="field">
                        <label>Platform Name</label>
                        <input type="text" name="platform" class="form-control" required>
                    </div>
                    <div class="field">
                        <label>Icon Class</label>
                        <input type="text" name="icon" class="form-control" placeholder="bxl-facebook" required>
                    </div>
                    <div class="field span-2">
                        <label>URL</label>
                        <input type="url" name="url" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success btn-sm" style="margin-top: 8px;"><i class="bx bx-plus"></i> Add Social Link</button>
            </form>
        </div>
    </div>

    {{-- COPYRIGHT SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('copyright')">
            <div class="section-icon"><i class="bx bx-copyright"></i></div>
            <div class="section-meta">
                <h2>Copyright Information</h2>
                <span>Footer copyright text</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-copyright"></i>
        </div>
        <div class="section-body" id="body-copyright">
            <form class="ajax-form" action="{{ route('admin.footer.copyright.update') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label>Copyright Text</label>
                        <input type="text" name="text" class="form-control" value="{{ $copyright['text'] }}" required>
                        <small>e.g., "Copyright @"</small>
                    </div>
                    <div class="field">
                        <label>Year</label>
                        <input type="text" name="year" class="form-control" value="{{ $copyright['year'] }}" required>
                    </div>
                    <div class="field">
                        <label>Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="{{ $copyright['company_name'] }}" required>
                    </div>
                </div>
                <div class="form-actions" style="margin-top: 16px;">
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Copyright</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.all.min.js"></script>
<script>
// Accordion
function toggleSection(id) {
    const body = document.getElementById('body-' + id);
    const chevron = document.getElementById('chevron-' + id);
    const header = body.previousElementSibling;
    body.classList.toggle('open');
    chevron.classList.toggle('open');
    header.classList.toggle('active', body.classList.contains('open'));
}

// Toast notifications
const Toast = Swal.mixin({
    toast: true, position: 'top-end', showConfirmButton: false,
    timer: 3500, timerProgressBar: true,
    didOpen: t => { t.addEventListener('mouseenter', Swal.stopTimer); t.addEventListener('mouseleave', Swal.resumeTimer); }
});
function toastSuccess(msg) { Toast.fire({ icon: 'success', title: msg }); }
function toastError(msg) { Toast.fire({ icon: 'error', title: msg }); }

// AJAX form submit
$(document).on('submit', '.ajax-form', function (e) {
    e.preventDefault();
    const $form = $(this);
    const $btn = $form.find('[type="submit"]');
    const origHTML = $btn.html();
    
    $btn.prop('disabled', true).html('<span class="spin"></span> Saving…');
    
    $.ajax({
        url: $form.attr('action'),
        method: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (res) {
            $btn.prop('disabled', false).html(origHTML);
            toastSuccess(res.message);
            setTimeout(() => location.reload(), 1500);
        },
        error: function (xhr) {
            $btn.prop('disabled', false).html(origHTML);
            let errMsg = xhr.responseJSON?.message || 'Something went wrong.';
            Swal.fire({ icon: 'error', title: 'Error', text: errMsg, confirmButtonColor: '#2563eb' });
        }
    });
});

// Delete Quick Link
$(document).on('click', '.delete-quick-link', function() {
    const index = $(this).data('index');
    Swal.fire({
        title: 'Delete Link?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/footer/quick-links/delete/${index}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    toastSuccess(res.message);
                    setTimeout(() => location.reload(), 1500);
                },
                error: function(xhr) {
                    toastError(xhr.responseJSON?.message || 'Delete failed.');
                }
            });
        }
    });
});

// Delete Category Link
$(document).on('click', '.delete-category-link', function() {
    const index = $(this).data('index');
    Swal.fire({
        title: 'Delete Link?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/footer/categories/delete/${index}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    toastSuccess(res.message);
                    setTimeout(() => location.reload(), 1500);
                },
                error: function(xhr) {
                    toastError(xhr.responseJSON?.message || 'Delete failed.');
                }
            });
        }
    });
});

// Delete Other Link
$(document).on('click', '.delete-other-link', function() {
    const index = $(this).data('index');
    Swal.fire({
        title: 'Delete Link?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/footer/others/delete/${index}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    toastSuccess(res.message);
                    setTimeout(() => location.reload(), 1500);
                },
                error: function(xhr) {
                    toastError(xhr.responseJSON?.message || 'Delete failed.');
                }
            });
        }
    });
});

// Delete Social Link
$(document).on('click', '.delete-social-link', function() {
    const index = $(this).data('index');
    Swal.fire({
        title: 'Delete Social Link?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/footer/social-links/delete/${index}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    toastSuccess(res.message);
                    setTimeout(() => location.reload(), 1500);
                },
                error: function(xhr) {
                    toastError(xhr.responseJSON?.message || 'Delete failed.');
                }
            });
        }
    });
});
</script>
@endpush