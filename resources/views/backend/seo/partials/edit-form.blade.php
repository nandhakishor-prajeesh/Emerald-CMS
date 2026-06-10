{{-- resources/views/backend/seo/partials/edit-form.blade.php --}}
{{-- This partial is rendered server-side and injected into the modal via AJAX --}}

<div class="modal-tab-nav">
    <button type="button" class="modal-tab-btn active" onclick="modalSwitchTab('basic', this)">
        <i class="bx bx-code-alt"></i> Basic Meta
    </button>
    <button type="button" class="modal-tab-btn" onclick="modalSwitchTab('og', this)">
        <i class="bx bx-share-alt"></i> Open Graph
    </button>
    <button type="button" class="modal-tab-btn" onclick="modalSwitchTab('twitter', this)">
        <i class="bxl bxl-twitter-x"></i> Twitter / X
    </button>
    <button type="button" class="modal-tab-btn" onclick="modalSwitchTab('schema', this)">
        <i class="bx bx-code-block"></i> Schema
    </button>
</div>

{{-- ══ Tab: Basic Meta ══ --}}
<div class="modal-tab-panel active" id="mpanel-basic">
    <div class="mform-grid">

        <div class="mfield span-2">
            <label>Meta Title</label>
            <div class="char-wrap">
                <input type="text" name="title" id="mfield_title" class="mform-control"
                       value="{{ old('title', $seo->title) }}"
                       placeholder="e.g. Emerald Enterprises – Biogas &amp; Solar Solutions"
                       maxlength="70">
                <span class="char-counter" id="mcnt_title">0/60</span>
            </div>
            <small>Ideal: 50–60 characters. Shown in browser tabs and Google results.</small>
        </div>

        <div class="mfield span-2">
            <label>Meta Description</label>
            <div class="char-wrap">
                <textarea name="meta_description" id="mfield_meta_description" class="mform-control"
                          rows="3" maxlength="500"
                          placeholder="A brief summary shown in Google search snippets…">{{ old('meta_description', $seo->meta_description) }}</textarea>
                <span class="char-counter" id="mcnt_meta_description">0/160</span>
            </div>
            <small>Ideal: 150–160 characters. Affects click-through rate in search results.</small>
        </div>

        <div class="mfield span-2">
            <label>Meta Keywords <span class="opt-label">(optional)</span></label>
            <input type="text" name="meta_keywords" id="mfield_meta_keywords" class="mform-control"
                   value="{{ old('meta_keywords', $seo->meta_keywords) }}"
                   placeholder="biogas plant, solar panels, FRP boats, Kerala">
            <small>Comma-separated. Useful for internal reference.</small>
        </div>

        <div class="mfield">
            <label>Robots Directive</label>
            <select name="meta_robots" class="mform-control">
                @foreach(['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $opt)
                    <option value="{{ $opt }}" {{ old('meta_robots', $seo->meta_robots ?? 'index, follow') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
            <small>Use <em>index, follow</em> for all public pages.</small>
        </div>

        <div class="mfield">
            <label>Canonical URL <span class="opt-label">(optional)</span></label>
            <input type="url" name="canonical" class="mform-control"
                   value="{{ old('canonical', $seo->canonical) }}"
                   placeholder="https://emeraldenterprises.in/about">
            <small>Leave empty to auto-use the current page URL.</small>
        </div>

    </div>
</div>

{{-- ══ Tab: Open Graph ══ --}}
<div class="modal-tab-panel" id="mpanel-og">

    <div class="minfo-note" style="margin-bottom:16px;">
        <i class="bx bx-info-circle"></i>
        <span>OG Title / Description fall back to your Basic Meta values if left empty.</span>
    </div>

    <div class="mform-grid">

        <div class="mfield">
            <label>OG Type</label>
            <select name="og_type" class="mform-control">
                @foreach(['website', 'article', 'product', 'profile'] as $opt)
                    <option value="{{ $opt }}" {{ old('og_type', $seo->og_type ?? 'website') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </div>

        <div class="mfield">
            <label>OG Title <span class="opt-label">(optional)</span></label>
            <input type="text" name="og_title" id="mfield_og_title" class="mform-control"
                   value="{{ old('og_title', $seo->og_title) }}"
                   placeholder="Falls back to Meta Title">
        </div>

        <div class="mfield span-2">
            <label>OG Description <span class="opt-label">(optional)</span></label>
            <div class="char-wrap">
                <textarea name="og_description" id="mfield_og_description" class="mform-control"
                          rows="3" maxlength="500"
                          placeholder="Falls back to Meta Description">{{ old('og_description', $seo->og_description) }}</textarea>
                <span class="char-counter" id="mcnt_og_description">0/200</span>
            </div>
        </div>

        <div class="mfield span-2">
            <label>OG Image <span class="opt-label">(optional)</span></label>
            @if($seo->og_image)
            <div class="thumb-wrap">
                <img src="{{ Storage::url($seo->og_image) }}" class="thumb-img" alt="OG Image" id="mogThumbImg">
                <span style="font-size:12px;color:var(--text-muted);">Current image — upload to replace</span>
            </div>
            @endif
            <input type="file" name="og_image" id="mog_image_input" class="mform-control" accept="image/webp,image/jpeg,image/png">
            <small>Recommended: 1200×630 px · WebP, JPG or PNG · Max 2 MB.</small>
        </div>

    </div>

    {{-- OG Preview --}}
    <div class="og-preview-wrap" style="margin-top:16px;">
        <div class="og-preview-label"><i class="bx bx-show" style="vertical-align:-2px;margin-right:4px;"></i>Social Share Preview</div>
        <div class="og-card">
            <div class="og-card-img" id="mogPreviewImg">
                @if($seo->og_image)
                    <img src="{{ Storage::url($seo->og_image) }}" alt="" id="mogImgEl">
                @else
                    <div class="og-placeholder" id="mogImgPlaceholder">
                        <i class="bx bx-image-alt"></i>
                        <span>No image set</span>
                    </div>
                @endif
            </div>
            <div class="og-card-body">
                <div class="og-card-domain">emeraldenterprises.in</div>
                <div class="og-card-title" id="mogPreviewTitle">{{ $seo->og_title ?: ($seo->title ?: 'Page Title') }}</div>
                <div class="og-card-desc" id="mogPreviewDesc">{{ $seo->og_description ?: ($seo->meta_description ?: 'Page description will appear here.') }}</div>
            </div>
        </div>
    </div>

</div>

{{-- ══ Tab: Twitter / X ══ --}}
<div class="modal-tab-panel" id="mpanel-twitter">
    <div class="minfo-note" style="margin-bottom:16px;">
        <i class="bx bx-info-circle"></i>
        <span>Twitter/X reads your OG tags automatically. Fill in Open Graph above and Twitter is handled — no extra fields needed.</span>
    </div>
    <div class="twitter-meta-list">
        <p>Twitter meta tags that will be rendered</p>
        <div>
            <div>&lt;meta name="twitter:card" content="<strong>summary_large_image</strong>"&gt;</div>
            <div>&lt;meta name="twitter:title" content="<strong id="mtw_title">{{ $seo->og_title ?: ($seo->title ?: '—') }}</strong>"&gt;</div>
            <div>&lt;meta name="twitter:description" content="<strong id="mtw_desc">{{ Str::limit($seo->og_description ?: $seo->meta_description, 60) ?: '—' }}</strong>"&gt;</div>
            <div>&lt;meta name="twitter:image" content="<strong>{{ $seo->og_image ? Storage::url($seo->og_image) : asset('frontend/assets/EMERALD_LOGO.webp') }}</strong>"&gt;</div>
        </div>
    </div>
</div>

{{-- ══ Tab: Schema ══ --}}
<div class="modal-tab-panel" id="mpanel-schema">
    <div class="minfo-note" style="margin-bottom:16px;">
        <i class="bx bx-info-circle"></i>
        <span>Structured data is auto-added to <code style="background:#dbeafe;padding:1px 5px;border-radius:4px;">&lt;head&gt;</code> via <code style="background:#dbeafe;padding:1px 5px;border-radius:4px;">&#64;stack('schema')</code> in each page blade.</span>
    </div>
    <div class="code-block">
        <pre><code><span style="color:#6366f1;">{</span>
  <span style="color:#38bdf8;">"&#64;context"</span>: <span style="color:#86efac;">"https://schema.org"</span>,
  <span style="color:#38bdf8;">"&#64;type"</span>: <span style="color:#86efac;">"Organization"</span>,
  <span style="color:#38bdf8;">"name"</span>: <span style="color:#86efac;">"Emerald Enterprises"</span>,
  <span style="color:#38bdf8;">"url"</span>: <span style="color:#86efac;">"{{ config('app.url') }}"</span>,
  <span style="color:#38bdf8;">"description"</span>: <span style="color:#86efac;">"{{ Str::limit($seo->meta_description ?? 'Biogas, Solar & FRP Products from Kerala', 80) }}"</span>
<span style="color:#6366f1;">}</span></code></pre>
    </div>
</div>