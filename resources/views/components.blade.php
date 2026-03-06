@extends('layouts.app')

@section('page_title', 'UI Components')

@section('content')
    <div style="margin-bottom:24px;">
        <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">UI Components</h1>
        <p style="color:var(--muted);font-size:14px;margin-top:4px;">All reusable components in one place.</p>
    </div>

    <!-- Buttons -->
    <div class="card" style="padding:22px;margin-bottom:16px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Buttons</div>
        <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">All variants with icon support.</p>
        <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
            <button class="btn btn-primary"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>Primary</button>
            <button class="btn btn-secondary">Secondary</button>
            <button class="btn btn-success"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Success</button>
            <button class="btn btn-danger"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>Danger</button>
            <button class="btn btn-warning"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>Warning</button>
            <button class="btn btn-primary" disabled>Disabled</button>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <button class="btn btn-primary btn-sm">Small</button>
            <button class="btn btn-primary">Default</button>
            <button class="btn btn-primary btn-lg">Large</button>
            <button class="btn btn-icon btn-primary"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg></button>
            <button class="btn btn-icon btn-secondary"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg></button>
        </div>
    </div>

    <!-- Badges + Toggles -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Badges & Tags</div>
            <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">Status indicators.</p>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
                <span class="badge badge-blue"><span class="badge-dot" style="background:#2563eb;"></span>Info</span>
                <span class="badge badge-green"><span class="badge-dot" style="background:#16a34a;"></span>Active</span>
                <span class="badge badge-red"><span class="badge-dot" style="background:#e11d48;"></span>Error</span>
                <span class="badge badge-orange"><span class="badge-dot" style="background:#ea580c;"></span>Pending</span>
                <span class="badge badge-purple">Premium</span>
                <span class="badge badge-gray">Draft</span>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:6px;">
                <span class="tag" style="background:var(--brand-light);color:var(--brand);">React</span>
                <span class="tag" style="background:#fff7ed;color:#f97316;">Node.js</span>
                <span class="tag" style="background:#f5f3ff;color:#7c3aed;">Python</span>
                <span class="tag" style="background:#f0fdf4;color:#16a34a;">MongoDB</span>
                <span class="tag" style="background:#f1f5f9;color:#475569;">Tailwind</span>
            </div>
        </div>
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Toggles & Checkboxes</div>
            <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">Form control elements.</p>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text);">Email Notifications</span>
                    <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text);">Push Alerts</span>
                    <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text);">Beta Features</span>
                    <label class="toggle"><input type="checkbox"/><span class="toggle-slider"></span></label>
                </div>
            </div>
            <div style="height:1px;background:var(--border);margin:16px 0;"></div>
            <div style="display:flex;gap:16px;">
                <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;"><input type="checkbox" style="accent-color:var(--brand);width:15px;height:15px;" checked/> Read</label>
                <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;"><input type="checkbox" style="accent-color:var(--brand);width:15px;height:15px;" checked/> Write</label>
                <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;"><input type="checkbox" style="accent-color:var(--brand);width:15px;height:15px;"/> Delete</label>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <div class="card" style="padding:22px;margin-bottom:16px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Alerts</div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <div style="display:flex;gap:10px;padding:13px 14px;border-radius:12px;background:#eff6ff;border:1px solid #bfdbfe;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#3b82f6" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#1d4ed8;">Information</p>
                    <p style="font-size:12px;color:#3b82f6;margin-top:1px;">Your account has been verified successfully.</p>
                </div>
            </div>
            <div style="display:flex;gap:10px;padding:13px 14px;border-radius:12px;background:#f0fdf4;border:1px solid #bbf7d0;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path d="M20 7l-8 8-4-4"/></svg>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#166534;">Success</p>
                    <p style="font-size:12px;color:#16a34a;margin-top:1px;">Your changes have been saved successfully.</p>
                </div>
            </div>
            <div style="display:flex;gap:10px;padding:13px 14px;border-radius:12px;background:#fffbeb;border:1px solid #fde68a;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#f59e0b" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#92400e;">Warning</p>
                    <p style="font-size:12px;color:#d97706;margin-top:1px;">Your subscription expires in 3 days.</p>
                </div>
            </div>
            <div style="display:flex;gap:10px;padding:13px 14px;border-radius:12px;background:#fff1f2;border:1px solid #fecdd3;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#e11d48" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#9f1239;">Error</p>
                    <p style="font-size:12px;color:#e11d48;margin-top:1px;">Payment failed. Please update your payment method.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tooltips + Avatars + File Upload + Code -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Tooltips</div>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <div class="tip"><button class="btn btn-secondary">Hover me</button><span class="tip-box">This is a tooltip!</span></div>
                <div class="tip"><button class="btn btn-primary">Save</button><span class="tip-box">Ctrl + S</span></div>
                <div class="tip"><button class="btn btn-danger btn-icon"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button><span class="tip-box">Delete</span></div>
            </div>
        </div>
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Avatars</div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                <div class="avatar" style="width:36px;height:36px;background:var(--brand-light);color:var(--brand);font-size:13px;">JD</div>
                <div class="avatar" style="width:36px;height:36px;background:#fff7ed;color:#f97316;font-size:13px;">MK</div>
                <div class="avatar" style="width:36px;height:36px;background:#f0fdf4;color:#16a34a;font-size:13px;">AL</div>
            </div>
            <div style="display:flex;">
                <div class="avatar" style="width:32px;height:32px;background:var(--brand-light);color:var(--brand);font-size:11px;border:2px solid white;z-index:4;">JD</div>
                <div class="avatar" style="width:32px;height:32px;background:#fff7ed;color:#f97316;font-size:11px;border:2px solid white;margin-left:-8px;z-index:2;">MK</div>
                <div class="avatar" style="width:32px;height:32px;background:#f1f5f9;color:var(--muted);font-size:10px;border:2px solid white;margin-left:-8px;z-index:1;">+9</div>
            </div>
            <p style="font-size:11px;color:var(--muted-light);margin-top:6px;">Stacked group avatar</p>
        </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">File Upload</div>
            <div class="upload-zone">
                <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="var(--brand)" stroke-width="1.5" style="margin:0 auto 10px;display:block;"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg>
                <p style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:4px;">Drag & drop files here</p>
                <p style="font-size:12px;color:var(--muted);">or <span style="color:var(--brand);cursor:pointer;font-weight:600;">browse to upload</span></p>
                <p style="font-size:11px;color:var(--muted-light);margin-top:6px;">PNG, JPG, PDF up to 10MB</p>
            </div>
        </div>
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">Code Block</div>
            <div class="code-block">
                <span class="cm">// Example API call</span><br>
                <span class="kw">const</span> response = <span class="kw">await</span> fetch(<span class="str">'/api/users'</span>, {<br>
                &nbsp;&nbsp;method: <span class="str">'POST'</span>,<br>
                &nbsp;&nbsp;headers: { <span class="str">'Content-Type'</span>: <span class="str">'application/json'</span> },<br>
                &nbsp;&nbsp;body: JSON.stringify({ name, email })<br>
                });<br>
                <span class="kw">const</span> data = <span class="kw">await</span> response.json();
            </div>
        </div>
    </div>
@endsection
